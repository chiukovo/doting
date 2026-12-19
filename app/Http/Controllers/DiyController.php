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

        return view('diy.list', [
            'text' => $text,
            'target' => $target,
            'category' => $category,
            'pageDescription' => '動物森友會 DIY 方程式圖鑑：共 ' . $total . ' 張方程式，依家具、裝備、小物件、工具等類型分類，可搜尋材料與取得方式，追蹤收藏進度。',
            'ssrTitle' => '方程式類型索引',
            'ssrIntro' => '共 ' . $total . ' 張 DIY 方程式，點下方類型可直接篩選（部分方程式未標類型，可用關鍵字搜尋名稱或材料）。',
            'ssrIndex' => $ssrIndex,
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