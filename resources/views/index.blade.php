@extends('layouts.web')
@section('title', 'LINE機器人')
@section('content')
<canvas id="birthday"></canvas>
<div id="app" class="content-wrap first" v-cloak>
  <div class="first-birthday" v-if="birthday != null">
    <div class="first-birthday-img" :class="show ? 'show' : ''">
      <img class="img-fluid" :src="'/animal/' + birthday.name + '.png'" :alt="birthday.name" v-if="typeof birthday.name !== 'undefined'">
    </div>
    <div class="first-birthday-text" style="margin-top: 60px">
      <span>今天是 @{{ date }}</span>
      <span>是 <a :href="'/animals/detail?name=' + birthday.name">@{{ birthday.name }}</a> 的生日！</span>
    </div>
  </div>
  <div class="first-nav-wrap">
    <ul class="first-nav-list">
      <li>
        <a href="/instructions" class="first-nav-item">
          <span class="t1">豆丁教學</span>
          <span class="t2">豆丁教學</span>
          <div class="black icon__instructions"></div>
          <div class="white icon__instructions"></div>
        </a>
      </li>
      <li>
        <a href="/update/version" class="first-nav-item">
          <span class="t1">更新資訊</span>
          <span class="t2">更新資訊</span>
          <div class="black icon__version"></div>
          <div class="white icon__version"></div>
        </a>
      </li>
      <li>
        <a href="https://forms.gle/Q7StMmonyGdL4rCFA" class="first-nav-item" target="_blank">
          <span class="t1">意見回饋</span>
          <span class="t2">意見回饋</span>
          <div class="black icon__feedback"></div>
          <div class="white icon__feedback"></div>
        </a>
      </li>
      <li>
        <a href="/animals/list" class="first-nav-item">
          <span class="t1">動物居民</span>
          <span class="t2">動物居民</span>
          <div class="black icon__animals"></div>
          <div class="white icon__animals"></div>
        </a>
      </li>
      <li>
        <a href="/npc/list" class="first-nav-item">
          <span class="t1">動物NPC</span>
          <span class="t2">動物NPC</span>
          <div class="black icon__npc"></div>
          <div class="white icon__npc"></div>
        </a>
      </li>
      <li>
        <a href="/museum/list" class="first-nav-item">
          <span class="t1">博物館</span>
          <span class="t2">博物館</span>
          <div class="black icon__museum"></div>
          <div class="white icon__museum"></div>
        </a>
      </li>
      <li>
        <a href="/diy/list" class="first-nav-item">
          <span class="t1">DIY方程式</span>
          <span class="t2">DIY方程式</span>
          <div class="black icon__diy"></div>
          <div class="white icon__diy"></div>
        </a>
      </li>
      <li>
        <a href="/furniture/list" class="first-nav-item">
          <span class="t1">家具</span>
          <span class="t2">家具</span>
          <div class="black icon__furniture"></div>
          <div class="white icon__furniture"></div>
        </a>
      </li>
      <li>
        <a href="/apparel/list" class="first-nav-item">
          <span class="t1">服飾</span>
          <span class="t2">服飾</span>
          <div class="black icon__apparel"></div>
          <div class="white icon__apparel"></div>
        </a>
      </li>
      <li>
        <a href="/plant/list" class="first-nav-item">
          <span class="t1">植物</span>
          <span class="t2">植物</span>
          <div class="black icon__plant"></div>
          <div class="white icon__plant"></div>
        </a>
      </li>
      <li>
        <a href="/kk/list" class="first-nav-item">
          <span class="t1">唱片</span>
          <span class="t2">唱片</span>
          <div class="black icon__kk"></div>
          <div class="white icon__kk"></div>
        </a>
      </li>
      <li>
        <a href="/donate" class="first-nav-item">
          <span class="t1">贊助豆丁</span>
          <span class="t2">贊助豆丁</span>
          <div class="black icon__donate"></div>
          <div class="white icon__donate"></div>
        </a>
      </li>
    </ul>
  </div>
  <div class="container">
    <div class="card mt-3" style="border:2px solid #c0392b;"><div class="card-body"><a href="/guide/fishing-tourney"><strong>🎣 1/9 釣魚大會攻略 — 積分、獎品與獎盃先看</strong></a><p>新年第一場釣魚大會 1/9 登場：怎麼衝分、獎品與銅銀金獎盃門檻、魚餌準備一次看。同期活動：<a href="/guide/festive-diy">節慶飾品 DIY 最後幾天（至 1/6）</a>、<a href="/guide/zodiac">摩羯座星星碎片季</a>、<a href="/guide/snowboy">雪人製作攻略</a>。</p></div></div>
  </div>
  <div class="container mt-3">
    <div class="card">
      <div class="card-header">動物森友會攻略</div>
      <div class="card-body">
        <div class="row">
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/february"><strong>2 月活動總覽：嘉年華 2/8、春節、情人節</strong></a>
            <p>嘉年華抓羽毛換家具、農曆新年與情人節季節商品、冬天 2/24 結束，2 月日期排成一張表。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/museum"><strong>博物館攻略：316 件捐贈一次看懂</strong></a>
            <p>魚80、蟲80、海洋生物40、化石73、藝術品43，藝術展廳解鎖與真假藝術品辨認。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/january"><strong>1 月活動總覽：重要日期一次看完</strong></a>
            <p>節慶季至 1/6、1/9 釣魚大會、1/19 星座換季、雪人季至 2/24，1 月截止日排成一張表。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/fishing-tourney"><strong>釣魚大會攻略（1/9）</strong></a>
            <p>積分怎麼衝、獎品與銅銀金獎盃門檻、魚餌準備，新年第一場先看這篇。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/turnip"><strong>大頭菜攻略：價格模式與賣出時機</strong></a>
            <p>四種價格走勢怎麼判斷、尖峰出現時機，買賣大頭菜前先對模式。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/villager-photo"><strong>村民照片攻略：親密度與送禮</strong></a>
            <p>親密度怎麼升、禮物怎麼送才有效，拿到村民照片的機率與方法。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/meteor-shower"><strong>流星雨許願攻略</strong></a>
            <p>傅珂怎麼找、許願上限與星星碎片刷取，星座家具材料來源一次看。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/coffee"><strong>鴿子老闆咖啡店攻略</strong></a>
            <p>咖啡店開店條件、外帶咖啡與每日獎勵，博物館二樓的固定行程。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/campsite"><strong>露營地刷島民攻略</strong></a>
            <p>amiibo 三天邀請流程、隨機訪客換島民方法，想換居民先看這篇。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/golden-tools"><strong>金色工具取得攻略</strong></a>
            <p>6 件金色工具解鎖條件與耐久一覽，金水壺、金斧頭怎麼拿。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/new-year"><strong>跨年倒數攻略（12/31–1/1）</strong></a>
            <p>12/31 服務處整天關閉先注意：倒數流程、螢光棒與新年帽怎麼拿、元旦 500 哩與 1 月魚蟲清單。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/festive-diy"><strong>節慶飾品 DIY 材料表（12/15–1/6）</strong></a>
            <p>節慶季開跑：18 張節慶 DIY 方程式材料表、飾品怎麼搖、方程式從氣球與村民取得。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/snowboy"><strong>雪人攻略：完美比例與大雪花</strong></a>
            <p>雪季每天堆完美雪人拿冰雪 DIY 與大雪花：眼睛/耳朵高度比例、17 秒/12 秒秒數法一次搞懂。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/seafood"><strong>海產圖鑑（全 40 種潛水生物）</strong></a>
            <p>裙帶菜到大硨磲全 40 種：南北半球月份、時間、影子大小與售價，12 月先衝海豬與鱈場蟹。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/flowers"><strong>花卉交配攻略（藍玫瑰／金玫瑰）</strong></a>
            <p>全 8 種花異色配方與機率表：藍玫瑰四步驟、金玫瑰金水壺條件、綠菊花與紫色花種法。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/zodiac"><strong>流星雨與星座家具攻略（12/22 摩羯座開跑）</strong></a>
            <p>許願上限 20、訪客加成 40、12 件星座 DIY 材料表，摩羯座擺飾材料先存好。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/island-rating"><strong>島嶼評價五星攻略（金水壺／鈴蘭）</strong></a>
            <p>開發 665＋景觀 450 點數門檻表、加分算法與卡 4 星的扣分條件一次看懂。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/december"><strong>12 月魚蟲圖鑑</strong></a>
            <p>北半球 12 月新進場魚蟲清單、完整出現時間與售價，遠東哲羅魚、皇帶魚先衝這兩種。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/toy-day"><strong>玩具日攻略（12/24）</strong></a>
            <p>鈴鈴送禮流程、飾品怎麼搖、玩具日獎勵清單，聖誕節前先看這篇準備。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/make-money"><strong>動物森友會怎麼賺錢</strong></a>
            <p>大頭菜、化石、搖錢樹與高價魚蟲的賺鈴錢教學，還房貸不用慢慢存。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/move-out"><strong>讓居民搬走教學</strong></a>
            <p>想換掉不喜歡的居民？搬走機制、時間旅行與 amiibo 換人方法整理。</p>
          </div>
          <div class="col-12 col-md-6 mt-2">
            <a href="/guide/switch-gear"><strong>動森周邊選購指南</strong></a>
            <p>amiibo 卡、Switch 主機與配件怎麼選，邀請指定居民上島前先看。</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="first-container container">
    <!-- 小橫條廣告 -->
    <div style="min-height: 280px">
      <ins class="adsbygoogle"
           style="display:block"
           data-ad-client="ca-pub-2560043137442562"
           data-ad-slot="4286195067"
           data-ad-format="auto"
           data-full-width-responsive="true"></ins>
      <script>
           $(document).ready(function(){(adsbygoogle = window.adsbygoogle || []).push({})})
      </script>
    </div>
    <div class="row">
      <div class="mt-3 col-12 col-md-4">
        <div class="card">
          <div class="card-header">
            豆丁搜尋排行榜
          </div>
          <div class="card-body">
            <ul class="list-group list-group-flush list-rank">
              <li class="list-group-item d-flex justify-content-between align-items-center" v-for="(rank, key) in ranking">
                <span class="list-rank-num" :class="'list-rank-num' + (key + 1)">@{{ key + 1}}</span>
                @{{ rank.text }}
                <span class="badge badge-light badge-pill">@{{ rank.number }}</span>
              </li>
            </ul>
            <div class="text-center mt-3">
              <a href="/statistics" class="btn btn-primary btn-block">查看更多</a>
            </div>
          </div>
        </div>
      </div>
      <div class="mt-3 col-12 col-md-8">
        <div class="card">
          <div class="card-header">
            <nav class="nav nav-pills">
              <div class="dropdown">
                <a class="btn dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <span v-if="isNorth">北半球</span>
                  <span v-else>南半球</span>
                </a>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                  <a class="dropdown-item" href="#" @click.prevent="isNorth = true">北半球</a>
                  <a class="dropdown-item" href="#" @click.prevent="isNorth = false">南半球</a>
                </div>
              </div>
              <a class="nav-item nav-link disabled" href="#" tabindex="-1" aria-disabled="true">現在可捕捉的</a>
              <a class="nav-item nav-link" href="#" :class="isFish ? 'active' : ''" @click.prevent="isFish = true">魚</a>
              <a class="nav-item nav-link" href="#" :class="isFish ? '' : 'active'" @click.prevent="isFish = false">昆蟲</a>
            </nav>
          </div>
          <div class="card-body">
            <ul class="first-season-list" v-show="isFish && isNorth">
              <li v-for="list in northFish">
                <a :href="'/fish/detail?name=' + list.name" class="link">
                  <span>@{{ list.name }}<br>$@{{ formatPrice(list.sell) }}</span>
                  <div class="table-img">
                    <img :src="'/other/' + list.name + '.png'" :alt="list.name">
                  </div>
                </a>
              </li>
            </ul>
            <ul class="first-season-list" v-show="isFish && !isNorth">
              <li v-for="list in southFish">
                <a :href="'/fish/detail?name=' + list.name" class="link">
                  <span>@{{ list.name }}<br>$@{{ formatPrice(list.sell) }}</span>
                  <div class="table-img">
                    <img :src="'/other/' + list.name + '.png'" :alt="list.name">
                  </div>
                </a>
              </li>
            </ul>
            <ul class="first-season-list" v-show="!isFish && isNorth">
              <li v-for="list in northInsect">
                <a :href="'/insect/detail?name=' + list.name" class="link">
                  <span>@{{ list.name }}<br>$@{{ formatPrice(list.sell) }}</span>
                  <div class="table-img">
                    <img :src="'/other/' + list.name + '.png'" :alt="list.name">
                  </div>
                </a>
              </li>
            </ul>
            <ul class="first-season-list" v-show="!isFish && !isNorth">
              <li v-for="list in southInsect">
                <a :href="'/insect/detail?name=' + list.name" class="link">
                  <span>@{{ list.name }}<br>$@{{ formatPrice(list.sell) }}</span>
                  <div class="table-img">
                    <img :src="'/other/' + list.name + '.png'" :alt="list.name">
                  </div>
                </a>
              </li>
            </ul>
          </div>
      </div>
    </div>
  </div>
</div>
<script src="/js/birthday.js"></script>
<script>
  Vue.use(GoTop);
  new Vue({
    el: '#app',
    data: {
      date: '',
      show: false,
      isNorth: 0,
      isFish: true,
      birthday: {},
      ranking: [],
      northFish: [],
      southFish: [],
      northInsect: [],
      southInsect: [],
    },
    mounted() {
      this.getIndexData()
    },
    methods: {
      formatPrice(money) {
        if (money == null) {
          return ''
        }

        return money.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,')
      },
      isMobile(){
        let flag = navigator.userAgent.match(/(phone|pad|pod|iPhone|iPod|ios|iPad|Android|Mobile|BlackBerry|IEMobile|MQQBrowser|JUC|Fennec|wOSBrowser|BrowserNG|WebOS|Symbian|Windows Phone)/i)
        return flag;
      },
      getIndexData() {
        axios.post('/indexData').then((response) => {
          const data = response.data
          this.birthday = data.birthday
          this.ranking = data.ranking
          this.date = data.date
          this.northFish = data.northFish
          this.southFish = data.southFish
          this.northInsect = data.northInsect
          this.southInsect = data.southInsect
          this.isNorth = data.isNorth
          window.setTimeout(( () => this.show = true ), 200)
        })
      }
    }
  })
</script>
@endsection