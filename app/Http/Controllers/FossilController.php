<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Curl, Log, DB;

class FossilController extends Controller
{
    public function list(Request $request)
    {
        $text = $request->input('text', '');
        $target = $request->input('target', '');

        $names = DB::table('fossil')->orderBy('name')->pluck('name')->filter()->unique()->values();
        $total = DB::table('fossil')->count();
        $ssrIndex = $names->map(function ($name) {
            return ['label' => $name, 'count' => null, 'href' => '/fossil/list?text=' . urlencode($name)];
        })->all();

        return view('fossil.list', [
            'text' => $text,
            'target' => $target,
            'pageDescription' => '動物森友會化石圖鑑：共 ' . $total . ' 件化石，含各部位化石的售價與介紹，可依名稱搜尋並追蹤博物館捐贈進度。',
            'ssrTitle' => '全部化石索引',
            'ssrIntro' => '共 ' . $total . ' 件化石，點下方名稱可直接搜尋該化石的售價與介紹，挖到化石記得先拿給傅達鑑定再捐贈。',
            'ssrIndex' => $ssrIndex,
        ]);
    }

    public function getFossilSearch(Request $request)
    {
        $result = [];
        $text = $request->input('text', '');
        $type = $request->input('type', '');
        $target = $request->input('target', '');

        $result = DB::table('fossil');

        if ($text != '') {
           $result->where('name', 'like', '%' . $text . '%');
        }

        //check target
        if ($target != '') {
            $getCount = computedCount($type, $type, true);

            switch ($target) {
                case 'like':
                    $result->whereIn('id', $getCount['likeIds']);
                    break;
                case 'noLike':
                    $result->whereNotIn('id', $getCount['likeIds']);
                    break;
                case 'track':
                    $result->whereIn('id', $getCount['trackIds']);
                    break;
                case 'noTrack':
                    $result->whereNotIn('id', $getCount['trackIds']);
                    break;
            }
        }

        $result = $result->select()
            ->orderBy('sell', 'desc')
            ->paginate(30)
            ->toArray();

        //encode id and like current
        $result['data'] = computedMainData($result['data'], $type, $type);

        return $result['data'];
    }
}