<?php

namespace Tests\Unit;

use App\Helpers\HelpTextHelper;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class SimpleHelpTextHelperTest extends TestCase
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
            ]
        ]);
    }

    public function test_get_returns_correct_help_text(): void
    {
        $result = HelpTextHelper::get('sections.title');
        
        $this->assertEquals('Título de la sección', $result);
    }

    public function test_get_returns_default_when_key_not_found(): void
    {
        $result = HelpTextHelper::get('nonexistent.key');
        
        $this->assertEquals('Información no disponible', $result);
    }

    public function test_get_returns_custom_default_when_key_not_found(): void
    {
        $result = HelpTextHelper::get('nonexistent.key', 'Texto personalizado');
        
        $this->assertEquals('Texto personalizado', $result);
    }

    public function test_get_category_returns_correct_array(): void
    {
        $result = HelpTextHelper::getCategory('sections');
        
        $expected = [
            'title' => 'Título de la sección',
            'description' => 'Descripción de la sección'
        ];
        
        $this->assertEquals($expected, $result);
    }

    public function test_get_category_returns_empty_array_when_not_found(): void
    {
        $result = HelpTextHelper::getCategory('nonexistent');
        
        $this->assertEquals([], $result);
    }

    public function test_exists_returns_true_when_key_exists(): void
    {
        $result = HelpTextHelper::exists('sections.title');
        
        $this->assertTrue($result);
    }

    public function test_exists_returns_false_when_key_not_found(): void
    {
        $result = HelpTextHelper::exists('nonexistent.key');
        
        $this->assertFalse($result);
    }

    public function test_get_fields_help_returns_correct_structure(): void
    {
        $fields = [
            'title' => 'sections.title',
            'description' => 'sections.description'
        ];
        
        $result = HelpTextHelper::getFieldsHelp($fields);
        
        $expected = [
            'title' => [
                'text' => 'Título de la sección',
                'exists' => true
            ],
            'description' => [
                'text' => 'Descripción de la sección',
                'exists' => true
            ]
        ];
        
        $this->assertEquals($expected, $result);
    }

    public function test_get_fields_help_handles_missing_keys(): void
    {
        $fields = [
            'title' => 'sections.title',
            'nonexistent' => 'nonexistent.key'
        ];
        
        $result = HelpTextHelper::getFieldsHelp($fields);
        
        $this->assertEquals('Título de la sección', $result['title']['text']);
        $this->assertTrue($result['title']['exists']);
        
        $this->assertEquals('Información no disponible', $result['nonexistent']['text']);
        $this->assertFalse($result['nonexistent']['exists']);
    }

    public function test_get_all_returns_complete_config(): void
    {
        $result = HelpTextHelper::getAll();
        
        $expected = [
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
            ]
        ];
        
        $this->assertEquals($expected, $result);
    }

    public function test_get_with_nested_keys(): void
    {
        $result = HelpTextHelper::get('images.alt_text');
        
        $this->assertEquals('Texto alternativo para imágenes', $result);
    }

    public function test_get_category_with_nested_structure(): void
    {
        $result = HelpTextHelper::getCategory('images');
        
        $expected = [
            'alt_text' => 'Texto alternativo para imágenes',
            'title' => 'Título de la imagen'
        ];
        
        $this->assertEquals($expected, $result);
    }
}
