<?php

namespace App\Services;

use App\Models\CategoryModel;
use App\Models\MenuModel;
use App\Models\VariantModel;

class CatalogService
{

  protected CategoryModel $categoryModel;
  protected MenuModel $menuModel;
  protected VariantModel $variantModel;

  public function __construct()
  {
    $this->categoryModel = new CategoryModel();
    $this->menuModel = new MenuModel();
    $this->variantModel = new VariantModel();
  }

  public function getPublicCategories(): array
  {


    return $this->categoryModel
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

  public function getPublicMenus(): array
  {
    $menus = $this->menuModel
      ->select([
        'menus.id',
        'menus.category_id',
        'categories.name AS category_name',
        'menus.name',
        'menus.slug',
        'menus.description',
        'menus.image',
        'menus.status',
      ])
      ->join(
        'categories',
        'categories.id = menus.category_id',
        'inner'
      )
      ->where('menus.is_active', 1)
      ->orderBy('menus.sort_order', 'ASC')
      ->findAll();

    foreach ($menus as &$menu) {
      $variants = $this->variantModel
        ->select([
          'id',
          'name',
          'description',
          'price',
          'status',
        ])
        ->where('menu_id', $menu['id'])
        ->where('is_active', 1)
        ->orderBy('sort_order', 'ASC')
        ->findAll();

      $menu['variants'] = $variants;
    }

    unset($menu);

    return $menus;
  }

  public function getPublicMenuById(int $id): ?array
  {

    $menu = $this->menuModel
      ->select([
        'menus.id',
        'menus.category_id',
        'categories.name AS category_name',
        'menus.name',
        'menus.slug',
        'menus.description',
        'menus.image',
        'menus.status',
      ])
      ->join(
        'categories',
        'categories.id = menus.category_id',
        'inner'
      )
      ->where('menus.id', $id)
      ->where('menus.is_active', 1)
      ->first();

    if ($menu === null) {
      return null;
    }

    $menu['variants'] = $this->variantModel
      ->select([
        'id',
        'name',
        'description',
        'price',
        'status',
      ])
      ->where('menu_id', $menu['id'])
      ->where('is_active', 1)
      ->orderBy('sort_order', 'ASC')
      ->findAll();

    return $menu;
  }
}
