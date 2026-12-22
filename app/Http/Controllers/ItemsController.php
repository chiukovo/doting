<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ItemsServices;
use Illuminate\Http\Request;
use Curl, Log, DB;

class ItemsController extends Controller
{
    public function list(Request $request)
    {
        $text = $request->input('text', '');
        $routeName = $request->route()->getName();
        $routeName = is_null($routeName) ? 'all' : $routeName;
        $target = $request->input('target', '');

        // Legacy internal type strings are inverted vs content:
        // type=furniture filters apparel categories, type=apparel filters the rest.
        // Keep the strings (like/track data in Redis is keyed by them) and map
        // each URL to the type that yields the matching content.
        $typeMap = ['furniture' => 'apparel', 'apparel' => 'furniture'];
        $type = isset($typeMap[$routeName]) ? $typeMap[$routeName] : $routeName;

        $apparelCategories = ItemsServices::getFurnitureAllType();
        $categoryQuery = DB::table('items_new')->whereNotNull('category');
        if ($type == 'furniture') {
            $categoryQuery->whereIn('category', $apparelCategories);
        } else if ($type == 'apparel') {
            $categoryQuery->whereNotIn('category', $apparelCategories);
        } else if ($type == 'plant') {
            $categoryQuery->where('category', '植物');
        }
        $categories = $categoryQuery->select('category', DB::raw('count(*) as c'))
            ->groupBy('category')->orderBy('c', 'desc')->get();
        $total = $categories->sum('c');
        $basePath = '/' . ($routeName == 'all' ? 'items/all' : $routeName) . '/list';

        $category = $request->input('category', '');
        if (!$categories->contains('category', $category)) {
            $category = '';
        }

        if ($routeName == 'plant') {
            $ssrIndex = DB::table('items_new')->where('category', '植物')
                ->orderBy('name')->pluck('name')->filter()->unique()->values()
                ->map(function ($name) {
                    return ['label' => $name, 'count' => null, 'href' => '/furniture/detail?name=' . urlencode($name)];
                })->all();
            $ssrTitle = '全部植物索引';
        } else {
            $ssrIndex = $categories->map(function ($row) use ($basePath) {
                return ['label' => $row->category, 'count' => $row->c, 'href' => $basePath . '?category=' . urlencode($row->category)];
            })->all();
            $ssrTitle = '分類索引';
        }

        // SSR name index linking every distinct item to its detail page
        $nameIndex = null;
        $nameIndexTitle = null;
        if ($routeName == 'furniture' || $routeName == 'apparel') {
            $nameQuery = DB::table('items_new')->whereNotNull('name')->where('name', '!=', '');
            if ($routeName == 'apparel') {
                $nameQuery->whereIn('category', $apparelCategories);
            } else {
                $nameQuery->whereNotIn('category', $apparelCategories);
            }
            $nameIndex = $nameQuery->distinct()->orderBy('name')->pluck('name')
                ->map(function ($name) use ($routeName) {
                    return ['label' => $name, 'count' => null, 'href' => '/' . $routeName . '/detail?name=' . urlencode($name)];
                })->all();
            $nameIndexTitle = ($routeName == 'furniture' ? '全部家具' : '全部服飾') . '索引';
        }

        $meta = [
            'all' => ['全物品圖鑑',
                '動物森友會全物品圖鑑：家具、服飾、植物等共 ' . $total . ' 件物品，可依分類與關鍵字搜尋價格、樣式，並追蹤收藏進度。',
                '本站收錄動物森友會共 ' . $total . ' 件物品，點下方分類可直接篩選家具、服飾、植物等物品，再用關鍵字或顏色搜尋價格與樣式。'],
            'furniture' => ['家具圖鑑',
                '動物森友會家具圖鑑：共 ' . $total . ' 件家具、擺設與其他物品，依居家、壁掛、壁紙、地板、地毯等分類搜尋價格與樣式，追蹤收藏進度。',
                '共 ' . $total . ' 件家具、擺設與其他物品，點下方分類可直接篩選，再用關鍵字或顏色搜尋。'],
            'apparel' => ['服飾圖鑑',
                '動物森友會服飾圖鑑：共 ' . $total . ' 件服飾，依頭飾、臉部、上衣、下裝、包包、襪子、鞋子、飾品分類搜尋價格與樣式，追蹤收藏進度。',
                '共 ' . $total . ' 件服飾，點下方分類可直接篩選，再用關鍵字或顏色搜尋。'],
            'plant' => ['植物圖鑑',
                '動物森友會植物圖鑑：共 ' . $total . ' 種植物與花卉相關物品，可依名稱搜尋價格與樣式，追蹤收藏進度。',
                '共 ' . $total . ' 種植物，點下方名稱可直接搜尋該植物的價格與樣式。'],
        ];
        $page = isset($meta[$routeName]) ? $meta[$routeName] : $meta['all'];

        return view('items.list', [
            'type' => $type,
            'text' => $text,
            'target' => $target,
            'category' => $category,
            'pageTitle' => $page[0],
            'pageDescription' => $page[1],
            'ssrTitle' => $ssrTitle,
            'ssrIntro' => $page[2],
            'ssrIndex' => $ssrIndex,
            'nameIndex' => $nameIndex,
            'nameIndexTitle' => $nameIndexTitle,
        ]);
    }

    public function furnitureDetail(Request $request)
    {
        return $this->itemDetail($request, 'furniture');
    }

    public function apparelDetail(Request $request)
    {
        return $this->itemDetail($request, 'apparel');
    }

    // One indexable page per distinct item name, aggregating all color variants.
    private function itemDetail(Request $request, $kind)
    {
        $name = trim((string) $request->input('name', ''));
        if ($name === '') {
            return redirect('/' . $kind . '/list');
        }

        $apparelCategories = ItemsServices::getFurnitureAllType();
        $query = DB::table('items_new')->where('name', $name);
        if ($kind == 'apparel') {
            $query->whereIn('category', $apparelCategories);
        } else {
            $query->whereNotIn('category', $apparelCategories);
        }
        $variants = $query->orderBy('id')->get();
        if ($variants->isEmpty()) {
            return redirect('/' . $kind . '/list');
        }

        $first = $variants->first();
        $kindLabel = $kind == 'furniture' ? '家具' : '服飾';
        $categories = $variants->pluck('category')->unique()->values();
        $colors = $variants->pluck('color')->filter()->unique()->values();
        $buyPrices = $variants->pluck('buy')->filter(function ($v) {
            return $v !== null && $v !== '';
        })->map(function ($v) {
            return (int) $v;
        })->unique()->values();

        $priceText = '';
        if ($buyPrices->count() == 1) {
            $priceText = '價格 ' . number_format($buyPrices->first()) . ' 鈴錢，';
        } elseif ($buyPrices->count() > 1) {
            $priceText = '價格 ' . number_format($buyPrices->min()) . '–' . number_format($buyPrices->max()) . ' 鈴錢，';
        }
        $pageDescription = '動物森友會 ' . $name . ' ' . $kindLabel . '圖鑑：共 ' . $variants->count()
            . ' 種樣式，' . $priceText . '各樣式顏色、賣價、尺寸與取得方式一覽｜豆丁森友會';
        $intro = $name . ' 是動物森友會的' . $categories->implode('、') . '類' . $kindLabel
            . '，共有 ' . $variants->count() . ' 種樣式'
            . ($colors->count() ? '（' . $colors->implode('、') . '）' : '')
            . '。' . ($priceText ? '購買' . $priceText : '')
            . '下方表格列出每個樣式的圖片、價格、賣價、尺寸與取得方式，方便對照收藏。';

        $relatedItems = DB::table('items_new')
            ->whereIn('category', $categories)
            ->where('name', '!=', $name)
            ->select('name')->distinct()->orderBy('name')->limit(24)
            ->pluck('name')
            ->map(function ($relatedName) {
                return ['name' => $relatedName, 'label' => $relatedName];
            })->all();

        return view('items.detail', [
            'name' => $name,
            'kind' => $kind,
            'kindLabel' => $kindLabel,
            'variants' => $variants,
            'first' => $first,
            'categories' => $categories,
            'colors' => $colors,
            'pageDescription' => $pageDescription,
            'intro' => $intro,
            'relatedItems' => $relatedItems,
            'relatedType' => $kind,
            'relatedTitle' => '同分類' . $kindLabel . '圖鑑',
        ]);
    }

    public function getItemsSearch(Request $request)
    {
        $category = $request->input('category', []);
        $text = $request->input('text', '');
        $page = $request->input('page', 1);
        $type = $request->input('type', 'apparel');
        $target = $request->input('target', '');

        if ($text != '') {
            $result = ItemsServices::getDataByMessage($text, $page, $type, $category);

            if (is_array($result)) {
                //encode id and like current
                $result = computedMainData($result, 'items', $type);

                return $result;
            }

            return [];
        }

        $lists = DB::table('items_new');

        //家具
        if ($type == 'furniture') {
            $lists = $lists->whereIn('category', ItemsServices::getFurnitureAllType());
        } else if ($type == 'apparel') {
            $lists = $lists->whereNotIn('category', ItemsServices::getFurnitureAllType());
        } else if ($type == 'plant') {
            $lists = $lists->where('category', '植物');
        }

        if (!empty($category) && is_array($category)) {
            $lists->whereIn('category', $category);
        }

        //check target
        if ($target != '') {
            $getCount = computedCount('items', $type, true);

            switch ($target) {
                case 'like':
                    $lists->whereIn('id', $getCount['likeIds']);
                    break;
                case 'noLike':
                    $lists->whereNotIn('id', $getCount['likeIds']);
                    break;
                case 'track':
                    $lists->whereIn('id', $getCount['trackIds']);
                    break;
                case 'noTrack':
                    $lists->whereNotIn('id', $getCount['trackIds']);
                    break;
            }
        }

        $lists = $lists->select()
            ->orderBy('id', 'desc')
            ->paginate(30)
            ->toArray();

        //encode id and like current
        $lists['data'] = computedMainData($lists['data'], 'items', $type);

        return $lists['data'];
    }

    public function getAllType(Request $request)
    {
        $type = $request->input('type', '');

        return ItemsServices::getAllType($type);
    }
}