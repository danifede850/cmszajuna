@props(['content'])
<div class="container gap-2 mx-auto grid grid-cols-{{ $content['columns'] ?? 1 }} col-span-{{ $content['colspan'] ?? 1 }} h-fit">
    {{ $slot }}
</div>