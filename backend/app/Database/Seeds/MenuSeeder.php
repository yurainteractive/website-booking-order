<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuSeeder extends Seeder
{
  public function run()
  {
    $categories = $this->db
      ->table('categories')
      ->select('id, slug')
      ->whereIn('slug', [
        'basreng',
        'mochi',
        'donat',
      ])
      ->get()
      ->getResultArray();

    $categoryIds = [];

    foreach ($categories as $category) {
      $categoryIds[$category['slug']] = $category['id'];
    }

    $data = [
      [
        'category_id' => $categoryIds['basreng'],
        'name'        => 'Basreng Pedas',
        'slug'        => 'basreng-pedas',
        'description' => 'Basreng dengan rasa pedas',
        'image'       => 'basreng-pedas.webp',
        'status'      => 'AVAILABLE',
        'is_active'   => 1,
        'sort_order'  => 1,
      ],
      [
        'category_id' => $categoryIds['mochi'],
        'name'        => 'Mochi',
        'slug'        => 'mochi',
        'description' => 'Mochi dengan berbagai pilihan rasa',
        'image'       => 'mochi.webp',
        'status'      => 'AVAILABLE',
        'is_active'   => 1,
        'sort_order'  => 1,
      ],
      [
        'category_id' => $categoryIds['donat'],
        'name'        => 'Donat',
        'slug'        => 'donat',
        'description' => 'Donat dengan berbagai pilihan rasa',
        'image'       => 'donat.webp',
        'status'      => 'AVAILABLE',
        'is_active'   => 1,
        'sort_order'  => 1,
      ],
    ];

    $this->db->table('menus')->insertBatch($data);
  }
}
