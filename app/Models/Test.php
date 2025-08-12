<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id',
        'testing_id',
        'type_of_testing',
        'status',
        'cpri_status',

        'remarks',
        'tested_by',
    ];
public function tester()
{
    return $this->belongsTo(Tester::class, 'tested_by');
}

    // Relationship with Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
