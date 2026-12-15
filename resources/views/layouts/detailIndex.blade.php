@if(!empty($indexNames) && count($indexNames))
<div class="card mt-3">
  <div class="card-header">{{ $indexTitle }}（共 {{ count($indexNames) }} 筆，點名字看詳情）</div>
  <div class="card-body" style="font-size: 0.85rem; line-height: 2;">
    @foreach($indexNames as $indexName)
      <a href="/{{ $indexType }}/detail?name={{ urlencode($indexName) }}" style="display: inline-block; margin-right: 0.75rem;">{{ $indexName }}</a>
    @endforeach
  </div>
</div>
@endif
