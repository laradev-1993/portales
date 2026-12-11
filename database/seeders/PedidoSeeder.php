<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PedidoSeeder extends Seeder
{
    /**
    * Carga los pedidos de cliente Lara (id 2).
    */
    public function run(): void
    {
        DB::table('pedidos')->insert([
            [
                'id' => 1,
                'user_fk' => 2,
                'fecha_entrega' => '2026-11-14',
                'estado' => 'entregado',
                'total' => 70000,
                'created_at' => '2026-11-10 10:30:00',
                'updated_at' => '2026-11-10 10:30:00',
            ],
            [
                'id' => 2,
                'user_fk' => 2,
                'fecha_entrega' => '2026-12-20',
                'estado' => 'pendiente',
                'total' => 33000,
                'created_at' => '2026-12-05 16:00:00',
                'updated_at' => '2026-12-05 16:00:00',
            ],
        ]);
    }
}
