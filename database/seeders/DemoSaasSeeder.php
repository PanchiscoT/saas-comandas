<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSaasSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Tenant demo
        $tenantId = DB::table('tenants')->insertGetId([
            'name'                  => 'Demo Restaurant',
            'slug'                  => 'demo-restaurant',
            'email'                 => 'demo@example.com',
            'plan'                  => 'basic',
            'trial_ends_at'         => now()->addDays(14),
            'subscription_ends_at'  => null,
            'is_active'             => true,
            'created_at'            => now(),
            'updated_at'            => now(),
        ]);

     // 2) Usuario admin de ese tenant
$adminId = DB::table('users')->insertGetId([
    'tenant_id'        => $tenantId,
    'name'             => 'Admin Demo',
    'email'            => 'admin@demo.test',
    'email_verified_at'=> now(),
    'role'             => 'admin',
    'password'         => Hash::make('password'),
    'remember_token'   => Str::random(10),
    'created_at'       => now(),
    'updated_at'       => now(),
]);

// 👉 Usuario COMANDERO
$comanderoId = DB::table('users')->insertGetId([
    'tenant_id'        => $tenantId,
    'name'             => 'Comandero Demo',
    'email'            => 'comandero@demo.test',
    'email_verified_at'=> now(),
    'role'             => 'comandero',
    'password'         => Hash::make('password'),
    'remember_token'   => Str::random(10),
    'created_at'       => now(),
    'updated_at'       => now(),
]);

// 👉 Usuario COCINERO
$cocineroId = DB::table('users')->insertGetId([
    'tenant_id'        => $tenantId,
    'name'             => 'Cocinero Demo',
    'email'            => 'cocinero@demo.test',
    'email_verified_at'=> now(),
    'role'             => 'cocinero',
    'password'         => Hash::make('password'),
    'remember_token'   => Str::random(10),
    'created_at'       => now(),
    'updated_at'       => now(),
]);


        // 3) Categorías
        $foodCategoryId = DB::table('categories')->insertGetId([
            'tenant_id'   => $tenantId,
            'name'        => 'Comida',
            'sort_order'  => 1,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        $drinksCategoryId = DB::table('categories')->insertGetId([
            'tenant_id'   => $tenantId,
            'name'        => 'Bebidas',
            'sort_order'  => 2,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        // 4) Productos base
        $tacoId = DB::table('products')->insertGetId([
            'tenant_id'     => $tenantId,
            'category_id'   => $foodCategoryId,
            'name'          => 'Taco clásico',
            'sku'           => 'TACO-CLASICO',
            'description'   => 'Taco genérico configurable con salsas y extras.',
            'price'         => 3000,
            'track_stock'   => false,
            'stock'         => null,
            'is_active'     => true,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        $burgerId = DB::table('products')->insertGetId([
            'tenant_id'     => $tenantId,
            'category_id'   => $foodCategoryId,
            'name'          => 'Hamburguesa simple',
            'sku'           => 'BURGER-SIMPLE',
            'description'   => 'Hamburguesa configurable con extras.',
            'price'         => 4500,
            'track_stock'   => false,
            'stock'         => null,
            'is_active'     => true,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        $colaId = DB::table('products')->insertGetId([
            'tenant_id'     => $tenantId,
            'category_id'   => $drinksCategoryId,
            'name'          => 'Bebida lata',
            'sku'           => 'BEB-LATA',
            'description'   => 'Bebida en lata 350ml.',
            'price'         => 1200,
            'track_stock'   => true,
            'stock'         => 50,
            'is_active'     => true,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        // 5) Grupos de modificadores (genéricos)
        $salsasGroupId = DB::table('modifier_groups')->insertGetId([
            'tenant_id'      => $tenantId,
            'name'           => 'Salsas',
            'selection_type' => 'multiple',
            'min_options'    => 0,
            'max_options'    => 3,
            'is_required'    => false,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        $extrasGroupId = DB::table('modifier_groups')->insertGetId([
            'tenant_id'      => $tenantId,
            'name'           => 'Extras',
            'selection_type' => 'multiple',
            'min_options'    => 0,
            'max_options'    => null,
            'is_required'    => false,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        // 6) Modificadores (opciones) para esos grupos
        $salsaVerdeId = DB::table('modifiers')->insertGetId([
            'modifier_group_id' => $salsasGroupId,
            'name'              => 'Salsa verde',
            'price'             => 0,
            'is_active'         => true,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        $salsaRojaId = DB::table('modifiers')->insertGetId([
            'modifier_group_id' => $salsasGroupId,
            'name'              => 'Salsa roja',
            'price'             => 0,
            'is_active'         => true,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        $extraQuesoId = DB::table('modifiers')->insertGetId([
            'modifier_group_id' => $extrasGroupId,
            'name'              => 'Extra queso',
            'price'             => 500,
            'is_active'         => true,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        $extraCarneId = DB::table('modifiers')->insertGetId([
            'modifier_group_id' => $extrasGroupId,
            'name'              => 'Extra carne',
            'price'             => 1000,
            'is_active'         => true,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        // 7) Asociar grupos de modificadores a productos
        // Taco clásico: salsas + extras
        DB::table('modifier_group_product')->insert([
            [
                'product_id'        => $tacoId,
                'modifier_group_id' => $salsasGroupId,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'product_id'        => $tacoId,
                'modifier_group_id' => $extrasGroupId,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ]);

        // Hamburguesa: solo extras por ahora
        DB::table('modifier_group_product')->insert([
            [
                'product_id'        => $burgerId,
                'modifier_group_id' => $extrasGroupId,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ]);

        // Bebida: sin modificadores, no hace falta insert aquí

        // Listo: tenant demo, admin, categorías, productos y modificadores creados.
    }
}
