@php
  $ldUrl = 'https://doting.tw' . request()->getPathInfo() . (request()->filled('name') ? '?name=' . urlencode(request()->input('name')) : '');
  $ldGraph = [
    [
      '@type' => 'WebPage',
      '@id' => $ldUrl . '#webpage',
      'url' => $ldUrl,
      'name' => $ldName,
      'description' => $ldDescription,
      'inLanguage' => 'zh-TW',
      'isPartOf' => ['@type' => 'WebSite', 'name' => '豆丁森友會', 'url' => 'https://doting.tw/'],
      'breadcrumb' => ['@id' => $ldUrl . '#breadcrumb'],
    ],
    [
      '@type' => 'BreadcrumbList',
      '@id' => $ldUrl . '#breadcrumb',
      'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => '首頁', 'item' => 'https://doting.tw/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $ldListName, 'item' => 'https://doting.tw' . $ldListUrl],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $ldCrumbName ?? $ldName, 'item' => $ldUrl],
      ],
    ],
  ];
  if (!empty($ldImage)) {
    $ldGraph[0]['primaryImageOfPage'] = ['@type' => 'ImageObject', 'url' => 'https://doting.tw' . implode('/', array_map('rawurlencode', explode('/', $ldImage)))];
  }
@endphp
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $ldGraph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
