@props([
  'label',
  'desc',
  'icon',
  'url' => '#!',
  'ready' => false,
])

<a href="{{ $url }}"
   data-item-label="{{ strtolower($label . ' ' . $desc) }}"
   @if(!$ready) aria-disabled="true" onclick="return false;" @endif
   class="master-item-link flex items-center justify-between gap-3 p-3 rounded-xl border border-transparent transition-all {{ $ready ? 'hover:bg-primary-500/10 hover:border-primary-500 cursor-pointer' : 'cursor-default' }}">
  <div class="flex items-center gap-3 min-w-0 flex-1">
    <div class="w-10 h-10 rounded-lg inline-flex items-center justify-center shrink-0 {{ $ready ? 'bg-primary-500/10 text-primary-500' : 'bg-secondary-500/10 text-secondary-500' }}">
      <i class="{{ $icon }} text-xl leading-none"></i>
    </div>
    <div class="min-w-0 flex-1">
      <div class="font-medium text-sm truncate {{ $ready ? '' : 'text-muted' }}">{{ $label }}</div>
      <div class="text-xs text-muted truncate">{{ $desc }}</div>
    </div>
  </div>
  <div class="shrink-0">
    @if($ready)
      <i class="ti ti-chevron-right text-lg leading-none text-primary-500"></i>
    @else
      <span class="badge bg-secondary-500/10 text-secondary-500 text-[11px]">Segera</span>
    @endif
  </div>
</a>
