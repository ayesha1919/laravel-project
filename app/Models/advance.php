<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'product_code',
        'product_revision',
        'manufacturing_number',
        'testing_id',
        'testing_code',
        'testing_roll_number',
        'type_of_testing',
        'date_of_testing',
        'status',
        'remarks',
        'tester_name',
    ];
}
