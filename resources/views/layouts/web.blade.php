<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
  <title>豆丁森友會 - 動物森友會 @yield('title')</title>
  <meta name="description" content="@yield('description', '動物森友會 豆丁森友會 動物圖鑑 家具 服飾 相容性分析')" />
  <link rel="canonical" href="https://doting.tw{{ request()->getPathInfo() }}@if(request()->filled('name'))?name={{ urlencode(request()->input('name')) }}@endif">
  <link rel="stylesheet" href="/css/style.css?v={{ config('app.version') }}">
  <link rel="stylesheet" href="/css/lightbox.min.css">
  <link rel="stylesheet" href="/css/font-awesome.min.css">
  <script src="/js/vue.min.js"></script>
  <script src="/js/axios.min.js"></script>
  <script src="/js/vue-infinite-loading.js"></script>
  <script src="/js/vue-go-top.min.js"></script>
  <script src="/js/jquery-2.2.4.min.js"></script>
  <script src="/js/lightbox.min.js"></script>
  <script src="/js/popper.min.js"></script>
  <script src="/js/bootstrap.min.js"></script>
  <script src="/js/clipboard.min.js"></script>
  <script data-ad-client="ca-pub-2560043137442562" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
  <style>
    [v-cloak] {
      display: none;
    }
    #birthday {
      position: absolute;
      z-index: -1
    }
    .not-found {
      margin: 20px 0;
    }
  </style>
  @yield('jsonld')
</head>
<body>
  @php
    $routeName = request()->route()->getName();
    $name = $routeName == 'analysis' ? 'analysis-fixed' : '';
    $isLogin = isWebLogin();
  @endphp
  <div id="root" class="{{ $name }}">
    <header id="header" class="header">
      <div id="donateMe">
        <a href="/donate">贊助豆丁，豆丁要活下去*.。(๑･∀･๑)*.。</a>
      </div>
      <div class="header-wrap">
        <button class="btn btn-nav" @click="menuShow = !menuShow">
          <i class="icon icon-menu"></i>
        </button>
        <a href="/" class="logo">
          <h1>豆丁森友會 Doting Animal crossing</h1>
          <h2>動物森友會</h2>
        </a>
        @if($isLogin)
        <div class="sub-login mobile-login">
          <div class="btn-group">
            <div class="sub-login-img-wrap">
              <a href="/user">
                <div class="sub-login-img" style="background-image: url('{{ getUserData('pictureUrl') }}');"></div>
              </a>
            </div>
            <button type="button" class="btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            </button>
            <div class="dropdown-menu dropdown-menu-right">
              <a class="dropdown-item" href="/user">我的資訊</a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="/logout">登出</a>
            </div>
          </div>
        </div>
        @else
          <a class="btn btn-user" href="{{ lingLoginUrl() }}"><i class="icon icon-user"></i></a>
        @endif
        <div class="navigation-wrap" :class="menuShow ? 'show' : ''">
          <nav class="navigation">
            <ul>
              <li class="sub-nav">
                <a href="#">小動物</a>
                <ul>
                  <li><a href="/animals/list">動物居民</a></li>
                  <li><a href="/npc/list">動物NPC</a></li>
                  <li><a href="/animals/compatible">動物相容性分析</a></li>
                </ul>
              </li>
              <li class="sub-nav">
                <a href="/museum/list">博物館</a>
                <ul>
                  <li><a href="/fish/list">魚圖鑑</a></li>
                  <li><a href="/insect/list">昆蟲圖鑑</a></li>
                  <li><a href="/fossil/list">化石圖鑑</a></li>
                  <li><a href="/art/list">藝術品</a></li>
                </ul>
              </li>
              <li class="sub-nav">
                <a href="#">收藏</a>
                <ul>
                  <li><a href="/diy/list">DIY方程式</a></li>
                  <li><a href="/furniture/list">家具</a></li>
                  <li><a href="/apparel/list">服飾</a></li>
                  <li><a href="/plant/list">植物</a></li>
                  <li><a href="/kk/list">唱片</a></li>
                </ul>
              </li>
              <li><a href="/expression/list">表情</a></li>
              <li class="sub-nav">
                <a href="#">攻略</a>
                <ul>
                  <li><a href="/guide">攻略總覽</a></li>
                  <li><a href="/guide/february">2 月活動總覽（嘉年華 2/8）</a></li>
                  <li><a href="/guide/museum">博物館攻略（316 件捐贈）</a></li>
                  <li><a href="/guide/january">1 月活動總覽</a></li>
                  <li><a href="/guide/fishing-tourney">釣魚大會攻略（1/9）</a></li>
                  <li><a href="/guide/turnip">大頭菜攻略</a></li>
                  <li><a href="/guide/villager-photo">村民照片攻略</a></li>
                  <li><a href="/guide/meteor-shower">流星雨許願攻略</a></li>
                  <li><a href="/guide/coffee">鴿子老闆咖啡店攻略</a></li>
                  <li><a href="/guide/campsite">露營地刷島民攻略</a></li>
                  <li><a href="/guide/golden-tools">金色工具攻略</a></li>
                  <li><a href="/guide/new-year">跨年倒數攻略</a></li>
                  <li><a href="/guide/festive-diy">節慶飾品 DIY</a></li>
                  <li><a href="/guide/snowboy">雪人攻略</a></li>
                  <li><a href="/guide/december">12 月魚蟲圖鑑</a></li>
                  <li><a href="/guide/seafood">海產圖鑑（全 40 種）</a></li>
                  <li><a href="/guide/flowers">花卉交配攻略</a></li>
                  <li><a href="/guide/zodiac">流星雨與星座家具</a></li>
                  <li><a href="/guide/island-rating">島嶼評價五星攻略</a></li>
                  <li><a href="/guide/toy-day">玩具日攻略</a></li>
                  <li><a href="/guide/make-money">怎麼賺錢教學</a></li>
                  <li><a href="/guide/move-out">讓居民搬走教學</a></li>
                  <li><a href="/guide/switch-gear">動森周邊選購指南</a></li>
                </ul>
              </li>
              <li class="sub-nav">
                <a href="#">豆丁</a>
                <ul>
                  <li><a href="/instructions">豆丁教學</a></li>
                  <li><a href="/update/version">更新資訊</a></li>
                  <li><a href="https://forms.gle/Q7StMmonyGdL4rCFA" target="_blank">意見回饋</a></li>
                  <li><a href="https://reurl.cc/9ER9ya" target="_blank">意見回饋(回應)</a></li>
                </ul>
              </li>
              <li><a href="/friend/list">豆丁交友區</a></li>
              @if(!$isLogin)
                <li><a href="{{ lingLoginUrl() }}">Sign In <i class="icon icon-signin"></i></a></li>
              @else
                <li class="sub-login">
                  <div class="btn-group">
                    <div class="sub-login-img-wrap">
                      <a href="/user">
                        <div class="sub-login-img" style="background-image: url('{{ getUserData('pictureUrl') }}');"></div>
                      </a>
                    </div>
                    <button type="button" class="btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      {{ getUserData('displayName') }}
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                      <a class="dropdown-item" href="/user">我的資訊</a>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item" href="/logout">登出</a>
                    </div>
                  </div>
                </li>
              @endif
            </ul>
          </nav>
        </div>
      </div>
    </header>
    <div class="content">
      @yield('content')
    </div>
    @include('layouts.ads')
    <footer class="footer">
      <div class="copyright">
        copyright © 豆丁森友會 - LINE ID: @875uxytu
      </div>
    </footer>
  </div>
</body>
<script>
  new Vue({
    el: '#header',
    data: {
      menuShow: false
    },
    watch: {
      menuShow(show) {
        if (show) {
          $('#html').addClass('hidden')
        } else {
          $('#html').removeClass('hidden')
        }
      }
    }
  })
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-136875596-3"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-136875596-3');
</script>
</html>