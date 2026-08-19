<?php

namespace App\Controllers\Api\V1\Public;

use App\Controllers\BaseController;
use App\Services\CatalogService;
use CodeIgniter\HTTP\ResponseInterface;

class MenuController extends BaseController
{
  protected CatalogService $catalogService;

  public function __construct()
  {
    $this->catalogService = new CatalogService();
  }

  public function index(): ResponseInterface
  {
    $menus = $this->catalogService->getPublicMenus();

    return $this->response->setJSON([
      'success' => true,
      'data'    => $menus,
    ]);
  }

  public function show(int $id): ResponseInterface
  {

    $menu = $this->catalogService->getPublicMenuById($id);

    if ($menu == null) {
      return $this->response
        ->setStatusCode(404)
        ->setJSON([
          'success' => false,
          'error'   => [
            'code'    => 'MENU_NOT_FOUND',
            'message' => 'Menu tidak ditemukan.',
          ],
        ]);
    }

    return $this->response->setJSON([
      'success' => true,
      'data' => $menu,
    ]);
  }
}
