<div class="col-span-{{ $content['colspan'] ?? 1 }}">
    <!-- Slider utilizando Alpine.js -->
    <div 
        x-data="{
            currentIndex: 0,
            slides: {{ json_encode($content['slides'] ?? []) }},
            autoplayInterval: null,
            
            init() {
                console.log('Slides:', this.slides);
                if (this.slides.length > 0) {
                    this.startAutoplay();
                }
            },
            
            startAutoplay() {
                this.autoplayInterval = setInterval(() => {
                    this.next();
                }, 5000);
            },
            
            stopAutoplay() {
                clearInterval(this.autoplayInterval);
            },
            
            next() {
                this.currentIndex = this.currentIndex === this.slides.length - 1 ? 0 : this.currentIndex + 1;
            },
            
            prev() {
                this.currentIndex = this.currentIndex === 0 ? this.slides.length - 1 : this.currentIndex - 1;
            },
            
            goTo(index) {
                this.currentIndex = index;
            }
        }"
        @mouseenter="stopAutoplay"
        @mouseleave="startAutoplay"
        class="relative overflow-hidden rounded-lg"
        style="height: 400px;"
    >
        <!-- Debugging info -->
        <div x-show="slides.length === 0" class="bg-red-100 text-red-800 p-4 rounded">
            No hay diapositivas para mostrar
        </div>
        
        <!-- Slides -->
        <template x-for="(slide, index) in slides" :key="slide.id">
            <div 
                x-show="currentIndex === index"
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 transform scale-95"
                x-transition:enter-end="opacity-100 transform scale-100"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-95"
                class="absolute inset-0 w-full h-full"
            >
                <a :href="slide.redirect || '#'" :class="{'cursor-default': !slide.redirect}">
                    <img 
                        :src="slide.image" 
                        :alt="slide.alt || ''" 
                        class="w-full h-full object-cover"
                    />
                </a>
            </div>
        </template>
        
        <!-- Controls - only show if we have slides -->
        <div x-show="slides.length > 1" class="absolute inset-0 flex">
            <!-- Prev button -->
            <div class="flex items-center justify-start w-1/2">
                <button 
                    @click="prev" 
                    class="bg-white bg-opacity-30 hover:bg-opacity-50 rounded-full p-2 ml-4 focus:outline-none"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                </button>
            </div>
            
            <!-- Next button -->
            <div class="flex items-center justify-end w-1/2">
                <button 
                    @click="next" 
                    class="bg-white bg-opacity-30 hover:bg-opacity-50 rounded-full p-2 mr-4 focus:outline-none"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Indicators -->
        <div 
            x-show="slides.length > 1"
            class="absolute bottom-4 w-full flex justify-center space-x-2"
        >
            <template x-for="(slide, index) in slides" :key="index">
                <button 
                    @click="goTo(index)" 
                    class="w-3 h-3 rounded-full transition-colors duration-200 focus:outline-none"
                    :class="currentIndex === index ? 'bg-white' : 'bg-white/50 hover:bg-white/75'"
                ></button>
            </template>
        </div>
    </div>
</div>
