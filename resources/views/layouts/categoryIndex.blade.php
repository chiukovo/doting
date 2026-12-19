@if(!empty($ssrIndex) && count($ssrIndex))
<div class="card mt-3">
  <div class="card-header">{{ $ssrTitle }}（共 {{ count($ssrIndex) }} 項）</div>
  <div class="card-body" style="font-size: 0.85rem; line-height: 2;">
    @if(!empty($ssrIntro))
      <p>{{ $ssrIntro }}</p>
    @endif
    @foreach($ssrIndex as $ssrItem)
      <a href="{{ $ssrItem['href'] }}" style="display: inline-block; margin-right: 0.75rem;">{{ $ssrItem['label'] }}@if(!is_null($ssrItem['count']))（{{ $ssrItem['count'] }}）@endif</a>
    @endforeach
  </div>
</div>
@endif
