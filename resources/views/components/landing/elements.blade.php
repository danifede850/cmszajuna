@props(['content'])
<div class="container mx-auto grid grid-cols-{{ $content['columns'] ?? 1 }} gap-2 h-fit"
    @if(isset($content['showSectionBg']) && $content['showSectionBg']) 
    style="
        background-color: {{ $content['sectionBgColor'] ?? '#f8f9fa' }}; 
        border-radius: {{ $content['sectionBorderRadius'] ?? '12px' }}; 
        padding: {{ $content['sectionPadding'] ?? '20px' }};"
    @endif>
    {{ $slot }}
</div>