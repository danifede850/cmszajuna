<?php

namespace Tests\Unit;

use App\Models\NavbarLink;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavbarLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_navbar_link_has_correct_fillable_attributes(): void
    {
        $navbarLink = new NavbarLink();
        
        $expectedFillable = [
            'name', 
            'element_type',
            'category',
            'url', 
            'notification', 
            'target', 
            'active', 
            'order',
            'page_id'
        ];
        
        $this->assertEquals($expectedFillable, $navbarLink->getFillable());
    }

    public function test_navbar_link_has_correct_casts(): void
    {
        $navbarLink = new NavbarLink();
        $casts = $navbarLink->getCasts();
        
        $this->assertArrayHasKey('active', $casts);
        $this->assertArrayHasKey('notification', $casts);
        $this->assertEquals('boolean', $casts['active']);
        $this->assertEquals('boolean', $casts['notification']);
    }

    public function test_navbar_link_has_correct_default_attributes(): void
    {
        $navbarLink = new NavbarLink();
        $attributes = $navbarLink->getAttributes();
        
        $this->assertEquals(false, $attributes['notification']);
        $this->assertEquals(false, $attributes['active']);
        $this->assertEquals('element', $attributes['element_type']);
        $this->assertEquals('button', $attributes['category']);
    }

    public function test_navbar_link_can_be_created_with_minimal_data(): void
    {
        $navbarLink = NavbarLink::create([
            'name' => 'Enlace de Prueba',
            'url' => '/pagina-de-prueba'
        ]);
        
        $this->assertDatabaseHas('navbar_links', [
            'name' => 'Enlace de Prueba',
            'url' => '/pagina-de-prueba',
            'active' => false,
            'notification' => false,
            'element_type' => 'element',
            'category' => 'button'
        ]);
    }

    public function test_navbar_link_can_be_created_with_all_data(): void
    {
        $page = Page::create(['name' => 'Página de Prueba']);
        
        $navbarLink = NavbarLink::create([
            'name' => 'Enlace Completo',
            'element_type' => 'link',
            'category' => 'navigation',
            'url' => '/enlace-completo',
            'notification' => true,
            'target' => '_blank',
            'active' => true,
            'order' => 5,
            'page_id' => $page->id
        ]);
        
        $this->assertDatabaseHas('navbar_links', [
            'name' => 'Enlace Completo',
            'element_type' => 'link',
            'category' => 'navigation',
            'url' => '/enlace-completo',
            'notification' => true,
            'target' => '_blank',
            'active' => true,
            'order' => 5,
            'page_id' => $page->id
        ]);
    }

    public function test_navbar_link_boolean_attributes_work_correctly(): void
    {
        $navbarLink = NavbarLink::create([
            'name' => 'Enlace Activo',
            'url' => '/enlace-activo',
            'active' => true,
            'notification' => true
        ]);
        
        $this->assertTrue($navbarLink->active);
        $this->assertTrue($navbarLink->notification);
        $this->assertIsBool($navbarLink->active);
        $this->assertIsBool($navbarLink->notification);
    }

    public function test_navbar_link_boolean_attributes_accept_string_values(): void
    {
        $navbarLink = NavbarLink::create([
            'name' => 'Enlace con Strings',
            'url' => '/enlace-strings',
            'active' => '1',
            'notification' => '0'
        ]);
        
        $this->assertTrue($navbarLink->active);
        $this->assertFalse($navbarLink->notification);
    }

    public function test_navbar_link_boolean_attributes_accept_integer_values(): void
    {
        $navbarLink = NavbarLink::create([
            'name' => 'Enlace con Enteros',
            'url' => '/enlace-enteros',
            'active' => 1,
            'notification' => 0
        ]);
        
        $this->assertTrue($navbarLink->active);
        $this->assertFalse($navbarLink->notification);
    }

    public function test_navbar_link_page_relationship(): void
    {
        $page = Page::create(['name' => 'Página de Prueba']);
        
        $navbarLink = NavbarLink::create([
            'name' => 'Enlace con Página',
            'url' => '/enlace-con-pagina',
            'page_id' => $page->id
        ]);
        
        $this->assertInstanceOf(Page::class, $navbarLink->page);
        $this->assertEquals($page->id, $navbarLink->page->id);
        $this->assertEquals('Página de Prueba', $navbarLink->page->name);
    }

    public function test_navbar_link_page_relationship_returns_null_when_no_page(): void
    {
        $navbarLink = NavbarLink::create([
            'name' => 'Enlace Sin Página',
            'url' => '/enlace-sin-pagina'
        ]);
        
        $this->assertNull($navbarLink->page);
    }

    public function test_navbar_link_can_have_different_element_types(): void
    {
        $elementTypes = ['link', 'button', 'dropdown', 'separator', 'icon'];
        
        foreach ($elementTypes as $elementType) {
            $navbarLink = NavbarLink::create([
                'name' => "Enlace {$elementType}",
                'url' => "/enlace-{$elementType}",
                'element_type' => $elementType
            ]);
            
            $this->assertEquals($elementType, $navbarLink->element_type);
        }
    }

    public function test_navbar_link_can_have_different_categories(): void
    {
        $categories = ['navigation', 'user', 'admin', 'footer', 'sidebar'];
        
        foreach ($categories as $category) {
            $navbarLink = NavbarLink::create([
                'name' => "Enlace {$category}",
                'url' => "/enlace-{$category}",
                'category' => $category
            ]);
            
            $this->assertEquals($category, $navbarLink->category);
        }
    }

    public function test_navbar_link_can_have_different_targets(): void
    {
        $targets = ['_self', '_blank', '_parent', '_top'];
        
        foreach ($targets as $target) {
            $navbarLink = NavbarLink::create([
                'name' => "Enlace {$target}",
                'url' => "/enlace-{$target}",
                'target' => $target
            ]);
            
            $this->assertEquals($target, $navbarLink->target);
        }
    }

    public function test_navbar_link_can_have_numeric_order(): void
    {
        $navbarLink = NavbarLink::create([
            'name' => 'Enlace Ordenado',
            'url' => '/enlace-ordenado',
            'order' => 42
        ]);
        
        $this->assertEquals(42, $navbarLink->order);
        $this->assertIsInt($navbarLink->order);
    }

    public function test_navbar_link_can_have_string_order(): void
    {
        $navbarLink = NavbarLink::create([
            'name' => 'Enlace Ordenado',
            'url' => '/enlace-ordenado',
            'order' => '10'
        ]);
        
        $this->assertEquals('10', $navbarLink->order);
    }

    public function test_navbar_link_can_be_updated(): void
    {
        $navbarLink = NavbarLink::create([
            'name' => 'Enlace Original',
            'url' => '/enlace-original',
            'active' => false
        ]);
        
        $navbarLink->update([
            'name' => 'Enlace Actualizado',
            'url' => '/enlace-actualizado',
            'active' => true
        ]);
        
        $this->assertEquals('Enlace Actualizado', $navbarLink->name);
        $this->assertEquals('/enlace-actualizado', $navbarLink->url);
        $this->assertTrue($navbarLink->active);
    }

    public function test_navbar_link_can_be_deleted(): void
    {
        $navbarLink = NavbarLink::create([
            'name' => 'Enlace a Eliminar',
            'url' => '/enlace-eliminar'
        ]);
        
        $navbarLink->delete();
        
        $this->assertDatabaseMissing('navbar_links', [
            'id' => $navbarLink->id
        ]);
    }

    public function test_navbar_link_handles_long_names(): void
    {
        $longName = str_repeat('A', 255); // Nombre muy largo
        
        $navbarLink = NavbarLink::create([
            'name' => $longName,
            'url' => '/enlace-largo'
        ]);
        
        $this->assertEquals($longName, $navbarLink->name);
    }

    public function test_navbar_link_handles_special_characters_in_name(): void
    {
        $specialName = 'Enlace con Acentos: áéíóú ñü';
        
        $navbarLink = NavbarLink::create([
            'name' => $specialName,
            'url' => '/enlace-especial'
        ]);
        
        $this->assertEquals($specialName, $navbarLink->name);
    }

    public function test_navbar_link_handles_special_characters_in_url(): void
    {
        $specialUrl = '/enlace-con-acentos-y-caracteres-especiales';
        
        $navbarLink = NavbarLink::create([
            'name' => 'Enlace Especial',
            'url' => $specialUrl
        ]);
        
        $this->assertEquals($specialUrl, $navbarLink->url);
    }
}
