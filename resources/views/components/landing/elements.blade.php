@props(['content'])
<div class="container gap-2 mx-auto grid grid-cols-{{ $content['columns'] ?? 1 }} col-span-{{ $content['colspan'] ?? 1 }} h-fit"
    @if(isset($content['showSectionBg']) && $content['showSectionBg']) 
    style="
        background-color: {{ $content['sectionBgColor'] ?? '#f8f9fa' }}; 
        border-radius: {{ $content['sectionBorderRadius'] ?? '12px' }}; 
        padding: {{ $content['sectionPadding'] ?? '20px' }};"
    @endif>
    {{ $slot }}
</div>