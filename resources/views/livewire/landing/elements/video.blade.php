<x-landing.elements :content="$content">
    @if (count($content['items'] ?? []) > 0)
        <div class="space-y-6 p-3" style="background-color: {{ $content['background'] ?? '#f3f4f6' }}; border-radius: 0.5rem;">
            @foreach ($content['items'] as $item)
                <div class="w-full rounded-lg p-4" style="background-color: {{ $item['background'] ?? '#f3f4f6' }};">
                    @if(isset($item['title']) && $item['title'])
                        <h3 class="text-lg font-semibold mb-3 text-center">{{ $item['title'] }}</h3>
                    @endif
                    <div class="w-full aspect-video">
                        <video class="w-full h-full rounded-lg shadow-lg" controls controlsList="nodownload" preload="metadata">
                            <source src="{{ $item['src'] }}" type="video/mp4">
                            <source src="{{ $item['src'] }}" type="video/webm">
                            <source src="{{ $item['src'] }}" type="video/ogg">
                            Tu navegador no soporta el elemento de video.
                        </video>
                    </div>
                </div>
            @endforeach
        </div>
    @elseif ($content['src'] != '')
        <div class="p-4 rounded-lg" style="background-color: {{ $content['background'] ?? '#f3f4f6' }};">
            @if(isset($content['title']) && $content['title'])
                <h3 class="text-lg font-semibold mb-3 text-center">{{ $content['title'] }}</h3>
            @endif
            <div class="w-full aspect-video">
                <video class="w-full h-full rounded-lg shadow-lg" controls controlsList="nodownload" preload="metadata">
                    <source src="{{ $content['src'] }}" type="video/mp4">
                    <source src="{{ $content['src'] }}" type="video/webm">
                    <source src="{{ $content['src'] }}" type="video/ogg">
                    Tu navegador no soporta el elemento de video.
                </video>
            </div>
        </div>
    @endif
</x-landing.elements> 