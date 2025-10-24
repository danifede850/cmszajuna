<?php

namespace Tests\Unit;

use App\Traits\HasHelpText;
use App\Helpers\HelpTextHelper;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class HasHelpTextTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // Configurar datos de prueba para help
        Config::set('help', [
            'sections' => [
                'title' => 'Título de la sección',
                'description' => 'Descripción de la sección'
            ],
            'images' => [
                'alt_text' => 'Texto alternativo para imágenes',
                'title' => 'Título de la imagen'
            ],
            'videos' => [
                'url' => 'URL del video',
                'autoplay' => 'Reproducción automática'
            ],
            'menus' => [
                'items' => 'Elementos del menú'
            ],
            'separators' => [
                'style' => 'Estilo del separador'
            ],
            'sliders' => [
                'autoplay' => 'Reproducción automática del slider'
            ]
        ]);
    }

    public function test_get_help_text_returns_correct_text(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->getHelpText('sections.title');
        
        $this->assertEquals('Título de la sección', $result);
    }

    public function test_get_help_text_returns_default_when_key_not_found(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->getHelpText('nonexistent.key');
        
        $this->assertEquals('Información no disponible', $result);
    }

    public function test_get_help_text_returns_custom_default(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->getHelpText('nonexistent.key', 'Texto personalizado');
        
        $this->assertEquals('Texto personalizado', $result);
    }

    public function test_get_fields_help_returns_correct_structure(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $fields = [
            'title' => 'sections.title',
            'description' => 'sections.description'
        ];
        
        $result = $component->getFieldsHelp($fields);
        
        $this->assertArrayHasKey('title', $result);
        $this->assertArrayHasKey('description', $result);
        $this->assertEquals('Título de la sección', $result['title']['text']);
        $this->assertTrue($result['title']['exists']);
    }

    public function test_get_category_help_returns_correct_array(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->getCategoryHelp('sections');
        
        $expected = [
            'title' => 'Título de la sección',
            'description' => 'Descripción de la sección'
        ];
        
        $this->assertEquals($expected, $result);
    }

    public function test_has_help_text_returns_true_when_key_exists(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->hasHelpText('sections.title');
        
        $this->assertTrue($result);
    }

    public function test_has_help_text_returns_false_when_key_not_found(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->hasHelpText('nonexistent.key');
        
        $this->assertFalse($result);
    }

    public function test_get_form_help_returns_empty_array_by_default(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->getFormHelp();
        
        $this->assertEquals([], $result);
    }

    public function test_get_component_help_returns_correct_help_for_image(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->getComponentHelp('image');
        
        $expected = [
            'alt_text' => 'Texto alternativo para imágenes',
            'title' => 'Título de la imagen'
        ];
        
        $this->assertEquals($expected, $result);
    }

    public function test_get_component_help_returns_correct_help_for_video(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->getComponentHelp('video');
        
        $expected = [
            'url' => 'URL del video',
            'autoplay' => 'Reproducción automática'
        ];
        
        $this->assertEquals($expected, $result);
    }

    public function test_get_component_help_returns_correct_help_for_menu(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->getComponentHelp('menu');
        
        $expected = [
            'items' => 'Elementos del menú'
        ];
        
        $this->assertEquals($expected, $result);
    }

    public function test_get_component_help_returns_correct_help_for_separator(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->getComponentHelp('separator');
        
        $expected = [
            'style' => 'Estilo del separador'
        ];
        
        $this->assertEquals($expected, $result);
    }

    public function test_get_component_help_returns_correct_help_for_slider(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->getComponentHelp('slider');
        
        $expected = [
            'autoplay' => 'Reproducción automática del slider'
        ];
        
        $this->assertEquals($expected, $result);
    }

    public function test_get_component_help_returns_empty_array_for_unknown_component(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->getComponentHelp('unknown');
        
        $this->assertEquals([], $result);
    }

    public function test_get_help_with_fallback_returns_specific_when_available(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->getHelpWithFallback('sections.title', 'general.title');
        
        $this->assertEquals('Título de la sección', $result);
    }

    public function test_get_help_with_fallback_returns_general_when_specific_not_available(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->getHelpWithFallback('nonexistent.specific', 'sections.title');
        
        $this->assertEquals('Título de la sección', $result);
    }

    public function test_get_help_with_fallback_returns_default_when_both_unavailable(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->getHelpWithFallback('nonexistent.specific', 'nonexistent.general');
        
        $this->assertEquals('Ayuda disponible próximamente', $result);
    }

    public function test_get_help_with_fallback_returns_custom_default_when_both_unavailable(): void
    {
        $component = new class {
            use HasHelpText;
        };
        
        $result = $component->getHelpWithFallback('nonexistent.specific', 'nonexistent.general', 'Texto personalizado');
        
        $this->assertEquals('Texto personalizado', $result);
    }
}
