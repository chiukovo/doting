@extends('layouts.web')
@section('title', $name . ' ' . $kindLabel . '圖鑑')
@section('description', $pageDescription)
@section('jsonld')
@include('layouts.detailJsonLd', [
  'ldName' => '動物森友會 ' . $name . ' ' . $kindLabel . '圖鑑',
  'ldCrumbName' => $name,
  'ldDescription' => $pageDescription,
  'ldListName' => $kindLabel . '圖鑑',
  'ldListUrl' => '/' . $kind . '/list',
  'ldImage' => '/itemsNew/' . $first->img_name . '.png',
])
@endsection
@section('content')
<div class="content-wrap">
  <div class="container">
    <h2 class="content-title">{{ $name }}</h2>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">首頁</a></li>
        <li class="breadcrumb-item"><a href="/{{ $kind }}/list">{{ $kindLabel }}圖鑑</a></li>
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
                <img src="/itemsNew/{{ $first->img_name }}.png" alt="{{ $name }}">
              </div>
            </div>
          </div>
          <div class="post-body">
            <div class="card">
              <div class="card-header">{{ $name }} 資訊</div>
              <div class="card-body">
                <p>{{ $intro }}</p>
                <ul class="list-group list-group-flush list-custom">
                  <li class="list-group-item">
                    <label class="list-custom-label">分類</label>
                    <span>{{ $categories->implode('、') }}</span>
                  </li>
                  <li class="list-group-item">
                    <label class="list-custom-label">樣式</label>
                    <span>共 {{ $variants->count() }} 種@if($colors->count())（{{ $colors->implode('、') }}）@endif</span>
                  </li>
                  @if($first->jp_name)
                  <li class="list-group-item">
                    <label class="list-custom-label">日文名</label>
                    <span>{{ $first->jp_name }}</span>
                  </li>
                  @endif
                  @if($first->en_name)
                  <li class="list-group-item">
                    <label class="list-custom-label">英文名</label>
                    <span>{{ $first->en_name }}</span>
                  </li>
                  @endif
                </ul>
              </div>
            </div>
            <div class="card mt-3">
              <div class="card-header">全部樣式（{{ $variants->count() }} 種）</div>
              <div class="card-body" style="overflow-x: auto;">
                <table class="table table-bordered table-hover text-center">
                  <thead>
                    <tr>
                      <th scope="col">圖片</th>
                      <th scope="col">樣式</th>
                      <th scope="col">價格</th>
                      <th scope="col">賣價</th>
                      <th scope="col">尺寸</th>
                      <th scope="col">分類</th>
                      <th scope="col">取得方式</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($variants as $variant)
                    <tr>
                      <td><img src="/itemsNew/{{ $variant->img_name }}.png" alt="{{ $name }} {{ $variant->color }}" style="width: 64px; height: 64px; object-fit: contain;" loading="lazy"></td>
                      <td>{{ $variant->color ?: '—' }}</td>
                      <td>{{ $variant->buy !== null && $variant->buy !== '' ? number_format((int) $variant->buy) : '—' }}</td>
                      <td>{{ $variant->sell !== null && $variant->sell !== '' ? number_format((int) $variant->sell) : '—' }}</td>
                      <td>{{ $variant->size ?: '—' }}</td>
                      <td>{{ $variant->category }}</td>
                      <td>{{ $variant->is_diy ? 'DIY 方程式製作' : ($variant->catalog ? '商店購買' : '特殊取得') }}@if($variant->customize)・可改造 @endif
                        @if($variant->info)<br><small>{{ $variant->info }}</small> @endif</td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
            @include('layouts.ads3')
            <div class="card mt-3">
              <div class="card-header">動森攻略指南</div>
              <div class="card-body">
                <p>想把島嶼佈置得更有風格？先看<a href="/guide/island-rating">島嶼評價五星攻略</a>了解家具佈置與評分條件，鈴錢不夠可搭配<a href="/guide/make-money">動物森友會怎麼賺錢教學</a>，或回<a href="/{{ $kind }}/list">{{ $kindLabel }}圖鑑</a>查全部{{ $kindLabel }}的價格與樣式。</p>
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
