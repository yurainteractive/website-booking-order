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
}