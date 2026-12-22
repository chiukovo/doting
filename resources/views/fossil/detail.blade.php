@extends('layouts.web')
@section('title', $name . ' 化石圖鑑')
@section('description', $pageDescription)
@section('jsonld')
@include('layouts.detailJsonLd', [
  'ldName' => '動物森友會 ' . $name . ' 化石圖鑑',
  'ldCrumbName' => $name,
  'ldDescription' => $pageDescription,
  'ldListName' => '化石圖鑑',
  'ldListUrl' => '/fossil/list',
  'ldImage' => '/fossil/' . $first->img_name . '.png',
])
@endsection
@section('content')
<div class="content-wrap">
  <div class="container">
    <h2 class="content-title">{{ $name }}</h2>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">首頁</a></li>
        <li class="breadcrumb-item"><a href="/fossil/list">化石圖鑑</a></li>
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
                <img src="/fossil/{{ $first->img_name }}.png" alt="{{ $name }} 化石">
              </div>
            </div>
          </div>
          <div class="post-body">
            <div class="card">
              <div class="card-header">{{ $name }} 化石資訊</div>
              <div class="card-body">
                <p>{{ $intro }}</p>
                <ul class="list-group list-group-flush list-custom">
                  <li class="list-group-item">
                    <label class="list-custom-label">售價</label>
                    <span>{{ number_format((int) $first->sell) }} 鈴錢</span>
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
                  @if($first->cn_name && $first->cn_name != $name)
                  <li class="list-group-item">
                    <label class="list-custom-label">簡體名</label>
                    <span>{{ $first->cn_name }}</span>
                  </li>
                  @endif
                </ul>
                @if($first->info)
                <p class="mt-3">{{ $first->info }}</p>
                @endif
              </div>
            </div>
            @include('layouts.ads3')
            <div class="card mt-3">
              <div class="card-header">動森攻略指南</div>
              <div class="card-body">
                <p>挖到的化石記得先拿給博物館的傅達鑑定，重複的再賣掉換鈴錢；賺錢方法可看<a href="/guide/make-money">動物森友會怎麼賺錢教學</a>，或回<a href="/fossil/list">化石圖鑑</a>查全部化石的售價與介紹。</p>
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
