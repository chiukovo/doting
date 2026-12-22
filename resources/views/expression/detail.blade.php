@extends('layouts.web')
@section('title', $name . ' 表情圖鑑')
@section('description', $pageDescription)
@section('jsonld')
@include('layouts.detailJsonLd', [
  'ldName' => '動物森友會 ' . $name . ' 表情圖鑑',
  'ldCrumbName' => $name,
  'ldDescription' => $pageDescription,
  'ldListName' => '表情圖鑑',
  'ldListUrl' => '/expression/list',
  'ldImage' => '/expression/' . $first->img_name . '.png',
])
@endsection
@section('content')
<div class="content-wrap">
  <div class="container">
    <h2 class="content-title">{{ $name }}</h2>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">首頁</a></li>
        <li class="breadcrumb-item"><a href="/expression/list">表情圖鑑</a></li>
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
                <img src="/expression/{{ $first->img_name }}.png" alt="{{ $name }} 表情" style="width: 150px;">
              </div>
            </div>
          </div>
          <div class="post-body">
            <div class="card">
              <div class="card-header">{{ $name }} 表情資訊</div>
              <div class="card-body">
                <p>{{ $intro }}</p>
                <ul class="list-group list-group-flush list-custom">
                  @if($first->from)
                  <li class="list-group-item">
                    <label class="list-custom-label">村民個性</label>
                    <span>{{ $first->from }}</span>
                  </li>
                  @endif
                  @if($first->source)
                  <li class="list-group-item">
                    <label class="list-custom-label">取得條件</label>
                    <span>{{ $first->source }}</span>
                  </li>
                  @endif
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
            @include('layouts.ads3')
            <div class="card mt-3">
              <div class="card-header">動森攻略指南</div>
              <div class="card-body">
                <p>表情動作要跟對應個性的村民打好關係才有機會學到；村民搬走與邀請可看<a href="/guide/move-out">村民搬走與邀請攻略</a>，或回<a href="/expression/list">表情圖鑑</a>查全部表情的取得來源。</p>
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
