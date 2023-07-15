<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Device_Master_tbl extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table='device_master_tbls';

    protected $primaryKey='Device_ID';
}
