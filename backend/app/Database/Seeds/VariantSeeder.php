<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class VariantSeeder extends Seeder
{
  public function run()
  {
    $menus = $this->db
      ->table('menus')
      ->select('id, slug')
      ->whereIn('slug', [
        'mochi',
        'donat',
      ])
      ->get()
      ->getResultArray();

    $menuIds = [];

    foreach ($menus as $menu) {
      $menuIds[$menu['slug']] = $menu['id'];
    }

    $data = [
      [
        'menu_id'     => $menuIds['mochi'],
        'name'        => 'Durian',
        'description' => null,
        'price'       => 15000,
        'status'      => 'AVAILABLE',
        'is_active'   => 1,
        'sort_order'  => 1,
      ],
      [
        'menu_id'     => $menuIds['mochi'],
        'name'        => 'Mangga',
        'description' => null,
        'price'       => 15000,
        'status'      => 'AVAILABLE',
        'is_active'   => 1,
        'sort_order'  => 2,
      ],
      [
        'menu_id'     => $menuIds['mochi'],
        'name'        => 'Coklat',
        'description' => null,
        'price'       => 15000,
        'status'      => 'SOLD_OUT',
        'is_active'   => 1,
        'sort_order'  => 3,
      ],

      [
        'menu_id'     => $menuIds['donat'],
        'name'        => 'Cream Cheese',
        'description' => null,
        'price'       => 10000,
        'status'      => 'AVAILABLE',
        'is_active'   => 1,
        'sort_order'  => 1,
      ],
      [
        'menu_id'     => $menuIds['donat'],
        'name'        => 'Coklat',
        'description' => null,
        'price'       => 10000,
        'status'      => 'AVAILABLE',
        'is_active'   => 1,
        'sort_order'  => 2,
      ],
      [
        'menu_id'     => $menuIds['donat'],
        'name'        => 'Chocoberry',
        'description' => null,
        'price'       => 10000,
        'status'      => 'SOLD_OUT',
        'is_active'   => 1,
        'sort_order'  => 3,
      ],
    ];

    $this->db->table('variants')->insertBatch($data);
  }
}
