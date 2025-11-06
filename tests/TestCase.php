<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Database\Seeders\RolesSeeder;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // Ejecutar el seeder de roles para asegurar que estén disponibles
        $this->seed(RolesSeeder::class);
    }
}
