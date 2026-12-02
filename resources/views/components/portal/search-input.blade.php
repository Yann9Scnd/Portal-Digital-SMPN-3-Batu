@props(['model' => 'search', 'placeholder' => 'Cari...', 'label' => 'Cari'])
<div class="relative sm:w-64">
    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs" aria-hidden="true"></i>
    <input wire:model.live.debounce.300ms="{{ $model }}" type="search" placeholder="{{ $placeholder }}" aria-label="{{ $label }}"
        class="w-full pl-9 pr-9 py-2.5 text-sm bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-navy-700 focus:border-navy-700">
    <i wire:loading wire:target="{{ $model }}" class="fas fa-spinner fa-spin absolute right-3.5 top-1/2 -translate-y-1/2 text-navy-600 text-xs" aria-hidden="true"></i>
</div>
