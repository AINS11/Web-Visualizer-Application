<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Custom_Service_Data_tbl extends Model
{
    use HasFactory;
    use SoftDeletes;
    
    protected $primaryKey='Custom_Data_Service_ID';
}
