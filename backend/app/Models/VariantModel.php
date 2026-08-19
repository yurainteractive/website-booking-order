<?php

namespace App\Models;

use CodeIgniter\Model;

class VariantModel extends Model
{
    protected $table            = 'variants';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true; 

    protected $allowedFields = [
        'menu_id',
        'name',
        'description',
        'price',
        'status',
        'is_active',
        'sort_order',
    ];
}
