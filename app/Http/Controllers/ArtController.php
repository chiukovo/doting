<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\OtherServices;
use Illuminate\Http\Request;
use Curl, Log, DB;

class ArtController extends Controller
{
    public function list(Request $request)
    {
        $text = $request->input('text', '');
        $target = $request->input('target', '');

        return view('art.list', [
            'text' => $text,
            'target' => $target,
            'indexNames' => DB::table('art')->pluck('name')->filter()->values(),
        ]);
    }

    public function getArtSearch(Request $request)
    {
        $result = [];
        $text = $request->input('text', '');
        $type = $request->input('type', '');
        $target = $request->input('target', '');

        $art = DB::table('art');

        if ($text != '') {
           $art->where('name', 'like', '%' . $text . '%');
        }

        //check target
        if ($target != '') {
            $getCount = computedCount($type, $type, true);

            switch ($target) {
                case 'like':
                    $art->whereIn('id', $getCount['likeIds']);
                    break;
                case 'noLike':
                    $art->whereNotIn('id', $getCount['likeIds']);
                    break;
                case 'track':
                    $art->whereIn('id', $getCount['trackIds']);
                    break;
                case 'noTrack':
                    $art->whereNotIn('id', $getCount['trackIds']);
                    break;
            }
        }

        $art = $art->select()
            ->paginate(50)
            ->toArray();

        //encode id and like current
        $art['data'] = computedMainData($art['data'], $type, $type);

        return $art['data'];
    }

    public function detail(Request $request)
    {
        $name = $request->input('name');

        if ($name == '') {
            return redirect('art/list');
        }

        $detail = DB::table('art')
            ->where('name', $name)
            ->first();

        if (is_null($detail)) {
            return redirect('art/list');
        }

        $type = 'art';
        $token = encrypt($detail->id);
        //encode id and like current
        $result = computedMainData([$detail], $type, $type);

        //同類圖鑑內連：無分類欄位，用名稱排序相鄰前後各 6（deterministic）
        $allArt = DB::table('art')->orderBy('name')->get(['name']);
        $artIndex = $allArt->search(function ($row) use ($detail) {
            return $row->name == $detail->name;
        });
        $relatedItems = [];
        $artCount = $allArt->count();
        if ($artIndex !== false && $artCount > 1) {
            for ($i = -6; $i <= 6; $i++) {
                if ($i == 0) continue;
                $row = $allArt[($artIndex + $i + $artCount) % $artCount];
                $relatedItems[] = ['name' => $row->name, 'label' => $row->name];
            }
        }

        return view('art.detail', [
            'detail' => $result[0],
            'type' => $type,
            'token' => $token,
            'relatedItems' => $relatedItems,
            'relatedType' => 'art',
            'relatedTitle' => '更多美術品圖鑑',
        ]);
    }
}