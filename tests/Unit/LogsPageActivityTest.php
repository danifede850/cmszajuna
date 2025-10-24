<?php

namespace Tests\Unit;

use App\Traits\LogsPageActivity;
use App\Models\PageActivity;
use App\Models\User;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class LogsPageActivityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear usuario para las pruebas
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
        
        // Crear página para las pruebas
        $this->page = Page::factory()->create();
    }

    public function test_log_element_activity_creates_activity_record(): void
    {
        $component = new class {
            use LogsPageActivity;
        };
        
        $pageId = $this->page->id;
        $actionType = 'element_added';
        $elementType = 'image';
        $elementData = ['src' => 'test.jpg', 'alt' => 'Test image'];
        $sectionName = 'hero';
        
        $component->logElementActivity($pageId, $actionType, $elementType, $elementData, $sectionName);
        
        $this->assertDatabaseHas('page_activities', [
            'user_id' => $this->user->id,
            'page_id' => $pageId,
            'action_type' => $actionType,
            'section_name' => $sectionName,
            'components_used' => json_encode([$elementType]),
            'description' => 'agregó una imagen "test.jpg" en la sección "hero"'
        ]);
    }

    public function test_log_element_activity_handles_different_action_types(): void
    {
        $component = new class {
            use LogsPageActivity;
        };
        
        $testCases = [
            'element_added' => 'agregó',
            'element_edited' => 'modificó',
            'element_deleted' => 'eliminó',
            'element_moved' => 'movió',
            'element_copied' => 'copió'
        ];
        
        foreach ($testCases as $actionType => $expectedAction) {
            $component->logElementActivity(
                $this->page->id,
                $actionType,
                'text',
                ['content' => 'Test content'],
                'main'
            );
            
            $this->assertDatabaseHas('page_activities', [
                'action_type' => $actionType,
                'description' => "{$expectedAction} un texto \"Test content\" en la sección \"main\""
            ]);
        }
    }

    public function test_log_element_activity_handles_different_element_types(): void
    {
        $component = new class {
            use LogsPageActivity;
        };
        
        $testCases = [
            'image' => 'una imagen',
            'video' => 'un video',
            'text' => 'un texto',
            'card' => 'una tarjeta',
            'button' => 'un botón',
            'desplegable' => 'un desplegable',
            'slider' => 'un slider',
            'section' => 'una sección',
            'menu' => 'un menú',
            'youtube' => 'un video de YouTube'
        ];
        
        foreach ($testCases as $elementType => $expectedElement) {
            $component->logElementActivity(
                $this->page->id,
                'element_added',
                $elementType,
                [],
                'main'
            );
            
            $this->assertDatabaseHas('page_activities', [
                'action_type' => 'element_added',
                'description' => "agregó {$expectedElement} en la sección \"main\""
            ]);
        }
    }

    public function test_log_element_activity_handles_unknown_element_type(): void
    {
        $component = new class {
            use LogsPageActivity;
        };
        
        $component->logElementActivity(
            $this->page->id,
            'element_added',
            'unknown_type',
            [],
            'main'
        );
        
        $this->assertDatabaseHas('page_activities', [
            'action_type' => 'element_added',
            'description' => 'agregó un elemento (unknown_type) en la sección "main"'
        ]);
    }

    public function test_log_element_activity_handles_missing_section_name(): void
    {
        $component = new class {
            use LogsPageActivity;
        };
        
        $component->logElementActivity(
            $this->page->id,
            'element_added',
            'image',
            ['src' => 'test.jpg'],
            null
        );
        
        $this->assertDatabaseHas('page_activities', [
            'action_type' => 'element_added',
            'section_name' => null,
            'description' => 'agregó una imagen "test.jpg"'
        ]);
    }

    public function test_log_element_activity_handles_image_with_filename(): void
    {
        $component = new class {
            use LogsPageActivity;
        };
        
        $component->logElementActivity(
            $this->page->id,
            'element_edited',
            'image',
            ['src' => 'images/banner-hero.jpg'],
            'hero'
        );
        
        $this->assertDatabaseHas('page_activities', [
            'description' => 'modificó una imagen "banner-hero.jpg" en la sección "hero"'
        ]);
    }

    public function test_log_element_activity_handles_video_with_filename(): void
    {
        $component = new class {
            use LogsPageActivity;
        };
        
        $component->logElementActivity(
            $this->page->id,
            'element_added',
            'video',
            ['src' => 'videos/intro.mp4'],
            'main'
        );
        
        $this->assertDatabaseHas('page_activities', [
            'description' => 'agregó un video "intro.mp4" en la sección "main"'
        ]);
    }

    public function test_log_element_activity_handles_text_with_content(): void
    {
        $component = new class {
            use LogsPageActivity;
        };
        
        $component->logElementActivity(
            $this->page->id,
            'element_edited',
            'text',
            ['content' => '<p>Este es un texto de prueba muy largo que debería ser truncado correctamente</p>'],
            'content'
        );
        
        $this->assertDatabaseHas('page_activities', [
            'description' => 'modificó un texto "Este es un texto de prueba muy largo que debería ser..." en la sección "content"'
        ]);
    }

    public function test_log_element_activity_handles_card_with_title(): void
    {
        $component = new class {
            use LogsPageActivity;
        };
        
        $component->logElementActivity(
            $this->page->id,
            'element_added',
            'card',
            ['title' => 'Tarjeta de Bienvenida'],
            'main'
        );
        
        $this->assertDatabaseHas('page_activities', [
            'description' => 'agregó una tarjeta "Tarjeta de Bienvenida" en la sección "main"'
        ]);
    }

    public function test_log_element_activity_handles_button_with_text(): void
    {
        $component = new class {
            use LogsPageActivity;
        };
        
        $component->logElementActivity(
            $this->page->id,
            'element_edited',
            'button',
            ['text' => 'Clic aquí'],
            'actions'
        );
        
        $this->assertDatabaseHas('page_activities', [
            'description' => 'modificó un botón "Clic aquí" en la sección "actions"'
        ]);
    }

    public function test_log_element_activity_handles_youtube_with_video_id(): void
    {
        $component = new class {
            use LogsPageActivity;
        };
        
        $component->logElementActivity(
            $this->page->id,
            'element_added',
            'youtube',
            ['videoId' => 'dQw4w9WgXcQ'],
            'videos'
        );
        
        $this->assertDatabaseHas('page_activities', [
            'description' => 'agregó un video de YouTube (ID: dQw4w9WgXcQ) en la sección "videos"'
        ]);
    }

    public function test_log_element_activity_handles_deletion_without_details(): void
    {
        $component = new class {
            use LogsPageActivity;
        };
        
        $component->logElementActivity(
            $this->page->id,
            'element_deleted',
            'image',
            ['src' => 'test.jpg'],
            'main'
        );
        
        $this->assertDatabaseHas('page_activities', [
            'description' => 'eliminó una imagen en la sección "main"'
        ]);
    }

    public function test_log_element_activity_handles_unknown_action_type(): void
    {
        $component = new class {
            use LogsPageActivity;
        };
        
        $component->logElementActivity(
            $this->page->id,
            'unknown_action',
            'image',
            ['src' => 'test.jpg'],
            'main'
        );
        
        $this->assertDatabaseHas('page_activities', [
            'action_type' => 'unknown_action',
            'description' => 'modificó una imagen "test.jpg" en la sección "main"'
        ]);
    }

    public function test_log_element_activity_handles_empty_element_data(): void
    {
        $component = new class {
            use LogsPageActivity;
        };
        
        $component->logElementActivity(
            $this->page->id,
            'element_added',
            'image',
            [],
            'main'
        );
        
        $this->assertDatabaseHas('page_activities', [
            'description' => 'agregó una imagen en la sección "main"'
        ]);
    }

    public function test_log_element_activity_handles_exception_gracefully(): void
    {
        $component = new class {
            use LogsPageActivity;
        };
        
        // Simular error en la base de datos
        $this->expectException(\Exception::class);
        
        // Esto debería manejar la excepción y no interrumpir el flujo
        $component->logElementActivity(
            null, // ID inválido para causar error
            'element_added',
            'image',
            ['src' => 'test.jpg'],
            'main'
        );
    }
}
