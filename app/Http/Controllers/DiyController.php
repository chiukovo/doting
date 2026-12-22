<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\DiyServices;
use Illuminate\Http\Request;
use Curl, Log, DB;

class DiyController extends Controller
{
    public function list(Request $request)
    {
        $text = $request->input('text', '');
        $target = $request->input('target', '');

        $categories = DB::table('diy')->whereNotNull('type')->where('type', '!=', '')
            ->select('type', DB::raw('count(*) as c'))
            ->groupBy('type')->orderBy('c', 'desc')->get();
        $total = DB::table('diy')->count();

        $category = $request->input('category', '');
        if (!$categories->contains('type', $category)) {
            $category = '';
        }

        $ssrIndex = $categories->map(function ($row) {
            return ['label' => $row->type, 'count' => $row->c, 'href' => '/diy/list?category=' . urlencode($row->type)];
        })->all();

        $nameIndex = DB::table('diy')->whereNotNull('name')->where('name', '!=', '')
            ->distinct()->orderBy('name')->pluck('name')
            ->map(function ($name) {
                return ['label' => $name, 'count' => null, 'href' => '/diy/detail?name=' . urlencode($name)];
            })->all();

        return view('diy.list', [
            'nameIndex' => $nameIndex,
            'nameIndexTitle' => '全部DIY方程式索引',
            'text' => $text,
            'target' => $target,
            'category' => $category,
            'pageDescription' => '動物森友會 DIY 方程式圖鑑：共 ' . $total . ' 張方程式，依家具、裝備、小物件、工具等類型分類，可搜尋材料與取得方式，追蹤收藏進度。',
            'ssrTitle' => '方程式類型索引',
            'ssrIntro' => '共 ' . $total . ' 張 DIY 方程式，點下方類型可直接篩選（部分方程式未標類型，可用關鍵字搜尋名稱或材料）。',
            'ssrIndex' => $ssrIndex,
        ]);
    }

    // One indexable page per distinct recipe name.
    public function detail(Request $request)
    {
        $name = trim((string) $request->input('name', ''));
        if ($name === '') {
            return redirect('/diy/list');
        }
        $rows = DB::table('diy')->where('name', $name)->orderBy('id')->get();
        if ($rows->isEmpty()) {
            return redirect('/diy/list');
        }
        $first = $rows->first();
        $materials = $rows->pluck('diy')->filter()->unique()->implode('；');
        $types = $rows->pluck('type')->filter()->unique()->values();
        $gets = $rows->pluck('get')->filter()->unique()->values();

        $pageDescription = '動物森友會 ' . $name . ' DIY方程式圖鑑：製作材料 ' . $materials
            . ($gets->count() ? '，取得方式 ' . $gets->implode('、') : '')
            . '，材料與取得方式一覽｜豆丁森友會';
        $intro = $name . ' 是動物森友會的 DIY 方程式'
            . ($types->count() ? '（' . $types->implode('、') . '類）' : '')
            . '，製作材料為 ' . $materials . '。'
            . ($gets->count() ? '方程式取得方式：' . $gets->implode('、') . '。' : '')
            . '下方列出材料、類型與取得方式，方便對照收藏進度。';

        $relatedQuery = DB::table('diy')->where('name', '!=', $name);
        if ($types->count()) {
            $relatedQuery->whereIn('type', $types);
        }
        $relatedItems = $relatedQuery->select('name')->distinct()->orderBy('name')->limit(24)
            ->pluck('name')
            ->map(function ($relatedName) {
                return ['name' => $relatedName, 'label' => $relatedName];
            })->all();

        return view('diy.detail', [
            'name' => $name,
            'rows' => $rows,
            'first' => $first,
            'pageDescription' => $pageDescription,
            'intro' => $intro,
            'relatedItems' => $relatedItems,
            'relatedType' => 'diy',
            'relatedTitle' => $types->count() ? '同類型DIY方程式圖鑑' : '更多DIY方程式圖鑑',
        ]);
    }

    public function getDiySearch(Request $request)
    {
        $text = $request->input('text', '');
        $type = $request->input('type', '');
        $target = $request->input('target', '');
        $category = $request->input('category', []);

        $diy = DB::table('diy');

        if (!empty($category) && is_array($category)) {
            $diy->whereIn('type', $category);
        }

        if ($text != '') {
           $diy->where('name', 'like', '%' . $text . '%')
                ->orWhere('diy', 'like', '%' . $text . '%');
        }

        //check target
        if ($target != '') {
            $getCount = computedCount($type, $type, true);

            switch ($target) {
                case 'like':
                    $diy->whereIn('id', $getCount['likeIds']);
                    break;
                case 'noLike':
                    $diy->whereNotIn('id', $getCount['likeIds']);
                    break;
                case 'track':
                    $diy->whereIn('id', $getCount['trackIds']);
                    break;
                case 'noTrack':
                    $diy->whereNotIn('id', $getCount['trackIds']);
                    break;
            }
        }

        $diy = $diy->select()
            ->orderBy('id', 'desc')
            ->paginate(30)
            ->toArray();

        //encode id and like current
        $diy['data'] = computedMainData($diy['data'], $type, $type);

        return $diy['data'];
    }
}