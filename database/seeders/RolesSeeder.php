<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Resetar roles e permissões cacheadas
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Criar role 'admin'
        // O guard 'api' é importante se você planeja ter guards separados
        $roleAdmin = Role::create(['name' => 'admin', 'guard_name' => 'web']); 

        // Criar role 'user'
        $roleUser = Role::create(['name' => 'user', 'guard_name' => 'web']);

        // Nota: Para APIs Sanctum puras, o 'guard_name' => 'web' ainda é
        // o padrão e funciona corretamente, pois Sanctum usa o 
        // guard 'web' para autenticação de sessão (SPA) e
        // o 'sanctum' para tokens (móvel). 'web' é o mais seguro.
    }
}