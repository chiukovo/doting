<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Route::get('/search', 'LineBotController@search');
//Route::get('/getApi', 'LineBotController@getApi');

//main
Route::post('/message', 'AnimalCrossingController@message');

//statistics
Route::get('/statistics', 'AnimalWebCrossingController@statistics');
Route::post('/statistics/getData', 'AnimalWebCrossingController@statisticsGetData');

//donate
Route::get('/donate', function () {

	$donate = DB::table('donate')
	    ->orderBy('id', 'desc')
	    ->get()
	    ->toArray();

  return view('donate', [
  	'donate' => $donate
  ]);
});

//index
Route::get('/', 'IndexController@index');
Route::post('/indexData', 'IndexController@indexData');

//update
Route::get('/update/version', function () {
  return view('update');
});

//update
Route::get('/instructions', function () {
  return view('instructions');
});

//guide: how to make a villager move out
Route::get('/guide/move-out', function () {
  return view('guides.move-out');
});

//guide: Animal Crossing / Switch gear buying guide
Route::get('/guide/switch-gear', function () {
  return view('guides.switch-gear');
});

//guide: how to make bells (turnips, fossils, money trees)
Route::get('/guide/make-money', function () {
  return view('guides.make-money');
});

//guide: perfect snowboy (winter snow season)
Route::get('/guide/snowboy', function () {
  return view('guides.snowboy');
});

//guide: Festive season ornament DIY recipes (12/15-1/6)
Route::get('/guide/festive-diy', function () {
  return view('guides.festive-diy');
});

//guide: index hub listing all 12 guides
Route::get('/guide', function () {
  return view('guides.index');
});

//guide: Toy Day (Christmas) event walkthrough
Route::get('/guide/toy-day', function () {
  return view('guides.toy-day');
});

//guide: December critters (Northern Hemisphere), lists from DB month columns
Route::get('/guide/december', function () {
  $december = function ($table) {
    return DB::table($table)
      ->whereIn('m12', ['全', '北'])
      ->orderBy('sell', 'desc')
      ->get()
      ->map(function ($row) {
        $row->is_new = !in_array($row->m11, ['全', '北']);
        return $row;
      });
  };
  return view('guides.december', [
    'fish' => $december('fish'),
    'insect' => $december('insect'),
  ]);
});

//guide: Flower breeding (all 8 species hybrid recipes, blue/gold roses)
Route::get('/guide/flowers', function () {
  return view('guides.flowers');
});

//guide: Island rating 5 stars (development 665 / scenery 450 thresholds)
Route::get('/guide/island-rating', function () {
  return view('guides.island-rating');
});

//guide: Golden tools (6 unlock conditions + durability)
Route::get('/guide/golden-tools', function () {
  return view('guides.golden-tools');
});

//guide: Fishing Tourney (2027-01-09, points/prizes/gold trophy)
Route::get('/guide/fishing-tourney', function () {
  return view('guides.fishing-tourney');
});

//guide: Campsite villager hunting (amiibo 3-day invite, random camper swap)
Route::get('/guide/campsite', function () {
  return view('guides.campsite');
});

//guide: Brewster cafe (unlock conditions, takeout, 51-day rewards)
Route::get('/guide/coffee', function () {
  return view('guides.coffee');
});

//guide: meteor shower wishing (Celeste, star fragment farming)
Route::get('/guide/meteor-shower', function () {
  return view('guides.meteor-shower');
});

//guide: turnip stalk market (price patterns, spike timing)
Route::get('/guide/turnip', function () {
  return view('guides.turnip');
});

//guide: villager photo & friendship points (150+ photo chance, gift table)
Route::get('/guide/villager-photo', function () {
  return view('guides.villager-photo');
});

//guide: January events overview
Route::get('/guide/january', function () {
  return view('guides.january');
});

//guide: February events overview (Festivale 2027-02-08, Lunar New Year, Valentine's)
Route::get('/guide/february', function () {
  return view('guides.february');
});

//guide: Museum completion (316 donations, art wing unlock)
Route::get('/guide/museum', function () {
  return view('guides.museum');
});

//guide: Shooting stars & zodiac furniture (wishing caps, 12 zodiac DIY)
Route::get('/guide/zodiac', function () {
  return view('guides.zodiac');
});

//guide: Sea creatures (all 40 diving critters)
Route::get('/guide/seafood', function () {
  return view('guides.seafood');
});

//guide: New Year countdown + January critters (Northern Hemisphere), lists from DB month columns
Route::get('/guide/new-year', function () {
  $january = function ($table) {
    return DB::table($table)
      ->whereIn('m1', ['全', '北'])
      ->orderBy('sell', 'desc')
      ->get();
  };
  return view('guides.new-year', [
    'fish' => $january('fish'),
    'insect' => $january('insect'),
  ]);
});

//家具服飾api
Route::post('/items/search', 'ItemsController@getItemsSearch');
Route::get('/items/getAllType', 'ItemsController@getAllType');


//家具服飾all
Route::get('/items/all/list', 'ItemsController@list')->name('all');

//家具
Route::get('/furniture/list', 'ItemsController@list')->name('furniture');
Route::get('/furniture/detail', 'ItemsController@furnitureDetail');

//服飾
Route::get('/apparel/list', 'ItemsController@list')->name('apparel');
Route::get('/apparel/detail', 'ItemsController@apparelDetail');

//植物
Route::get('/plant/list', 'ItemsController@list')->name('plant');

//動物
Route::get('/animals/list', 'AnimalWebCrossingController@list');
Route::get('/animals/detail', 'AnimalWebCrossingController@detail');
Route::post('/animals/search', 'AnimalWebCrossingController@getAnimalSearch');
Route::get('/animals/getAllType', 'AnimalWebCrossingController@getAllType');
//print path
Route::get('/animals/compatible/image', 'AnimalWebCrossingController@compatibleImage');

//相容度分析
Route::get('/animals/compatible', 'AnimalWebCrossingController@compatible')->name('analysis');
Route::get('/animals/compatible/print', 'AnimalWebCrossingController@compatiblePrint');
Route::post('/animals/getAnimalsGroupRace', 'AnimalWebCrossingController@getAnimalsGroupRace');
Route::get('/animals/analysis', 'AnimalWebCrossingController@analysis');
//Route::post('/animals/saveImg', 'AnimalWebCrossingController@saveImg');

//npc
Route::get('/npc/list', 'AnimalWebCrossingController@list')->name('npc');

//博物館
Route::get('/museum/list', 'MuseumController@list')->name('museum');
Route::post('/museum/search', 'MuseumController@getMuseumSearch');

//畫
Route::get('/art/list', 'ArtController@list')->name('art');
Route::get('/art/detail', 'ArtController@detail');
Route::post('/art/search', 'ArtController@getArtSearch');

//表情
Route::get('/expression/list', 'ExpressionController@list')->name('expression');
Route::get('/expression/detail', 'ExpressionController@detail');
Route::post('/expression/search', 'ExpressionController@getSearch');
Route::get('/expression/getAllType', 'ExpressionController@getAllType');

//魚
Route::get('/fish/list', 'FishController@list')->name('fish');
Route::get('/fish/detail', 'FishController@detail');
Route::post('/fish/search', 'FishController@getFishSearch');

//昆蟲
Route::get('/insect/list', 'InsectController@list')->name('insect');
Route::get('/insect/detail', 'InsectController@detail');
Route::post('/insect/search', 'InsectController@getInsectSearch');

//化石
Route::get('/fossil/list', 'FossilController@list')->name('fossil');
Route::get('/fossil/detail', 'FossilController@detail');
Route::post('/fossil/search', 'FossilController@getFossilSearch');

//Diy
Route::get('/diy/list', 'DiyController@list');
Route::get('/diy/detail', 'DiyController@detail');
Route::post('/diy/search', 'DiyController@getDiySearch');

//kk
Route::get('/kk/list', 'KKController@list')->name('kk');
Route::post('/kk/search', 'KKController@getKKSearch');
Route::get('/kk/detail', 'KKController@detail');

//test
Route::get('/test', 'AnimalCrossingController@index');
Route::get('/getConstellation', 'ApiController@getConstellation');

//line login
Route::get('/logout', 'LineLoginController@logout');
Route::get('/line/login/callback', 'LineLoginController@callback');

//toggleLike
Route::post('/toggleLike', 'LikeController@toggleLike');
Route::get('/like/count', 'LikeController@getCount');

//交友區
Route::get('/friend/list', 'WebUserController@friendList');
Route::post('/friend/search', 'WebUserController@friendSearch');

Route::group(['middleware' => ['webAuth']], function() {
	Route::get('/user', 'WebUserController@index');
	Route::get('/user/info', 'WebUserController@info');
	Route::post('/user/save', 'WebUserController@editInfo');
	Route::post('/user/cai/save', 'WebUserController@editCai');
});

//爬蟲
/*Route::get('/getAmiibo', 'ApiController@getAmiibo');
Route::get('/getExpression', 'ApiController@getExpression');
Route::get('/getMuseum', 'ApiController@getMuseum');
Route::get('/getRecipes', 'ApiController@getRecipes');
Route::get('/getKKZhName', 'ApiController@getKKZhName');
Route::get('/getNewFurniture', 'ApiController@getNewFurniture');
Route::get('/getAnimalIcon', 'ApiController@getAnimalIcon');
Route::get('/getAnimalApi', 'ApiController@getAnimalApi');
Route::get('/getFishApi', 'ApiController@getFishApi');
Route::get('/getInsectApi', 'ApiController@getInsectApi');
Route::get('/getAnimalDetail', 'ApiController@getAnimalDetail');
Route::get('/getAnimalEnWeb', 'ApiController@getAnimalEnWeb');
Route::get('/getDiy', 'ApiController@getDiy');
Route::get('/apiItems', 'ApiController@getItems');
Route::get('/getClothes', 'ApiController@getClothes');
Route::get('/itemsToZh', 'ApiController@itemsToZh');
Route::get('/getAnimalHome', 'ApiController@getAnimalHome');
Route::get('/getAnimalCard', 'ApiController@getAnimalCard');
Route::get('/getArtwork', 'ApiController@getArtwork');
Route::get('/getFossil', 'ApiController@getFossil');
Route::get('/getPlant', 'ApiController@getPlant');
Route::get('/getKK', 'ApiController@getKK');
Route::get('/transData', 'ApiController@transData');
Route::get('/updateItems', 'ApiController@updateItems');*/

//sitemap (dynamic: static pages + all detail pages)
Route::get('/sitemap.xml', function () {
    $static = [
        '/', '/instructions', '/statistics', '/donate',
        '/items/all/list', '/furniture/list', '/apparel/list', '/plant/list',
        '/animals/list', '/animals/compatible',
        '/npc/list', '/museum/list', '/art/list', '/expression/list',
        '/fish/list', '/insect/list', '/fossil/list', '/diy/list',
        '/kk/list', '/friend/list',
        '/guide', '/guide/move-out', '/guide/switch-gear', '/guide/make-money', '/guide/toy-day', '/guide/december', '/guide/snowboy', '/guide/festive-diy', '/guide/new-year', '/guide/seafood', '/guide/flowers', '/guide/zodiac', '/guide/island-rating', '/guide/golden-tools', '/guide/fishing-tourney', '/guide/campsite', '/guide/coffee', '/guide/meteor-shower', '/guide/turnip', '/guide/villager-photo', '/guide/january', '/guide/february', '/guide/museum',
    ];
    $urls = [];
    foreach ($static as $path) {
        $urls[] = 'https://doting.tw' . $path;
    }
    $detailTypes = [
        'animals' => ['animal', 'name'],
        'art' => ['art', 'name'],
        'fish' => ['fish', 'name'],
        'insect' => ['insect', 'name'],
        'kk' => ['kk', 'img_name'],
    ];
    foreach ($detailTypes as $type => $cfg) {
        $names = DB::table($cfg[0])->pluck($cfg[1]);
        foreach ($names as $name) {
            if ($name === null || $name === '') continue;
            $urls[] = 'https://doting.tw/' . $type . '/detail?name=' . urlencode($name);
        }
    }
    // furniture/apparel detail pages: one per distinct item name
    $apparelCategories = \App\Services\ItemsServices::getFurnitureAllType();
    foreach (['furniture' => false, 'apparel' => true] as $kind => $isApparel) {
        $itemQuery = DB::table('items_new')->whereNotNull('name')->where('name', '!=', '');
        if ($isApparel) {
            $itemQuery->whereIn('category', $apparelCategories);
        } else {
            $itemQuery->whereNotIn('category', $apparelCategories);
        }
        foreach ($itemQuery->distinct()->pluck('name') as $name) {
            $urls[] = 'https://doting.tw/' . $kind . '/detail?name=' . urlencode($name);
        }
    }
    // diy/fossil/expression detail pages: one per distinct name
    foreach (['diy' => 'diy', 'fossil' => 'fossil', 'expression' => 'expression'] as $kind => $table) {
        foreach (DB::table($table)->whereNotNull('name')->where('name', '!=', '')->distinct()->pluck('name') as $name) {
            $urls[] = 'https://doting.tw/' . $kind . '/detail?name=' . urlencode($name);
        }
    }
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $url) {
        $xml .= '  <url><loc>' . htmlspecialchars($url, ENT_XML1) . '</loc></url>' . "\n";
    }
    $xml .= '</urlset>' . "\n";
    return response($xml, 200, ['Content-Type' => 'application/xml']);
});
