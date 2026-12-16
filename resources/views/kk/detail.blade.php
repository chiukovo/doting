@extends('layouts.web')
@section('title', $detail->cn_name . ' 唱片')
@section('description', '動物森友會 K.K. 唱片 ' . $detail->cn_name . ' 圖鑑｜豆丁森友會')
@section('jsonld')
@include('layouts.detailJsonLd', [
  'ldName' => '動物森友會 K.K. 唱片 ' . $detail->cn_name . ' 圖鑑',
  'ldCrumbName' => $detail->cn_name . '唱片',
  'ldDescription' => '動物森友會 K.K. 唱片 ' . $detail->cn_name . ' 圖鑑｜豆丁森友會',
  'ldListName' => '唱片',
  'ldListUrl' => '/kk/list',
  'ldImage' => '/kk/' . $detail->img_name . '.png',
])
@endsection
@section('content')
<div class="content-wrap">
  <div class="container">
    <h2 class="content-title">{{ $detail->cn_name }}唱片</h2>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">首頁</a></li>
        <li class="breadcrumb-item"><a href="/kk/list">唱片</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $detail->cn_name }}唱片</li>
      </ol>
    </nav>
    <section class="post">
      <div class="row justify-content-md-center">
        <div class="col col-lg-6">
          <div class="post-header fixed">
            <div class="post-card">
              <h2 class="post-title">{{ $detail->cn_name }} / {{ $detail->name }}</h2>
              <div class="post-photo">
                <img class="img-fluid" src="/kk/{{ $detail->img_name }}.png" alt="{{ $detail->cn_name }}">
              </div>
            </div>
            <div id="user-save" class="user-save">
              <div class="user-save-wrap">
                <a onclick="history.go(-1)" class="btn-back"></a>
                <ul class="user-save-btn">
                  <li onclick="toggleLike('track')">
                    @if($detail->track)
                      <button id="track" class="btn btn-outline-danger current"><i class="fas fa-bookmark"></i>已追蹤</button>
                    @else
                      <button id="track" class="btn btn-outline-danger"><i class="fas fa-bookmark"></i>追蹤</button>
                    @endif
                  </li>
                  <li onclick="toggleLike('like')">
                    @if($detail->like)
                      <button id="like" class="btn btn-outline-success current"><i class="fas fa-heart"></i>已擁有</button>
                    @else
                      <button id="like" class="btn btn-outline-success"><i class="fas fa-heart"></i>擁有</button>
                    @endif
                  </li>
                </ul>
              </div>
            </div>
          </div>
          <div class="post-body">
            @if($detail->kk_audio != '')
            <div class="card">
              <div class="card-header">聽歌</div>
              <div class="card-body">
                <audio controls name="media">
                  <source src="/animal/kk/{{ $detail->kk_audio }}.mp3" type="audio/mpeg">
                </audio>
              </div>
            </div>
            @endif
            @include('layouts.ads3')
            @include('layouts.relatedDetail')
          </div>
        </div>
      </div>
    </section>
  </div>
  @include('layouts.modal')
</div>
<script>
  function toggleLike(target) {
    axios.post('/toggleLike', {
       likeType: 'kk',
       type: "{{ $type }}",
       likeTarget: target,
       token: "{{ $token }}",
     }).then((response) => {
      const result = response.data
      if (result.code == -1) {
        $('#lineLoginModel').modal()
      }

      //success
      if (result.code == 1) {
        $('#' + target).toggleClass('current')

        let message
        let prex = ''

        if (!$('#' + target).hasClass("current")) {
          prex = '取消'
        }

        if (target == 'track') {
          message = '已' + prex + '追蹤'
        } else if (target == 'like') {
          message = '已' + prex + '擁有'
        }

        $('#hint-message .message').text(message)
        $('#hint-message').addClass('show')

        window.setTimeout(( () => $('#hint-message').removeClass('show') ), 1000)
      }
     })
  }
</script>
@endsection