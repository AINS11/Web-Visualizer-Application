<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class role_master_tbl extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $primaryKey = 'Role_ID';

    protected $fillable = [
        'App_Access_ID',
    ];
}
