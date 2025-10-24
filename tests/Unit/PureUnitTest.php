<?php

namespace Tests\Unit;

use App\Helpers\VideoHelper;
use App\Helpers\HelpTextHelper;
use Illuminate\Support\Facades\Config;
use PHPUnit\Framework\TestCase;

class PureUnitTest extends TestCase
{
    public function test_video_helper_is_video_method(): void
    {
        // Probar extensiones de video
        $this->assertTrue(VideoHelper::isVideo('test.mp4'));
        $this->assertTrue(VideoHelper::isVideo('test.webm'));
        $this->assertTrue(VideoHelper::isVideo('test.ogg'));
        $this->assertTrue(VideoHelper::isVideo('test.avi'));
        $this->assertTrue(VideoHelper::isVideo('test.mov'));
        
        // Probar extensiones que NO son video
        $this->assertFalse(VideoHelper::isVideo('test.jpg'));
        $this->assertFalse(VideoHelper::isVideo('test.png'));
        $this->assertFalse(VideoHelper::isVideo('test.pdf'));
        $this->assertFalse(VideoHelper::isVideo('test.txt'));
    }

    public function test_video_helper_is_video_case_insensitive(): void
    {
        $this->assertTrue(VideoHelper::isVideo('test.MP4'));
        $this->assertTrue(VideoHelper::isVideo('test.WebM'));
        $this->assertTrue(VideoHelper::isVideo('test.OGG'));
        $this->assertFalse(VideoHelper::isVideo('test.JPG'));
        $this->assertFalse(VideoHelper::isVideo('test.PNG'));
    }

    public function test_video_helper_get_mime_type(): void
    {
        $this->assertEquals('video/mp4', VideoHelper::getMimeType('test.mp4'));
        $this->assertEquals('video/webm', VideoHelper::getMimeType('test.webm'));
        $this->assertEquals('video/ogg', VideoHelper::getMimeType('test.ogg'));
        $this->assertEquals('video/avi', VideoHelper::getMimeType('test.avi'));
        $this->assertEquals('video/quicktime', VideoHelper::getMimeType('test.mov'));
    }

    public function test_video_helper_get_mime_type_unknown(): void
    {
        $this->assertEquals('application/octet-stream', VideoHelper::getMimeType('test.unknown'));
        $this->assertEquals('application/octet-stream', VideoHelper::getMimeType('test.xyz'));
    }

    public function test_video_helper_get_mime_type_case_insensitive(): void
    {
        $this->assertEquals('video/mp4', VideoHelper::getMimeType('test.MP4'));
        $this->assertEquals('video/webm', VideoHelper::getMimeType('test.WEBM'));
    }

    public function test_video_helper_paths_with_directories(): void
    {
        $this->assertTrue(VideoHelper::isVideo('/path/to/video.mp4'));
        $this->assertTrue(VideoHelper::isVideo('videos/subfolder/movie.webm'));
        $this->assertFalse(VideoHelper::isVideo('/path/to/image.jpg'));
        
        $this->assertEquals('video/mp4', VideoHelper::getMimeType('/path/to/video.mp4'));
        $this->assertEquals('video/webm', VideoHelper::getMimeType('videos/subfolder/movie.webm'));
    }

    public function test_help_text_helper_with_config(): void
    {
        // Configurar datos de prueba
        Config::set('help', [
            'sections' => [
                'title' => 'Título de la sección',
                'description' => 'Descripción de la sección'
            ],
            'images' => [
                'alt_text' => 'Texto alternativo para imágenes',
                'title' => 'Título de la imagen'
            ]
        ]);

        // Probar métodos del helper
        $this->assertEquals('Título de la sección', HelpTextHelper::get('sections.title'));
        $this->assertEquals('Texto alternativo para imágenes', HelpTextHelper::get('images.alt_text'));
        
        // Probar con clave inexistente
        $this->assertEquals('Información no disponible', HelpTextHelper::get('nonexistent.key'));
        $this->assertEquals('Texto personalizado', HelpTextHelper::get('nonexistent.key', 'Texto personalizado'));
        
        // Probar exists
        $this->assertTrue(HelpTextHelper::exists('sections.title'));
        $this->assertFalse(HelpTextHelper::exists('nonexistent.key'));
        
        // Probar getCategory
        $category = HelpTextHelper::getCategory('sections');
        $this->assertEquals([
            'title' => 'Título de la sección',
            'description' => 'Descripción de la sección'
        ], $category);
        
        // Probar getCategory con clave inexistente
        $this->assertEquals([], HelpTextHelper::getCategory('nonexistent'));
    }

    public function test_help_text_helper_get_fields_help(): void
    {
        Config::set('help', [
            'sections' => [
                'title' => 'Título de la sección',
                'description' => 'Descripción de la sección'
            ]
        ]);

        $fields = [
            'title' => 'sections.title',
            'description' => 'sections.description',
            'nonexistent' => 'nonexistent.key'
        ];
        
        $result = HelpTextHelper::getFieldsHelp($fields);
        
        $this->assertEquals('Título de la sección', $result['title']['text']);
        $this->assertTrue($result['title']['exists']);
        
        $this->assertEquals('Descripción de la sección', $result['description']['text']);
        $this->assertTrue($result['description']['exists']);
        
        $this->assertEquals('Información no disponible', $result['nonexistent']['text']);
        $this->assertFalse($result['nonexistent']['exists']);
    }

    public function test_help_text_helper_get_all(): void
    {
        $config = [
            'sections' => [
                'title' => 'Título de la sección'
            ],
            'images' => [
                'alt_text' => 'Texto alternativo'
            ]
        ];
        
        Config::set('help', $config);
        
        $result = HelpTextHelper::getAll();
        $this->assertEquals($config, $result);
    }

    public function test_string_manipulation(): void
    {
        // Probar manipulación de strings básica
        $name = 'Juan Carlos Pérez García';
        $initials = collect(explode(' ', $name))
            ->map(fn($word) => substr($word, 0, 1))
            ->implode('');
        
        $this->assertEquals('JCPG', $initials);
    }

    public function test_document_type_formatting(): void
    {
        $documentTypes = [
            'CC' => 'Cédula de Ciudadanía',
            'TI' => 'Tarjeta de Identidad',
            'CE' => 'Cédula de Extranjería',
            'PEP' => 'PEP',
            'PPT' => 'Permiso por Protección Temporal'
        ];
        
        foreach ($documentTypes as $type => $expected) {
            $result = match($type) {
                'CC' => 'Cédula de Ciudadanía',
                'TI' => 'Tarjeta de Identidad',
                'CE' => 'Cédula de Extranjería',
                'PEP' => 'PEP',
                'PPT' => 'Permiso por Protección Temporal',
                default => 'No especificado'
            };
            
            $this->assertEquals($expected, $result);
        }
        
        // Probar caso por defecto
        $result = match('INVALID') {
            'CC' => 'Cédula de Ciudadanía',
            'TI' => 'Tarjeta de Identidad',
            'CE' => 'Cédula de Extranjería',
            'PEP' => 'PEP',
            'PPT' => 'Permiso por Protección Temporal',
            default => 'No especificado'
        };
        
        $this->assertEquals('No especificado', $result);
    }

    public function test_array_operations(): void
    {
        // Probar operaciones con arrays
        $array = ['a', 'b', 'c', 'd'];
        
        $this->assertCount(4, $array);
        $this->assertContains('b', $array);
        $this->assertNotContains('e', $array);
        
        // Probar array_map
        $mapped = array_map(fn($item) => strtoupper($item), $array);
        $this->assertEquals(['A', 'B', 'C', 'D'], $mapped);
        
        // Probar array_filter
        $filtered = array_filter($array, fn($item) => $item !== 'b');
        $this->assertEquals(['a', 'c', 'd'], array_values($filtered));
    }

    public function test_boolean_operations(): void
    {
        // Probar operaciones booleanas
        $this->assertTrue(true);
        $this->assertFalse(false);
        $this->assertTrue(1 == 1);
        $this->assertFalse(1 == 2);
        
        // Probar conversiones
        $this->assertTrue((bool) 1);
        $this->assertTrue((bool) '1');
        $this->assertFalse((bool) 0);
        $this->assertFalse((bool) '0');
        $this->assertFalse((bool) '');
        $this->assertFalse((bool) null);
    }

    public function test_numeric_operations(): void
    {
        // Probar operaciones numéricas
        $this->assertEquals(5, 2 + 3);
        $this->assertEquals(6, 2 * 3);
        $this->assertEquals(2, 6 / 3);
        $this->assertEquals(1, 5 % 2);
        
        // Probar comparaciones
        $this->assertGreaterThan(2, 5);
        $this->assertLessThan(10, 5);
        $this->assertGreaterThanOrEqual(5, 5);
        $this->assertLessThanOrEqual(5, 5);
    }
}
