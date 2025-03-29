// Alpine Video Helpers
// Funciones auxiliares para el procesamiento de videos en componentes Alpine

document.addEventListener('alpine:init', () => {
    // Verificamos que Alpine exista y tenga el método addMagicProperty (Alpine v3+)
    if (typeof Alpine !== 'undefined') {
        if (typeof Alpine.addMagicProperty === 'function') {
            // Alpine v3 - Usar addMagicProperty
            Alpine.addMagicProperty('videoHelpers', () => ({
                // Función para formatear la URL del video para embebido
                formatVideoUrl(url) {
                    if (!url) return '';
                    
                    // YouTube
                    if (url.includes('youtube.com') || url.includes('youtu.be')) {
                        let videoId = '';
                        
                        if (url.includes('youtube.com/watch?v=')) {
                            videoId = url.split('v=')[1];
                            const ampersandPosition = videoId.indexOf('&');
                            if (ampersandPosition !== -1) {
                                videoId = videoId.substring(0, ampersandPosition);
                            }
                        } else if (url.includes('youtu.be/')) {
                            videoId = url.split('youtu.be/')[1];
                        }
                        
                        return `https://www.youtube.com/embed/${videoId}`;
                    }
                    
                    // Vimeo
                    if (url.includes('vimeo.com')) {
                        let videoId = url.split('vimeo.com/')[1];
                        return `https://player.vimeo.com/video/${videoId}`;
                    }
                    
                    // Para otros proveedores, devolver la URL tal cual
                    return url;
                },
                
                // Función para determinar el proveedor del video
                getVideoProvider(url) {
                    if (!url) return 'Video sin URL';
                    
                    if (url.includes('youtube') || url.includes('youtu.be')) {
                        return 'YouTube';
                    }
                    
                    if (url.includes('vimeo')) {
                        return 'Vimeo';
                    }
                    
                    return 'Video externo';
                }
            }));
        } else {
            // Alpine v2 - Asignar directamente a la propiedad
            if (!Alpine.$videoHelpers) {
                Alpine.$videoHelpers = {
                    // Función para formatear la URL del video para embebido
                    formatVideoUrl(url) {
                        if (!url) return '';
                        
                        // YouTube
                        if (url.includes('youtube.com') || url.includes('youtu.be')) {
                            let videoId = '';
                            
                            if (url.includes('youtube.com/watch?v=')) {
                                videoId = url.split('v=')[1];
                                const ampersandPosition = videoId.indexOf('&');
                                if (ampersandPosition !== -1) {
                                    videoId = videoId.substring(0, ampersandPosition);
                                }
                            } else if (url.includes('youtu.be/')) {
                                videoId = url.split('youtu.be/')[1];
                            }
                            
                            return `https://www.youtube.com/embed/${videoId}`;
                        }
                        
                        // Vimeo
                        if (url.includes('vimeo.com')) {
                            let videoId = url.split('vimeo.com/')[1];
                            return `https://player.vimeo.com/video/${videoId}`;
                        }
                        
                        // Para otros proveedores, devolver la URL tal cual
                        return url;
                    },
                    
                    // Función para determinar el proveedor del video
                    getVideoProvider(url) {
                        if (!url) return 'Video sin URL';
                        
                        if (url.includes('youtube') || url.includes('youtu.be')) {
                            return 'YouTube';
                        }
                        
                        if (url.includes('vimeo')) {
                            return 'Vimeo';
                        }
                        
                        return 'Video externo';
                    }
                };
            }
        }
    }
}); 