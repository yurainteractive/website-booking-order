<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
  public function run()
  {
    $name     = env('ADMIN_SEED_NAME');
    $email    = env('ADMIN_SEED_EMAIL');
    $password = env('ADMIN_SEED_PASSWORD');

    if (
      empty($name) ||
      empty($email) ||
      empty($password)
    ) {
      throw new RuntimeException(
        'ADMIN_SEED_NAME, ADMIN_SEED_EMAIL, dan ADMIN_SEED_PASSWORD wajib diisi pada file .env.'
      );
    }

    $existingAdmin = $this->db
      ->table('admins')
      ->where('email', $email)
      ->get()
      ->getRowArray();

    if ($existingAdmin) {
      return;
    }

    $data = [
      'name'          => $name,
      'email'         => $email,
      'password_hash' => password_hash($password, PASSWORD_DEFAULT),
      'role'          => 'ADMIN',
      'is_active'     => 1,
    ];

    $this->db->table('admins')->insert($data);
  }
}
