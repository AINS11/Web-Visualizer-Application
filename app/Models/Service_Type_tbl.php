<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service_Type_tbl extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $primaryKey = 'Service_Type_ID';
}
