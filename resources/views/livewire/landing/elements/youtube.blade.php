<x-landing.elements :content="$content">
    <iframe class="w-full aspect-video rounded-2xl" src="{{ $content['src'] }}" title="YouTube video player" frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
</x-landing.elements>