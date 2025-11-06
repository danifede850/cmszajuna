<x-landing.elements :content="$content">
    <div class="flex flex-col space-y-2">
        <!-- Slider utilizando Alpine.js -->
        <div 
            x-data="{
                activeSlide: 0,
                slides: {{ json_encode($content['slides'] ?? []) }},
                totalSlides: {{ json_encode(count($content['slides'] ?? [])) }},
                autoplayInterval: null,
                
                init() {
                    if (this.totalSlides > 0) {
                        this.startAutoplay();
                    }
                },
                
                startAutoplay() {
                    this.autoplayInterval = setInterval(() => {
                        this.nextSlide();
                    }, 5000);
                },
                
                stopAutoplay() {
                    clearInterval(this.autoplayInterval);
                },
                
                nextSlide() {
                    this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                },
                
                prevSlide() {
                    this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
                },
                
                goToSlide(index) {
                    this.activeSlide = index;
                }
            }"
            @mouseenter="stopAutoplay()"
            @mouseleave="startAutoplay()"
            class="relative w-full overflow-hidden rounded-lg {{ $content['height'] === 'aspect-video' ? 'aspect-video' : ($content['height'] === 'aspect-8-3' ? 'aspect-8-3' : ($content['height'] ?? 'h-64')) }}"
            @if($content['height'] === 'aspect-8-3')
            style="inline-size: 100%; block-size: auto; aspect-ratio: 8 / 3; border-radius: 12px;"
            @endif
        >
            <!-- Slides Container - Efecto de slide con translateX -->
            <div class="flex transition-transform duration-500 ease-in-out" 
                 :style="{ transform: `translateX(-${activeSlide * 100}%)` }">
                <template x-for="(slide, index) in slides" :key="slide.id">
                    <div class="w-full flex-shrink-0 {{ $content['height'] === 'aspect-video' ? 'aspect-video' : ($content['height'] === 'aspect-8-3' ? 'aspect-8-3' : ($content['height'] ?? 'h-64')) }}"
                         @if($content['height'] === 'aspect-8-3')
                         style="inline-size: 100%; block-size: auto; aspect-ratio: 8 / 3;"
                         @endif>
                        <a :href="slide.redirect || '#'" :class="{'cursor-default': !slide.redirect}" class="block h-full">
                            <img 
                                :src="slide.image" 
                                :alt="slide.alt || ''" 
                                class="w-full h-full object-cover"
                            />
                        </a>
                    </div>
                </template>
                
                <!-- Mensaje cuando no hay diapositivas -->
                <div x-show="totalSlides === 0" class="w-full flex-shrink-0 {{ $content['height'] === 'aspect-video' ? 'aspect-video' : ($content['height'] === 'aspect-8-3' ? 'aspect-8-3' : ($content['height'] ?? 'h-64')) }} bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center"
                     @if($content['height'] === 'aspect-8-3')
                     style="inline-size: 100%; block-size: auto; aspect-ratio: 8 / 3;"
                     @endif>
                    <p class="text-zinc-500 dark:text-zinc-400">No hay imágenes en el slider</p>
                </div>
            </div>
            
            <!-- Controls - only show if we have slides -->
            <div x-show="totalSlides > 1" class="absolute inset-0 pointer-events-none">
                <div class="flex items-center justify-between h-full px-4">
                    <!-- Prev button -->
                    <button 
                        @click="prevSlide()" 
                        class="bg-black/20 dark:bg-white/20 text-white dark:text-zinc-800 p-2 rounded-full hover:bg-black/40 dark:hover:bg-white/40 focus:outline-none pointer-events-auto"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                    </button>
                    
                    <!-- Next button -->
                    <button 
                        @click="nextSlide()" 
                        class="bg-black/20 dark:bg-white/20 text-white dark:text-zinc-800 p-2 rounded-full hover:bg-black/40 dark:hover:bg-white/40 focus:outline-none pointer-events-auto"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Indicators debajo del slider -->
        <div 
            x-show="totalSlides > 1"
            class="flex justify-center items-center gap-2 mt-2"
        >
            <template x-for="(slide, index) in slides" :key="index">
                <button 
                    @click="goToSlide(index)" 
                    class="w-2.5 h-2.5 rounded-full transition-all duration-300 focus:outline-none"
                    :class="activeSlide === index ? 'bg-blue-900 scale-125' : 'bg-gray-300 scale-100 hover:bg-gray-400'"
                ></button>
            </template>
        </div>
    </div>
</x-landing.elements>