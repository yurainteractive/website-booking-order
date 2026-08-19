<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'        => 'Basreng',
                'slug'        => 'basreng',
                'description' => 'Aneka basreng',
                'sort_order'  => 1,
                'is_active'   => 1,
            ],
            [
                'name'        => 'Mochi',
                'slug'        => 'mochi',
                'description' => 'Aneka mochi',
                'sort_order'  => 2,
                'is_active'   => 1,
            ],
            [
                'name'        => 'Donat',
                'slug'        => 'donat',
                'description' => 'Aneka donat',
                'sort_order'  => 3,
                'is_active'   => 1,
            ],
            [
                'name'        => 'Cake',
                'slug'        => 'cake',
                'description' => 'Aneka cake',
                'sort_order'  => 4,
                'is_active'   => 1,
            ],
        ];

        $this->db->table('categories')->insertBatch($data);
    }
}