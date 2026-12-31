@extends('layouts.web')
@section('title', '動森村民照片攻略：親密度等級、送禮加分與照片取得機率')
@section('description', '動物森友會村民照片怎麼拿？親密度從25點起算、150點起回禮有6%機率給照片、最高255點約10.2%。每天對話、包裝禮物、鑑定後化石與非原生水果送禮加分表、生日禮物與扣分行為一次看完。')
@section('content')
<div class="content-wrap">
  <div class="container">
    <h2 class="content-title">動物森友會村民照片攻略：親密度怎麼升、禮物怎麼送</h2>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">首頁</a></li>
        <li class="breadcrumb-item"><a href="/guide">攻略總覽</a></li>
        <li class="breadcrumb-item active" aria-current="page">村民照片攻略</li>
      </ol>
    </nav>
    <section class="post">
      <div class="row justify-content-md-center">
        <div class="col">
          <div class="post-body">
            <p>村民的相框照片是《集合啦！動物森友會》裡最有紀念價值的收藏品之一，背面還寫著村民的生日與座右銘。照片不是好感度滿了就必給，而是<strong>親密度夠高之後，村民回禮時有機率把照片當回禮送你</strong>，所以攻略重點是兩件事：把親密度穩定拉高、每天創造回禮機會。想先邀到喜歡的居民上島，可看<a href="/guide/campsite">露營地刷島民攻略</a>；居民資料查<a href="/animals/list">動物圖鑑</a>。</p>
            <p>先說結論：<strong>村民搬上島時親密度從 25 點起算，上限 255 點；150 點起回禮有約 6% 機率是照片，親密度越高機率越高，255 點約 10.2%</strong>。最穩定的升法是每天對話一次＋送一份用包裝紙包好的高價值禮物（鑑定後的化石、非原生水果一組），不要送垃圾、不要打村民。</p>

            <h3 class="mt-4">一、親密度等級：每個階段解鎖什麼</h3>
            <table class="table table-bordered">
              <thead><tr><th>等級</th><th>親密度</th><th>解鎖互動</th></tr></thead>
              <tbody>
                <tr><td>1</td><td>0–29</td><td>剛搬來的基本狀態（起始 25 點），村民偶爾會送你東西</td></tr>
                <tr><td>2</td><td>30–59</td><td>可以每天當面送禮物</td></tr>
                <tr><td>3</td><td>60–99</td><td>村民會幫你取綽號、想賣東西給你</td></tr>
                <tr><td>4</td><td>100–149</td><td>可以改村民的口頭禪</td></tr>
                <tr><td>5</td><td>150–199</td><td>可以改村民的招呼語；<strong>回禮開始有機率是照片（約 6% 起）</strong></td></tr>
                <tr><td>6</td><td>200–255</td><td>最高等級，村民會想買你身上的東西；照片機率隨點數上升，255 點約 10.2%</td></tr>
              </tbody>
            </table>
            <p>遊戲裡沒有顯示親密度的介面，只能用解鎖互動反推：能改口頭禪代表至少 100 點，能改招呼語代表至少 150 點、已經進入照片機率區。巴獵島的占卜師星薇（Katrina）付費占卜也能間接確認與某位村民的關係好壞。</p>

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

            <h3 class="mt-4">二、加分表：每天能做的事</h3>
            <ul>
              <li><strong>每天第一次對話 +1</strong>：最基本的日常，順便看村民有沒有委託。</li>
              <li><strong>送禮物（主來源）</strong>：家具 +3；花、魚、昆蟲、澆水壺、釣竿、村民喜歡的歌曲、符合其喜好顏色／風格的衣服 +2；其他非垃圾物品 +1。<strong>用包裝紙包起來再 +1</strong>，禮物價值越高還會再加：價值 250–749 鈴錢 +1，750 鈴錢以上依親密度再加 1–3 點。</li>
              <li><strong>完成村民委託 +1～3</strong>：找東西、送東西這類跑腿任務，成功交付加分；幫忙傳話送禮時，禮物有包裝給的點數也比沒包裝多。</li>
              <li><strong>抓跳蚤 +5</strong>：村民頭上冒黑煙、一直抓癢就是有跳蚤，用捕蟲網抓下來一次加 5 點，是單次加分最高的日常事件。</li>
              <li><strong>安慰生氣或難過的村民 +3</strong>：村民吵架或低落時去對話安慰。</li>
              <li><strong>生日禮物大加分</strong>：生日派對當天送包裝好的禮物，依禮物品質加 3–5 點，包裝再額外加 1–3 點，是一年一次的大補分機會，記得先在<a href="/animals/list">動物圖鑑</a>查村民生日。</li>
            </ul>
            <p>扣分行為也要避開：<strong>送垃圾 −2、用捕蟲網打村民或一直推擠 −3</strong>、村民生病時假裝有藥卻拿不出來 −1。想讓某位村民搬走也不是靠降低親密度，正確方法看<a href="/guide/move-out">怎麼讓居民搬走</a>。</p>

            <h3 class="mt-4">三、禮物怎麼選：不破壞村民家裝的刷法</h3>
            <p>送家具加分高，但村民會把家具擺進家裡，送多了會把原本的裝潢擠掉。想刷照片又不想破壞家裝，社群常用的兩種禮物是：</p>
            <ul>
              <li><strong>鑑定後的化石（包裝）</strong>：化石鑑定後價值高、村民不會把化石擺出來展示，每天挖到的化石鑑定完、重複的就包起來送人，同時還能配合<a href="/guide/make-money">賺錢攻略</a>的日常流程。</li>
              <li><strong>非原生水果一組（包裝）</strong>：自己島上沒有的水果售價較高，整組包起來送，價值容易跨過加分門檻，也不會被擺進家裡。原生水果價值低，效果差很多。</li>
              <li><strong>衣服要挑喜好</strong>：想送衣服就挑村民喜歡的顏色與風格（+2），送錯喜好只剩基本分，還可能被村民穿上身——介意的話就避開衣服類。</li>
            </ul>
            <p>流程建議：每天先跟目標村民對話（+1），再送一份包裝好的化石或水果（家具類基礎分＋包裝＋價值加成），有委託就順手完成。從 25 點升到 150 點照片區，以每天穩定送禮計算大約需要兩到三週；進入照片區後就是每天送禮等回禮開獎，6%–10% 的機率平均約 10–17 天出一張，運氣差時拖更久也正常，不要懷疑自己做錯。</p>

            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
            <ins class="adsbygoogle"
                 style="display:block"
                 data-ad-client="ca-pub-2560043137442562"
                 data-ad-slot="5054429360"
                 data-ad-format="auto"
                 data-full-width-responsive="true"></ins>
            <script>
                 (adsbygoogle = window.adsbygoogle || []).push({});
            </script>

            <h3 class="mt-4">四、常見問題</h3>
            <p><strong>Q：村民照片要親密度幾點才拿得到？</strong><br>
            150 點起，村民回禮時約有 6% 機率給照片，親密度越高機率越高，最高 255 點約 10.2%。能改村民招呼語就代表已達 150 點。</p>
            <p><strong>Q：送什麼禮物升親密度最快又不破壞家裝？</strong><br>
            包裝好的鑑定後化石，或整組包裝的非原生水果：價值高、加分多，村民也不會把化石和水果擺進家裡。記得一定要用包裝紙包，額外 +1 點。</p>
            <p><strong>Q：親密度怎麼看？</strong><br>
            遊戲沒有顯示介面，用解鎖互動反推：可每天送禮約 30 點、取綽號約 60 點、改口頭禪約 100 點、改招呼語約 150 點。</p>
            <p><strong>Q：打村民、送垃圾會怎樣？</strong><br>
            會扣親密度：送垃圾 −2，用捕蟲網打或一直推擠 −3。降低親密度也不會讓村民比較容易搬走，想換居民請看搬走攻略。</p>
            <p><strong>Q：照片可以重複拿到嗎？</strong><br>
            可以。拿到第一張之後繼續送禮，之後的回禮仍有機率再給同一位村民的照片，多出來的可以收藏或送朋友。</p>

            <script type="application/ld+json">
            {
              "@@context": "https://schema.org",
              "@@type": "FAQPage",
              "mainEntity": [
                {
                  "@@type": "Question",
                  "name": "動物森友會村民照片要親密度幾點才拿得到？",
                  "acceptedAnswer": { "@@type": "Answer", "text": "親密度150點起，村民回禮時約有6%機率給照片，親密度越高機率越高，最高255點約10.2%。能改村民招呼語就代表已達150點。" }
                },
                {
                  "@@type": "Question",
                  "name": "送什麼禮物升親密度最快又不破壞村民家裝？",
                  "acceptedAnswer": { "@@type": "Answer", "text": "包裝好的鑑定後化石，或整組包裝的非原生水果：價值高、加分多，村民也不會把化石和水果擺進家裡。用包裝紙包起來額外加1點。" }
                },
                {
                  "@@type": "Question",
                  "name": "動森親密度怎麼看？",
                  "acceptedAnswer": { "@@type": "Answer", "text": "遊戲沒有顯示介面，用解鎖互動反推：可每天送禮約30點、取綽號約60點、改口頭禪約100點、改招呼語約150點，起始值25點、上限255點。" }
                },
                {
                  "@@type": "Question",
                  "name": "打村民或送垃圾會扣親密度嗎？",
                  "acceptedAnswer": { "@@type": "Answer", "text": "會：送垃圾扣2點，用捕蟲網打村民或一直推擠扣3點。降低親密度不會讓村民比較容易搬走。" }
                },
                {
                  "@@type": "Question",
                  "name": "村民照片可以重複拿到嗎？",
                  "acceptedAnswer": { "@@type": "Answer", "text": "可以。拿到第一張後繼續送禮，之後的回禮仍有機率再給同一位村民的照片。" }
                }
              ]
            }
            </script>

            <h3 class="mt-4">相關工具與指南</h3>
            <ul>
              <li><a href="/animals/list">動物圖鑑</a>：查村民生日、性格與喜好</li>
              <li><a href="/guide/campsite">露營地刷島民攻略</a>：amiibo 三天邀請流程與換島民規則</li>
              <li><a href="/guide/move-out">怎麼讓居民搬走</a>：3 種方法完整教學</li>
              <li><a href="/guide/make-money">動物森友會怎麼賺錢</a>：化石、搖錢樹等穩定收入</li>
              <li><a href="/guide">攻略總覽</a>：全部攻略分類索引</li>
            </ul>
            <p>還缺喜歡的村民？amiibo 卡是最直接的邀請方式（本站為蝦皮分潤連結，透過連結購買不影響你的價格）：<a href="https://s.shopee.tw/5qAPO7kGQw" rel="nofollow sponsored" target="_blank">蝦皮搜尋動森 amiibo 卡</a>，選購前可先看<a href="/guide/switch-gear">動森周邊選購指南</a>。</p>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
@endsection
