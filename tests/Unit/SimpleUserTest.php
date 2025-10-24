<?php

namespace Tests\Unit;

use App\Models\User;
use Tests\TestCase;

class SimpleUserTest extends TestCase
{
    public function test_user_initials_method(): void
    {
        $user = new User();
        $user->name = 'Juan Carlos Pérez';
        
        $this->assertEquals('JCP', $user->initials());
    }

    public function test_user_initials_with_single_name(): void
    {
        $user = new User();
        $user->name = 'Juan';
        
        $this->assertEquals('J', $user->initials());
    }

    public function test_user_initials_with_empty_name(): void
    {
        $user = new User();
        $user->name = '';
        
        $this->assertEquals('', $user->initials());
    }

    public function test_user_initials_with_multiple_spaces(): void
    {
        $user = new User();
        $user->name = 'Juan   Carlos   Pérez   García';
        
        $this->assertEquals('JCPG', $user->initials());
    }

    public function test_formatted_document_type_cc(): void
    {
        $user = new User();
        $user->document_type = 'CC';
        
        $this->assertEquals('Cédula de Ciudadanía', $user->formatted_document_type);
    }

    public function test_formatted_document_type_ti(): void
    {
        $user = new User();
        $user->document_type = 'TI';
        
        $this->assertEquals('Tarjeta de Identidad', $user->formatted_document_type);
    }

    public function test_formatted_document_type_ce(): void
    {
        $user = new User();
        $user->document_type = 'CE';
        
        $this->assertEquals('Cédula de Extranjería', $user->formatted_document_type);
    }

    public function test_formatted_document_type_pep(): void
    {
        $user = new User();
        $user->document_type = 'PEP';
        
        $this->assertEquals('PEP', $user->formatted_document_type);
    }

    public function test_formatted_document_type_ppt(): void
    {
        $user = new User();
        $user->document_type = 'PPT';
        
        $this->assertEquals('Permiso por Protección Temporal', $user->formatted_document_type);
    }

    public function test_formatted_document_type_invalid(): void
    {
        $user = new User();
        $user->document_type = 'INVALID';
        
        $this->assertEquals('No especificado', $user->formatted_document_type);
    }

    public function test_formatted_document_type_null(): void
    {
        $user = new User();
        $user->document_type = null;
        
        $this->assertEquals('No especificado', $user->formatted_document_type);
    }

    public function test_full_document_with_data(): void
    {
        $user = new User();
        $user->document_type = 'CC';
        $user->document_number = '12345678';
        
        $this->assertEquals('Cédula de Ciudadanía: 12345678', $user->full_document);
    }

    public function test_full_document_missing_data(): void
    {
        $user = new User();
        $user->document_type = null;
        $user->document_number = null;
        
        $this->assertEquals('No especificado', $user->full_document);
    }

    public function test_primary_identifier_with_document(): void
    {
        $user = new User();
        $user->document_number = '12345678';
        $user->email = 'test@example.com';
        
        $this->assertEquals('12345678', $user->primary_identifier);
    }

    public function test_primary_identifier_without_document(): void
    {
        $user = new User();
        $user->document_number = null;
        $user->email = 'test@example.com';
        
        $this->assertEquals('test@example.com', $user->primary_identifier);
    }
}
