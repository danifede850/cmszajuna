<x-landing.elements :content="$content">
    <div class="w-full aspect-video overflow-y-auto">
        <a class="twitter-timeline" data-lang="es" href="{{ $content['src'] }}"></a>
        <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
    </div>
</x-landing.elements>