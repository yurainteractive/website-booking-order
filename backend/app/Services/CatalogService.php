<?php

namespace App\Services;

use App\Models\CategoryModel;

class CatalogService
{

  protected CategoryModel $CategoryModel;

  public function __construct()
  {
    $this->CategoryModel = new CategoryModel();
  }

  public function getPublicCategories(): array
  {


    return $this->CategoryModel
      ->select([
        'id',
        'name',
        'slug',
        'description',
      ])
      ->where('is_active', 1)
      ->orderBy('sort_order', 'ASC')
      ->findAll();
  }
}
