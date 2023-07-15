<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publish_Data_Master_tbl extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $primaryKey = 'Publish_ID';
    protected $table='publish_data_master_tbls';

    protected $fillable = [
        'Program_id',
        'Frameheight',
        'Framewidth',
    ];
}