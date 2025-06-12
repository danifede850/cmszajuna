<div class="bg-white rounded-xl shadow-lg overflow-hidden border border-zinc-200 border-b-zinc-300/80 dark:bg-zinc-800 dark:border-zinc-600">
    @if($image)
        <div class="w-full h-48 overflow-hidden">
            <img 
                src="{{ $image }}" 
                alt="Imagen del card" 
                class="w-full h-full object-cover"
            >
        </div>
    @endif
    
    <div class="p-4">
        @if($description)
            <p class="text-center text-lg leading-relaxed">
                {{ $description }}
            </p>
        @endif
    </div>
</div> 