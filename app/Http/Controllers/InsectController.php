<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\OtherServices;
use Illuminate\Http\Request;
use Curl, Log, DB;

class InsectController extends Controller
{
    public function list(Request $request)
    {
        $text = $request->input('text', '');
        $target = $request->input('target', '');
        $position = getUserData('position');

        if ($position != '') {
            $position = $position == 1 ? '南' : '北';
        }

        return view('insect.list', [
            'text' => $text,
            'target' => $target,
            'position' => $position,
            'indexNames' => DB::table('insect')->pluck('name')->filter()->values(),
        ]);
    }

    public function detail(Request $request)
    {
        $name = $request->input('name');

        if ($name == '') {
            return redirect('/');
        }

        $detail = DB::table('insect')
            ->where('name', $name)
            ->first();

        if (is_null($detail)) {
            return redirect('/');
        }

        $detail = (array)$detail;

        //class check
        $months = range(1, 12);
        $nowMonth = date('m');

        //北
        foreach ($months as $month) {
            $class = '';

            if ($detail['m' . $month] == '全' || $detail['m' . $month] == '北') {
                $class = 'has';
            }

            if ($month == $nowMonth) {
                $class .= ' current';
            }

            $detail['n_' . $month . '_class'] = $class;
        }

        //南
        foreach ($months as $month) {
            $class = '';

            if ($detail['m' . $month] == '全' || $detail['m' . $month] == '南') {
                $class = 'has';
            }

            if ($month == $nowMonth) {
                $class .= ' current';
            }

            $detail['s_' . $month . '_class'] = $class;
        }

        $dateRange1 = range(0, 11);
        $dateRange2 = range(12, 23);

        $type = 'insect';
        $token = encrypt($detail['id']);
        //encode id and like current
        $result = computedMainData([(object)$detail], $type, $type);

        //同類圖鑑內連：同位置優先，其次北半球月份重疊，再比價錢接近（deterministic）
        $northMonths = [];
        foreach ($months as $month) {
            if ($detail['m' . $month] == '全' || $detail['m' . $month] == '北') {
                $northMonths[] = $month;
            }
        }
        $relatedItems = DB::table('insect')
            ->where('id', '!=', $detail['id'])
            ->get()
            ->map(function ($row) use ($detail, $northMonths) {
                $overlap = 0;
                foreach ($northMonths as $month) {
                    $v = $row->{'m' . $month};
                    if ($v == '全' || $v == '北') {
                        $overlap++;
                    }
                }
                return [
                    'name' => $row->name,
                    'label' => $row->name,
                    'samePosition' => ($row->position == $detail['position']) ? 1 : 0,
                    'overlap' => $overlap,
                    'priceDiff' => abs((int) $row->sell - (int) $detail['sell']),
                ];
            })
            ->sort(function ($a, $b) {
                if ($a['samePosition'] != $b['samePosition']) return $b['samePosition'] <=> $a['samePosition'];
                if ($a['overlap'] != $b['overlap']) return $b['overlap'] <=> $a['overlap'];
                if ($a['priceDiff'] != $b['priceDiff']) return $a['priceDiff'] <=> $b['priceDiff'];
                return strcmp($a['name'], $b['name']);
            })
            ->take(12)
            ->values()
            ->all();

        return view('insect.detail', [
            'detail' => (array)$result[0],
            'months' => $months,
            'type' => $type,
            'token' => $token,
            'dateRange1' => $dateRange1,
            'dateRange2' => $dateRange2,
            'relatedItems' => $relatedItems,
            'relatedType' => 'insect',
            'relatedTitle' => '同類昆蟲圖鑑',
        ]);
    }

    public function getInsectSearch(Request $request)
    {
        $result = [];
        $text = $request->input('text', '');
        $type = $request->input('type', '');
        $target = $request->input('target', '');
        $months = $request->input('month', []);
        $position = $request->input('position', '');

        $insect = DB::table('insect');

        if ($text != '') {
           $insect->where('name', 'like', '%' . $text . '%');
        }

        if (is_array($months) && !empty($months)) {
            $monthRange = range(1, 12);

            foreach ($months as $month) {
                if ($position != '') {
                    $insect->where(function($q) use ($month, $position) {
                      $q->where('m' . $month, $position)
                        ->orWhere('m' . $month, '全');
                    });
                } else {
                    $insect->where('m' . $month, '!=', '');
                }
            }
        }

        //check target
        if ($target != '') {
            $getCount = computedCount('insect', $type, true);

            switch ($target) {
                case 'like':
                    $insect->whereIn('id', $getCount['likeIds']);
                    break;
                case 'noLike':
                    $insect->whereNotIn('id', $getCount['likeIds']);
                    break;
                case 'track':
                    $insect->whereIn('id', $getCount['trackIds']);
                    break;
                case 'noTrack':
                    $insect->whereNotIn('id', $getCount['trackIds']);
                    break;
            }
        }

        $insect = $insect->select()
            ->orderBy('sell', 'desc')
            ->paginate(30)
            ->toArray();

        foreach ($insect['data'] as $key => $data) {
            $data->north = OtherServices::getMonthFormat($data, '北');
            $data->south = OtherServices::getMonthFormat($data, '南');

            $result[] = $data;
        }

        //encode id and like current
        $result = computedMainData($result, $type, $type);

        return $result;
    }
}