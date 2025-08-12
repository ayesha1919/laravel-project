<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'product_code',
        'product_revision',
        'manufacturing_number',
        'product_type',     // 👈 NEW: Module-level
        'testing_type',     // 👈 NEW: Sub-module-level
        'remarks',          // 👈 NEW: Optional notes
    ];
}
