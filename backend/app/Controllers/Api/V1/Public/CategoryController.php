<?php

namespace App\Controllers\Api\V1\Public;

use App\Controllers\BaseController;
use App\Services\CatalogService;
use CodeIgniter\HTTP\ResponseInterface;

class CategoryController extends BaseController
{
    protected CatalogService $catalog_service;

    public function __construct()
    {
        $this->catalog_service = new CatalogService();
    }

    public function index()
    {
       $categories =  $this->catalog_service->getPublicCategories();

       return $this->response->setJSON([
        'success'=>true,
        'data'=>$categories,
       ]);
    }
}
