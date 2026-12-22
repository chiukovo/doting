@extends('layouts.web')
@section('title', $name . ' DIY方程式圖鑑')
@section('description', $pageDescription)
@section('jsonld')
@include('layouts.detailJsonLd', [
  'ldName' => '動物森友會 ' . $name . ' DIY方程式圖鑑',
  'ldCrumbName' => $name,
  'ldDescription' => $pageDescription,
  'ldListName' => 'DIY方程式圖鑑',
  'ldListUrl' => '/diy/list',
  'ldImage' => '/diy/' . $name . '.png',
])
@endsection
@section('content')
<div class="content-wrap">
  <div class="container">
    <h2 class="content-title">{{ $name }}</h2>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">首頁</a></li>
        <li class="breadcrumb-item"><a href="/diy/list">DIY方程式圖鑑</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $name }}</li>
      </ol>
    </nav>
    @include('layouts.ads')
    <section class="post">
      <div class="row justify-content-md-center">
        <div class="col col-lg-9">
          <div class="post-header">
            <div class="post-card">
              <h2 class="post-title">{{ $name }}</h2>
              <div class="post-photo">
                <img src="/diy/{{ $name }}.png" alt="{{ $name }} DIY方程式">
              </div>
            </div>
          </div>
          <div class="post-body">
            <div class="card">
              <div class="card-header">{{ $name }} 方程式資訊</div>
              <div class="card-body">
                <p>{{ $intro }}</p>
                <ul class="list-group list-group-flush list-custom">
                  @foreach($rows as $row)
                  <li class="list-group-item">
                    <label class="list-custom-label">製作材料</label>
                    <span>{{ $row->diy }}</span>
                  </li>
                  @if($row->type)
                  <li class="list-group-item">
                    <label class="list-custom-label">類型</label>
                    <span>{{ $row->type }}</span>
                  </li>
                  @endif
                  @if($row->get)
                  <li class="list-group-item">
                    <label class="list-custom-label">取得方式</label>
                    <span>{{ $row->get }}</span>
                  </li>
                  @endif
                  @endforeach
                  @if($first->cn_name && $first->cn_name != $name)
                  <li class="list-group-item">
                    <label class="list-custom-label">簡體名</label>
                    <span>{{ $first->cn_name }}</span>
                  </li>
                  @endif
                </ul>
              </div>
            </div>
            @include('layouts.ads3')
            <div class="card mt-3">
              <div class="card-header">動森攻略指南</div>
              <div class="card-body">
                <p>材料不夠或鈴錢不足？先看<a href="/guide/make-money">動物森友會怎麼賺錢教學</a>，季節限定方程式可參考<a href="/guide/festive-diy">節慶 DIY 方程式攻略</a>與<a href="/guide/zodiac">星星碎片與星座家具攻略</a>，或回<a href="/diy/list">DIY方程式圖鑑</a>查全部方程式的材料與取得方式。</p>
                <p><a class="btn btn-primary" href="https://s.shopee.tw/5qAPO7kGQw" target="_blank" rel="nofollow sponsored">在蝦皮看看動森周邊</a></p>
                <p class="text-muted"><small>透過上方連結購買，本站可能獲得分潤，不影響你的購買價格。</small></p>
              </div>
            </div>
            @include('layouts.relatedDetail')
          </div>
        </div>
      </div>
    </section>
  </div>
  @include('layouts.modal')
</div>
@endsection
