<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;



class company_master_tbl extends Model
{
    use HasFactory;
    use SoftDeletes;
   
    protected $primaryKey='Company_ID'; 
}
