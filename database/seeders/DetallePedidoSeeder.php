<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;



class DetallePedidoSeeder extends Seeder
{
    /**
    * Carga los productos de cada pedido. 
    */
    public function run(): void
    {
         DB::table('detalles_pedido')->insert([
            [
                'pedido_fk' => 1,
                'producto_fk' => 1,
                'cantidad' => 1,
                'precio_pagado' => 26000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pedido_fk' => 1,
                'producto_fk' => 3,
                'cantidad' => 2,
                'precio_pagado' => 22000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pedido_fk' => 2,
                'producto_fk' => 2,
                'cantidad' => 1,
                'precio_pagado' => 33000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
                        [
                'pedido_fk' => 3,
                'producto_fk' => 1,
                'cantidad' => 2,
                'precio_pagado' => 26000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pedido_fk' => 4,
                'producto_fk' => 2,
                'cantidad' => 1,
                'precio_pagado' => 33000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pedido_fk' => 4,
                'producto_fk' => 3,
                'cantidad' => 1,
                'precio_pagado' => 22000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pedido_fk' => 5,
                'producto_fk' => 1,
                'cantidad' => 1,
                'precio_pagado' => 26000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pedido_fk' => 5,
                'producto_fk' => 2,
                'cantidad' => 1,
                'precio_pagado' => 33000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pedido_fk' => 6,
                'producto_fk' => 1,
                'cantidad' => 2,
                'precio_pagado' => 26000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
