@props(['active' => false, 'type' => 'a'])

<?php if ($type=='a'): ?>
<a class="{{$active ? 'rounded-md bg-gray-950/50 px-3 py-2 text-sm font-medium text-white' : 'rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white' }}"
    aria-current="{{ $active ? ' page' : false }}"
    {{ $attributes }}
    >{{ $slot }}</a>
<?php else: ?>
<button class="{{$active ? 'rounded-md bg-gray-950/50 px-3 py-2 text-sm font-medium text-white' : 'rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white' }}"
    aria-current="{{ $active ? ' page' : false }}"
    {{ $attributes }}
    >{{ $slot }}</button>
<?php endif; ?>
