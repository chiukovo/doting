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
                ->map(function ($name) use ($basePath) {
                    return ['label' => $name, 'count' => null, 'href' => $basePath . '?text=' . urlencode($name)];
                })->all();
            $ssrTitle = '全部植物索引';
        } else {
            $ssrIndex = $categories->map(function ($row) use ($basePath) {
                return ['label' => $row->category, 'count' => $row->c, 'href' => $basePath . '?category=' . urlencode($row->category)];
            })->all();
            $ssrTitle = '分類索引';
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