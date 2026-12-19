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

        return view('expression.list', [
            'text' => $text,
            'target' => $target,
            'category' => $category,
            'pageDescription' => '動物森友會表情圖鑑：共 ' . $total . ' 個表情動作，依村民個性（元氣、普通、悠閒、成熟等）分類，整理表情取得來源並追蹤收藏進度。',
            'ssrTitle' => '依個性分類索引',
            'ssrIntro' => '共 ' . $total . ' 個表情動作，點下方個性分類可直接篩選，跟對應個性的村民打好關係就有機會學到。',
            'ssrIndex' => $ssrIndex,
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