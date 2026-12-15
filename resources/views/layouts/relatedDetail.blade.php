@if(!empty($relatedItems) && count($relatedItems))
<div class="card mt-3">
  <div class="card-header">{{ $relatedTitle }}</div>
  <div class="card-body" style="font-size: 0.85rem; line-height: 2;">
    @foreach($relatedItems as $relatedItem)
      <a href="/{{ $relatedType }}/detail?name={{ urlencode($relatedItem['name']) }}" style="display: inline-block; margin-right: 0.75rem;">{{ $relatedItem['label'] }}</a>
    @endforeach
  </div>
</div>
@endif
