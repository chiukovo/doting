<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Curl, Log, DB;

class ExpressionController extends Controller
{
    public function list(Request $request)
    {
        $text = $request->input('text', '');
        $target = $request->input('target', '');

        $categories = DB::table('expression')->whereNotNull('from')
            ->select('from', DB::raw('count(*) as c'))
            ->groupBy('from')->orderBy('c', 'desc')->get();
        $total = DB::table('expression')->count();

        $category = $request->input('category', '');
        if (!$categories->contains('from', $category)) {
            $category = '';
        }

        $ssrIndex = $categories->map(function ($row) {
            return ['label' => $row->from, 'count' => $row->c, 'href' => '/expression/list?category=' . urlencode($row->from)];
        })->all();

        $nameIndex = DB::table('expression')->whereNotNull('name')->where('name', '!=', '')
            ->distinct()->orderBy('name')->pluck('name')
            ->map(function ($name) {
                return ['label' => $name, 'count' => null, 'href' => '/expression/detail?name=' . urlencode($name)];
            })->all();

        return view('expression.list', [
            'nameIndex' => $nameIndex,
            'nameIndexTitle' => '全部表情索引',
            'text' => $text,
            'target' => $target,
            'category' => $category,
            'pageDescription' => '動物森友會表情圖鑑：共 ' . $total . ' 個表情動作，依村民個性（元氣、普通、悠閒、成熟等）分類，整理表情取得來源並追蹤收藏進度。',
            'ssrTitle' => '依個性分類索引',
            'ssrIntro' => '共 ' . $total . ' 個表情動作，點下方個性分類可直接篩選，跟對應個性的村民打好關係就有機會學到。',
            'ssrIndex' => $ssrIndex,
        ]);
    }

    // One indexable page per expression name.
    public function detail(Request $request)
    {
        $name = trim((string) $request->input('name', ''));
        if ($name === '') {
            return redirect('/expression/list');
        }
        $first = DB::table('expression')->where('name', $name)->orderBy('id')->first();
        if (!$first) {
            return redirect('/expression/list');
        }
        $from = $first->from;
        $pageDescription = '動物森友會 ' . $name . ' 表情圖鑑：'
            . ($from ? '由' . $from . '個性村民教授，' : '')
            . ($first->source ? $first->source . '，' : '')
            . '表情取得來源與村民個性一覽｜豆丁森友會';
        $intro = $name . ' 是動物森友會的表情動作'
            . ($from ? '，由' . $from . '個性的村民教授' : '')
            . ($first->source ? '，' . $first->source : '')
            . '。跟對應個性的村民打好關係、經常聊天，就有機會學到這個表情。';

        $relatedItems = DB::table('expression')->where('name', '!=', $name)
            ->orderByRaw('CASE WHEN `from` = ? THEN 0 ELSE 1 END', [$from])
            ->orderBy('name')->limit(24)
            ->pluck('name')
            ->map(function ($relatedName) {
                return ['name' => $relatedName, 'label' => $relatedName];
            })->all();

        return view('expression.detail', [
            'name' => $name,
            'first' => $first,
            'pageDescription' => $pageDescription,
            'intro' => $intro,
            'relatedItems' => $relatedItems,
            'relatedType' => 'expression',
            'relatedTitle' => $from ? '同個性與更多表情圖鑑' : '更多表情圖鑑',
        ]);
    }

    public function getSearch(Request $request)
    {
        $result = [];
        $text = $request->input('text', '');
        $type = $request->input('type', '');
        $category = $request->input('category', '');
        $target = $request->input('target', '');

        $expression = DB::table('expression');

        if ($text != '') {
           $expression->where('name', 'like', '%' . $text . '%');
        }

        if (!empty($category) && is_array($category)) {
            $expression->where(function($q) use ($category) {
              $q->whereIn('from', $category)
                ->orWhere('from', '全部');
            });
        }

        //check target
        if ($target != '') {
            $getCount = computedCount($type, $type, true);

            switch ($target) {
                case 'like':
                    $expression->whereIn('id', $getCount['likeIds']);
                    break;
                case 'noLike':
                    $expression->whereNotIn('id', $getCount['likeIds']);
                    break;
                case 'track':
                    $expression->whereIn('id', $getCount['trackIds']);
                    break;
                case 'noTrack':
                    $expression->whereNotIn('id', $getCount['trackIds']);
                    break;
            }
        }

        $expression = $expression->select()
            ->paginate(50)
            ->toArray();

        //encode id and like current
        $expression['data'] = computedMainData($expression['data'], $type, $type);

        return $expression['data'];
    }

    public function getAllType()
    {
        $items = DB::table('expression');
        $items = $items->get(['from as category'])
            ->toArray();

        //race
        $category = collect($items)->unique('category');

        return [
            'category' => $category,
        ];
    }
}