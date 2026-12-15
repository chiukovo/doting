<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Curl, Log, DB;

class KKController extends Controller
{
    public function list(Request $request)
    {
        $text = $request->input('text', '');
        $target = $request->input('target', '');

        return view('kk.list', [
            'text' => $text,
            'target' => $target,
            'indexNames' => DB::table('kk')->pluck('img_name')->filter()->values(),
        ]);
    }

    public function getKKSearch(Request $request)
    {
        $result = [];
        $text = $request->input('text', '');
        $type = $request->input('type', '');
        $target = $request->input('target', '');

        $kk = DB::table('kk');

        if ($text != '') {
           $kk->where('name', 'like', '%' . $text . '%');
           $kk->orWhere('cn_name', 'like', '%' . $text . '%');
        }

        //check target
        if ($target != '') {
            $getCount = computedCount($type, $type, true);

            switch ($target) {
                case 'like':
                    $kk->whereIn('id', $getCount['likeIds']);
                    break;
                case 'noLike':
                    $kk->whereNotIn('id', $getCount['likeIds']);
                    break;
                case 'track':
                    $kk->whereIn('id', $getCount['trackIds']);
                    break;
                case 'noTrack':
                    $kk->whereNotIn('id', $getCount['trackIds']);
                    break;
            }
        }

        $kk = $kk->select()
            ->paginate(30)
            ->toArray();

        //encode id and like current
        $kk['data'] = computedMainData($kk['data'], $type, $type);

        return $kk['data'];
    }

    public function detail(Request $request)
    {
        $name = $request->input('name');

        if ($name == '') {
            return redirect('kk/list');
        }

        $detail = DB::table('kk')
            ->where('img_name', $name)
            ->first();

        if (is_null($detail)) {
            return redirect('kk/list');
        }
        
        $detail->kk_audio = '';
        if ($detail->file_name != '') {
            //format
            $detail->file_name = str_replace(".", "", $detail->file_name);
            $detail->file_name = str_replace(" ", "_", $detail->file_name);
            $detail->file_name = str_replace("'", "", $detail->file_name);
            $detail->file_name = strtr($detail->file_name, ['É' => 'E', 'é' => 'e', 'Ñ' => 'N', 'ñ' => 'n']);
            $detail->file_name = preg_replace('/_+/', '_', $detail->file_name);
            $detail->file_name = $detail->file_name . '_Live';
            if (file_exists(public_path('animal/kk/' . $detail->file_name . '.mp3'))) {
                $detail->kk_audio = $detail->file_name;
            }
        }

        $type = 'kk';
        $token = encrypt($detail->id);
        //encode id and like current
        $result = computedMainData([$detail], $type, $type);

        //同類圖鑑內連：無分類欄位，用 img_name 排序相鄰前後各 6（deterministic）
        $allKk = DB::table('kk')->orderBy('img_name')->get(['img_name', 'cn_name']);
        $kkIndex = $allKk->search(function ($row) use ($detail) {
            return $row->img_name == $detail->img_name;
        });
        $relatedItems = [];
        $kkCount = $allKk->count();
        if ($kkIndex !== false && $kkCount > 1) {
            for ($i = -6; $i <= 6; $i++) {
                if ($i == 0) continue;
                $row = $allKk[($kkIndex + $i + $kkCount) % $kkCount];
                $relatedItems[] = ['name' => $row->img_name, 'label' => $row->cn_name];
            }
        }

        return view('kk.detail', [
            'type' => $type,
            'token' => $token,
            'detail' => $result[0],
            'relatedItems' => $relatedItems,
            'relatedType' => 'kk',
            'relatedTitle' => '更多 K.K. 唱片圖鑑',
        ]);
    }

}