<?php

namespace Tests\Feature;

use App\Livewire\Landing\Elements\PlaylistVideos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PlaylistVideosTest extends TestCase
{
    use RefreshDatabase;

    public function test_videos_are_sorted_by_category(): void
    {
        // Datos de prueba
        $content = [
            'videos' => [
                [
                    'id' => 'video_1',
                    'title' => 'Video Categoría B',
                    'url' => 'https://www.youtube.com/watch?v=test1',
                    'description' => 'Descripción 1',
                    'userType' => 'Categoría B'
                ],
                [
                    'id' => 'video_2',
                    'title' => 'Video Categoría A',
                    'url' => 'https://www.youtube.com/watch?v=test2',
                    'description' => 'Descripción 2',
                    'userType' => 'Categoría A'
                ],
                [
                    'id' => 'video_3',
                    'title' => 'Video Categoría C',
                    'url' => 'https://www.youtube.com/watch?v=test3',
                    'description' => 'Descripción 3',
                    'userType' => 'Categoría C'
                ]
            ],
            'availableUserTypes' => [
                ['index' => 0, 'label' => 'Categoría A', 'value' => 'Categoría A'],
                ['index' => 1, 'label' => 'Categoría B', 'value' => 'Categoría B'],
                ['index' => 2, 'label' => 'Categoría C', 'value' => 'Categoría C']
            ]
        ];

        // Crear instancia del componente
        $component = new PlaylistVideos();
        $component->content = $content;
        $component->availableUserTypes = $content['availableUserTypes'];
        
        // Llamar al método de filtrado que incluye el ordenamiento
        $component->filterVideos();
        
        // Verificar que los videos están ordenados por categoría
        $expectedOrder = ['Categoría A', 'Categoría B', 'Categoría C'];
        $actualOrder = array_map(function($video) {
            return $video['userType'];
        }, $component->filteredVideos);
        
        $this->assertEquals($expectedOrder, $actualOrder);
    }

    public function test_videos_without_category_are_handled_correctly(): void
    {
        // Datos de prueba con videos sin categoría
        $content = [
            'videos' => [
                [
                    'id' => 'video_1',
                    'title' => 'Video Sin Categoría',
                    'url' => 'https://www.youtube.com/watch?v=test1',
                    'description' => 'Descripción 1',
                    'userType' => ''
                ],
                [
                    'id' => 'video_2',
                    'title' => 'Video Categoría A',
                    'url' => 'https://www.youtube.com/watch?v=test2',
                    'description' => 'Descripción 2',
                    'userType' => 'Categoría A'
                ]
            ],
            'availableUserTypes' => [
                ['index' => 0, 'label' => 'Categoría A', 'value' => 'Categoría A']
            ]
        ];

        // Crear instancia del componente
        $component = new PlaylistVideos();
        $component->content = $content;
        $component->availableUserTypes = $content['availableUserTypes'];
        
        // Llamar al método de filtrado
        $component->filterVideos();
        
        // Verificar que el video con categoría aparece primero
        $this->assertEquals('Categoría A', $component->filteredVideos[0]['userType']);
        $this->assertEquals('', $component->filteredVideos[1]['userType']);
    }
    
    public function test_category_validation_works_correctly(): void
    {
        // Datos de prueba con categorías válidas e inválidas
        $content = [
            'videos' => [
                [
                    'id' => 'video_1',
                    'title' => 'Video con categoría válida',
                    'url' => 'https://www.youtube.com/watch?v=test1',
                    'description' => 'Descripción 1',
                    'userType' => 'Categoría A'
                ],
                [
                    'id' => 'video_2',
                    'title' => 'Video con categoría inválida',
                    'url' => 'https://www.youtube.com/watch?v=test2',
                    'description' => 'Descripción 2',
                    'userType' => 'Categoría Inexistente'
                ],
                [
                    'id' => 'video_3',
                    'title' => 'Video sin categoría',
                    'url' => 'https://www.youtube.com/watch?v=test3',
                    'description' => 'Descripción 3',
                    'userType' => ''
                ]
            ],
            'availableUserTypes' => [
                ['index' => 0, 'label' => 'Categoría A', 'value' => 'Categoría A'],
                ['index' => 1, 'label' => 'Categoría B', 'value' => 'Categoría B']
            ]
        ];

        // Crear instancia del componente
        $component = new PlaylistVideos();
        $component->content = $content;
        $component->availableUserTypes = $content['availableUserTypes'];
        
        // Verificar validación de categorías
        $invalidVideos = $component->validateVideoCategories();
        $this->assertCount(1, $invalidVideos);
        $this->assertEquals('Video con categoría inválida', $invalidVideos[0]['title']);
        $this->assertEquals('Categoría Inexistente', $invalidVideos[0]['category']);
        
        // Verificar estadísticas
        $stats = $component->getCategoryStats();
        $this->assertArrayHasKey('Categoría A', $stats);
        $this->assertEquals(1, $stats['Categoría A']);
        $this->assertArrayHasKey('Sin categoría', $stats);
        $this->assertEquals(1, $stats['Sin categoría']);
        $this->assertArrayHasKey('Categorías inválidas', $stats);
        $this->assertEquals(1, $stats['Categorías inválidas']);
    }
}
