<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table            = 'menus';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'category_id',
        'name',
        'slug',
        'description',
        'image',
        'status',
        'is_active',
        'sort_order',
    ];
}
