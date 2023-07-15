<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Data_Service_Master_tbl extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table='data_service_master_tbls';
    protected $primaryKey='Service_ID';
}
