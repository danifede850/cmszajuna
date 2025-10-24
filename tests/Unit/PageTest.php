<?php

namespace Tests\Unit;

use App\Models\Page;
use App\Models\NavbarLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_has_correct_fillable_attributes(): void
    {
        $page = new Page();
        
        $expectedFillable = ['name', 'slug', 'is_homepage', 'view', 'order'];
        
        $this->assertEquals($expectedFillable, $page->getFillable());
    }

    public function test_page_has_correct_casts(): void
    {
        $page = new Page();
        $casts = $page->getCasts();
        
        $this->assertArrayHasKey('view', $casts);
        $this->assertArrayHasKey('is_homepage', $casts);
        $this->assertEquals('array', $casts['view']);
        $this->assertEquals('boolean', $casts['is_homepage']);
    }

    public function test_slug_is_generated_from_name_on_save(): void
    {
        $page = new Page();
        $page->name = 'Página de Prueba';
        $page->save();
        
        $this->assertEquals('pagina-de-prueba', $page->slug);
    }

    public function test_slug_is_generated_when_name_changes(): void
    {
        $page = Page::create([
            'name' => 'Página Original',
            'slug' => 'pagina-original'
        ]);
        
        $page->name = 'Página Modificada';
        $page->save();
        
        $this->assertEquals('pagina-modificada', $page->slug);
    }

    public function test_slug_is_not_generated_when_slug_already_exists(): void
    {
        $page = Page::create([
            'name' => 'Página Original',
            'slug' => 'slug-personalizado'
        ]);
        
        $page->name = 'Página Modificada';
        $page->save();
        
        $this->assertEquals('slug-personalizado', $page->slug);
    }

    public function test_slug_is_generated_when_slug_is_empty(): void
    {
        $page = new Page();
        $page->name = 'Página Sin Slug';
        $page->slug = '';
        $page->save();
        
        $this->assertEquals('pagina-sin-slug', $page->slug);
    }

    public function test_slug_handles_special_characters(): void
    {
        $page = new Page();
        $page->name = 'Página con Acentos y Caracteres Especiales!';
        $page->save();
        
        $this->assertEquals('pagina-con-acentos-y-caracteres-especiales', $page->slug);
    }

    public function test_slug_handles_numbers(): void
    {
        $page = new Page();
        $page->name = 'Página 123 con Números';
        $page->save();
        
        $this->assertEquals('pagina-123-con-numeros', $page->slug);
    }

    public function test_only_one_homepage_can_exist(): void
    {
        // Crear primera página como homepage
        $page1 = Page::create([
            'name' => 'Página 1',
            'is_homepage' => true
        ]);
        
        // Crear segunda página como homepage
        $page2 = Page::create([
            'name' => 'Página 2',
            'is_homepage' => true
        ]);
        
        // Verificar que solo la segunda página es homepage
        $this->assertFalse($page1->fresh()->is_homepage);
        $this->assertTrue($page2->fresh()->is_homepage);
    }

    public function test_setting_homepage_to_false_does_not_affect_other_pages(): void
    {
        // Crear página como homepage
        $page1 = Page::create([
            'name' => 'Página 1',
            'is_homepage' => true
        ]);
        
        // Crear segunda página
        $page2 = Page::create([
            'name' => 'Página 2',
            'is_homepage' => false
        ]);
        
        // Cambiar primera página a no homepage
        $page1->is_homepage = false;
        $page1->save();
        
        // Verificar que ninguna página es homepage
        $this->assertFalse($page1->fresh()->is_homepage);
        $this->assertFalse($page2->fresh()->is_homepage);
    }

    public function test_view_is_casted_to_array(): void
    {
        $viewData = [
            'sections' => [
                ['type' => 'hero', 'content' => 'Bienvenido']
            ]
        ];
        
        $page = Page::create([
            'name' => 'Página de Prueba',
            'view' => $viewData
        ]);
        
        $this->assertIsArray($page->view);
        $this->assertEquals($viewData, $page->view);
    }

    public function test_is_homepage_is_casted_to_boolean(): void
    {
        $page = Page::create([
            'name' => 'Página de Prueba',
            'is_homepage' => 1
        ]);
        
        $this->assertTrue($page->is_homepage);
        $this->assertIsBool($page->is_homepage);
    }

    public function test_navbar_link_relationship(): void
    {
        $page = Page::create([
            'name' => 'Página de Prueba'
        ]);
        
        $navbarLink = NavbarLink::create([
            'name' => 'Enlace de Prueba',
            'page_id' => $page->id,
            'url' => '/pagina-de-prueba'
        ]);
        
        $this->assertInstanceOf(NavbarLink::class, $page->navbarLink);
        $this->assertEquals($navbarLink->id, $page->navbarLink->id);
    }

    public function test_navbar_link_relationship_returns_null_when_no_link(): void
    {
        $page = Page::create([
            'name' => 'Página Sin Enlace'
        ]);
        
        $this->assertNull($page->navbarLink);
    }

    public function test_slug_generation_handles_unicode_characters(): void
    {
        $page = new Page();
        $page->name = 'Página con Ñ y É';
        $page->save();
        
        $this->assertEquals('pagina-con-n-y-e', $page->slug);
    }

    public function test_slug_generation_handles_multiple_spaces(): void
    {
        $page = new Page();
        $page->name = 'Página   con   múltiples   espacios';
        $page->save();
        
        $this->assertEquals('pagina-con-multiples-espacios', $page->slug);
    }

    public function test_slug_generation_handles_leading_and_trailing_spaces(): void
    {
        $page = new Page();
        $page->name = '   Página con espacios   ';
        $page->save();
        
        $this->assertEquals('pagina-con-espacios', $page->slug);
    }

    public function test_slug_generation_handles_empty_name(): void
    {
        $page = new Page();
        $page->name = '';
        $page->save();
        
        $this->assertEquals('', $page->slug);
    }

    public function test_slug_generation_handles_null_name(): void
    {
        $page = new Page();
        $page->name = null;
        $page->save();
        
        $this->assertEquals('', $page->slug);
    }

    public function test_homepage_switching_works_correctly(): void
    {
        // Crear múltiples páginas
        $page1 = Page::create(['name' => 'Página 1', 'is_homepage' => false]);
        $page2 = Page::create(['name' => 'Página 2', 'is_homepage' => false]);
        $page3 = Page::create(['name' => 'Página 3', 'is_homepage' => false]);
        
        // Hacer página 2 homepage
        $page2->is_homepage = true;
        $page2->save();
        
        $this->assertFalse($page1->fresh()->is_homepage);
        $this->assertTrue($page2->fresh()->is_homepage);
        $this->assertFalse($page3->fresh()->is_homepage);
        
        // Cambiar a página 3 como homepage
        $page3->is_homepage = true;
        $page3->save();
        
        $this->assertFalse($page1->fresh()->is_homepage);
        $this->assertFalse($page2->fresh()->is_homepage);
        $this->assertTrue($page3->fresh()->is_homepage);
    }
}
