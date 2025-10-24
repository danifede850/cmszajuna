<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_correct_fillable_attributes(): void
    {
        $user = new User();
        
        $expectedFillable = [
            'name',
            'email',
            'password',
            'document_type',
            'document_number',
            'phone',
        ];
        
        $this->assertEquals($expectedFillable, $user->getFillable());
    }

    public function test_user_has_correct_hidden_attributes(): void
    {
        $user = new User();
        
        $expectedHidden = [
            'password',
            'remember_token',
        ];
        
        $this->assertEquals($expectedHidden, $user->getHidden());
    }

    public function test_user_has_correct_casts(): void
    {
        $user = new User();
        $casts = $user->getCasts();
        
        $this->assertArrayHasKey('email_verified_at', $casts);
        $this->assertArrayHasKey('password', $casts);
        $this->assertEquals('datetime', $casts['email_verified_at']);
        $this->assertEquals('hashed', $casts['password']);
    }

    public function test_initials_method_returns_correct_initials(): void
    {
        $user = new User();
        $user->name = 'Juan Carlos Pérez';
        
        $this->assertEquals('JCP', $user->initials());
    }

    public function test_initials_with_single_name(): void
    {
        $user = new User();
        $user->name = 'Juan';
        
        $this->assertEquals('J', $user->initials());
    }

    public function test_initials_with_empty_name(): void
    {
        $user = new User();
        $user->name = '';
        
        $this->assertEquals('', $user->initials());
    }

    public function test_initials_with_multiple_spaces(): void
    {
        $user = new User();
        $user->name = 'Juan   Carlos   Pérez   García';
        
        $this->assertEquals('JCPG', $user->initials());
    }

    public function test_formatted_document_type_returns_correct_values(): void
    {
        $user = new User();
        
        // Test CC
        $user->document_type = 'CC';
        $this->assertEquals('Cédula de Ciudadanía', $user->formatted_document_type);
        
        // Test TI
        $user->document_type = 'TI';
        $this->assertEquals('Tarjeta de Identidad', $user->formatted_document_type);
        
        // Test CE
        $user->document_type = 'CE';
        $this->assertEquals('Cédula de Extranjería', $user->formatted_document_type);
        
        // Test PEP
        $user->document_type = 'PEP';
        $this->assertEquals('PEP', $user->formatted_document_type);
        
        // Test PPT
        $user->document_type = 'PPT';
        $this->assertEquals('Permiso por Protección Temporal', $user->formatted_document_type);
    }

    public function test_formatted_document_type_returns_default_for_invalid_type(): void
    {
        $user = new User();
        $user->document_type = 'INVALID';
        
        $this->assertEquals('No especificado', $user->formatted_document_type);
    }

    public function test_formatted_document_type_returns_default_for_null(): void
    {
        $user = new User();
        $user->document_type = null;
        
        $this->assertEquals('No especificado', $user->formatted_document_type);
    }

    public function test_full_document_returns_correct_format(): void
    {
        $user = new User();
        $user->document_type = 'CC';
        $user->document_number = '12345678';
        
        $this->assertEquals('Cédula de Ciudadanía: 12345678', $user->full_document);
    }

    public function test_full_document_returns_no_especificado_when_missing_data(): void
    {
        $user = new User();
        $user->document_type = null;
        $user->document_number = null;
        
        $this->assertEquals('No especificado', $user->full_document);
    }

    public function test_full_document_returns_no_especificado_when_missing_type(): void
    {
        $user = new User();
        $user->document_type = null;
        $user->document_number = '12345678';
        
        $this->assertEquals('No especificado', $user->full_document);
    }

    public function test_full_document_returns_no_especificado_when_missing_number(): void
    {
        $user = new User();
        $user->document_type = 'CC';
        $user->document_number = null;
        
        $this->assertEquals('No especificado', $user->full_document);
    }

    public function test_primary_identifier_returns_document_number_when_available(): void
    {
        $user = new User();
        $user->document_number = '12345678';
        $user->email = 'test@example.com';
        
        $this->assertEquals('12345678', $user->primary_identifier);
    }

    public function test_primary_identifier_returns_email_when_document_number_missing(): void
    {
        $user = new User();
        $user->document_number = null;
        $user->email = 'test@example.com';
        
        $this->assertEquals('test@example.com', $user->primary_identifier);
    }

    public function test_find_by_document_returns_correct_user(): void
    {
        $user = User::factory()->create([
            'document_number' => '12345678'
        ]);
        
        $foundUser = User::findByDocument('12345678');
        
        $this->assertNotNull($foundUser);
        $this->assertEquals($user->id, $foundUser->id);
        $this->assertEquals('12345678', $foundUser->document_number);
    }

    public function test_find_by_document_returns_null_when_not_found(): void
    {
        $foundUser = User::findByDocument('99999999');
        
        $this->assertNull($foundUser);
    }
}
