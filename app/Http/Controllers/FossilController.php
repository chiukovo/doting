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
            return ['label' => $name, 'count' => null, 'href' => '/fossil/detail?name=' . urlencode($name)];
        })->all();

        return view('fossil.list', [
            'text' => $text,
            'target' => $target,
            'pageDescription' => '動物森友會化石圖鑑：共 ' . $total . ' 件化石，含各部位化石的售價與介紹，可依名稱搜尋並追蹤博物館捐贈進度。',
            'ssrTitle' => '全部化石索引',
            'ssrIntro' => '共 ' . $total . ' 件化石，點下方名稱可查看該化石的售價與介紹，挖到化石記得先拿給傅達鑑定再捐贈。',
            'ssrIndex' => $ssrIndex,
        ]);
    }

    // One indexable page per fossil name.
    public function detail(Request $request)
    {
        $name = trim((string) $request->input('name', ''));
        if ($name === '') {
            return redirect('/fossil/list');
        }
        $first = DB::table('fossil')->where('name', $name)->orderBy('id')->first();
        if (!$first) {
            return redirect('/fossil/list');
        }
        $sellText = number_format((int) $first->sell);
        $pageDescription = '動物森友會 ' . $name . ' 化石圖鑑：售價 ' . $sellText
            . ' 鈴錢，含傅達的化石介紹，挖到先鑑定再決定捐贈或出售｜豆丁森友會';
        $intro = $name . ' 是動物森友會的化石，鑑定後售價 ' . $sellText
            . ' 鈴錢。挖到化石先拿給博物館的傅達鑑定，未捐贈過的建議先捐贈收藏，重複的再賣給商店換鈴錢。';

        $allNames = DB::table('fossil')->orderBy('name')->pluck('name')->filter()->unique()->values();
        $pos = $allNames->search($name);
        $relatedItems = $allNames->slice(max(0, $pos - 12), 25)
            ->reject(function ($relatedName) use ($name) {
                return $relatedName === $name;
            })
            ->take(24)
            ->map(function ($relatedName) {
                return ['name' => $relatedName, 'label' => $relatedName];
            })->values()->all();

        return view('fossil.detail', [
            'name' => $name,
            'first' => $first,
            'pageDescription' => $pageDescription,
            'intro' => $intro,
            'relatedItems' => $relatedItems,
            'relatedType' => 'fossil',
            'relatedTitle' => '更多化石圖鑑',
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