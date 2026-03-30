<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $fileable=[
        'name','sku','price','image','status'
    ];
}
