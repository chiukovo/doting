@extends('layouts.web')
@section('title', '12 月魚蟲圖鑑：新進場清單與完整出現時間（北半球）')
@section('description', '動物森友會北半球 12 月魚蟲圖鑑：12 月新進場的西太公魚、遠東哲羅魚、海天使、皇帶魚、大藍閃蝶、蜣螂等，以及 12 月全部可抓魚類與昆蟲的地點、時間與售價一覽。')
@section('content')
<div class="content-wrap">
  <div class="container">
    <h2 class="content-title">動物森友會 12 月魚蟲圖鑑（北半球）：新進場清單與完整出現時間</h2>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">首頁</a></li>
        <li class="breadcrumb-item"><a href="/fish/list">魚圖鑑</a></li>
        <li class="breadcrumb-item active" aria-current="page">12 月魚蟲圖鑑</li>
      </ol>
    </nav>
    <section class="post">
      <div class="row justify-content-md-center">
        <div class="col">
          <div class="post-body">
            <p>12 月是北半球的季節切換月：雪季開始，一批冬季限定的魚和昆蟲進場。依本站圖鑑資料，北半球 12 月共有 <strong>{{ count($fish) }} 種魚</strong>和 <strong>{{ count($insect) }} 種昆蟲</strong>可以抓，其中 <strong>12 月新進場</strong>的魚有西太公魚、遠東哲羅魚、海天使、魷魚、皇帶魚，昆蟲有大藍閃蝶、紅頸鳳蝶、蜣螂。這篇把 12 月清單、地點、出現時間和售價一次整理好，點生物名字就能看詳細圖鑑。</p>
            <p>先說結論：<strong>遠東哲羅魚和皇帶魚是 12 月最值得先衝的兩種魚</strong>，售價高又只在冬季出現；昆蟲則先留意雪地裡推雪球的蜣螂，以及白天花叢附近的大藍閃蝶與紅頸鳳蝶。12 月同時是節慶季，別忘了 12/24 的<a href="/guide/toy-day">玩具日攻略</a>。</p>

            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
            <ins class="adsbygoogle"
                 style="display:block"
                 data-ad-client="ca-pub-2560043137442562"
                 data-ad-slot="4286195067"
                 data-ad-format="auto"
                 data-full-width-responsive="true"></ins>
            <script>
                 (adsbygoogle = window.adsbygoogle || []).push({});
            </script>

            <h3 class="mt-4">一、12 月新進場（北半球）</h3>
            <p>以下生物 11 月還抓不到，12 月才進場，圖鑑還沒收集到的優先抓這些：</p>
            <ul>
              @foreach($fish as $f)
                @if($f->is_new)
              <li><a href="/fish/detail?name={{ urlencode($f->name) }}">{{ $f->name }}</a>（魚）：{{ $f->position }}，{{ $f->time }}，售價 {{ number_format($f->sell) }} 鈴錢</li>
                @endif
              @endforeach
              @foreach($insect as $i)
                @if($i->is_new)
              <li><a href="/insect/detail?name={{ urlencode($i->name) }}">{{ $i->name }}</a>（昆蟲）：{{ $i->position }}，{{ $i->time }}，售價 {{ number_format($i->sell) }} 鈴錢</li>
                @endif
              @endforeach
            </ul>
            <p>依本站圖鑑資料，12 月沒有魚或昆蟲在月底後離開北半球（新進場的冬季生物會一路待到 2–3 月），所以不用趕在 12/31 前搶抓；海產（潛水生物）請看<a href="/guide/seafood">海產圖鑑全 40 種</a>，12 月北半球可抓 23 種。</p>

            <h3 class="mt-4">二、12 月魚類完整清單（北半球，共 {{ count($fish) }} 種）</h3>
            <table class="table table-bordered">
              <thead>
                <tr><th>魚名</th><th>地點</th><th>出現時間</th><th>售價（鈴錢）</th></tr>
              </thead>
              <tbody>
              @foreach($fish as $f)
                <tr>
                  <td><a href="/fish/detail?name={{ urlencode($f->name) }}">{{ $f->name }}</a>@if($f->is_new) <span class="badge badge-primary">12月新進場</span>@endif</td>
                  <td>{{ $f->position }}</td>
                  <td>{{ $f->time }}</td>
                  <td>{{ number_format($f->sell) }}</td>
                </tr>
              @endforeach
              </tbody>
            </table>

            <h3 class="mt-4">三、12 月昆蟲完整清單（北半球，共 {{ count($insect) }} 種）</h3>
            <table class="table table-bordered">
              <thead>
                <tr><th>蟲名</th><th>地點</th><th>出現時間</th><th>售價（鈴錢）</th></tr>
              </thead>
              <tbody>
              @foreach($insect as $i)
                <tr>
                  <td><a href="/insect/detail?name={{ urlencode($i->name) }}">{{ $i->name }}</a>@if($i->is_new) <span class="badge badge-primary">12月新進場</span>@endif</td>
                  <td>{{ $i->position }}</td>
                  <td>{{ $i->time }}</td>
                  <td>{{ number_format($i->sell) }}</td>
                </tr>
              @endforeach
              </tbody>
            </table>
            <p>售價高的生物先別急著賣給商店，留給龍克斯（昆蟲）或俞司廷（魚）能賣到 1.5 倍價；賺鈴錢的完整方法看<a href="/guide/make-money">動物森友會怎麼賺錢教學</a>。</p>

            <h3 class="mt-4">四、常見問題</h3>
            <p><strong>Q：12 月北半球新進場的魚有哪些？</strong><br>
            西太公魚、遠東哲羅魚、海天使、魷魚、皇帶魚，共 5 種，11 月都還抓不到。</p>
            <p><strong>Q：12 月新進場的昆蟲有哪些？</strong><br>
            大藍閃蝶、紅頸鳳蝶、蜣螂，共 3 種。蜣螂會在雪地上推雪球，看到雪球在動就是它。</p>
            <p><strong>Q：有生物 12 月底後就離開、要先抓嗎？</strong><br>
            依本站圖鑑資料，北半球 12 月的魚和昆蟲沒有月底離開的，冬季生物會待到 2–3 月，不用趕月底。</p>
            <p><strong>Q：南半球 12 月清單一樣嗎？</strong><br>
            不一樣，南半球 12 月是夏天，清單完全不同。本頁是北半球清單；南半球玩家請用<a href="/fish/list">魚圖鑑</a>與<a href="/insect/list">昆蟲圖鑑</a>切換半球查詢。</p>

            <script type="application/ld+json">
            {
              "@@context": "https://schema.org",
              "@@type": "FAQPage",
              "mainEntity": [
                {
                  "@@type": "Question",
                  "name": "動物森友會 12 月北半球新進場的魚有哪些？",
                  "acceptedAnswer": { "@@type": "Answer", "text": "西太公魚、遠東哲羅魚、海天使、魷魚、皇帶魚，共 5 種，11 月還抓不到。" }
                },
                {
                  "@@type": "Question",
                  "name": "動物森友會 12 月新進場的昆蟲有哪些？",
                  "acceptedAnswer": { "@@type": "Answer", "text": "大藍閃蝶、紅頸鳳蝶、蜣螂，共 3 種。" }
                },
                {
                  "@@type": "Question",
                  "name": "有生物 12 月底後離開北半球要先抓嗎？",
                  "acceptedAnswer": { "@@type": "Answer", "text": "依圖鑑資料，北半球 12 月的魚和昆蟲沒有月底離開的，冬季生物會待到 2–3 月。" }
                }
              ]
            }
            </script>

            <h3 class="mt-4">相關工具與指南</h3>
            <ul>
              <li><a href="/guide/new-year">跨年倒數攻略</a>：12/31 流程、元旦 500 哩與 1 月魚蟲清單</li>
              <li><a href="/guide/festive-diy">節慶飾品 DIY 材料表</a>：18 張節慶 DIY 方程式、飾品怎麼搖、全做一輪材料總量</li>
              <li><a href="/guide/snowboy">雪人攻略</a>：完美雪人比例、秒數法與大雪花 DIY</li>
              <li><a href="/guide/toy-day">聖誕節玩具日攻略</a>：12/24 鈴鈴送禮流程、飾品怎麼搖、獎勵清單</li>
              <li><a href="/guide/make-money">動物森友會怎麼賺錢</a>：大頭菜、化石、搖錢樹賺鈴錢教學</li>
              <li><a href="/fish/list">魚圖鑑</a>／<a href="/insect/list">昆蟲圖鑑</a>：查每種生物的出現月份與時間</li>
              <li><a href="/animals/list">動物圖鑑</a>：查每位居民的個性、種族、生日與口頭禪</li>
            </ul>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
@endsection
