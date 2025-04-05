@props(['content'])
<div class="container mx-auto grid grid-cols-{{ $content['columns'] ?? 1 }} col-span-{{ $content['colspan'] ?? 1 }}">
    {{ $slot }}
</div>