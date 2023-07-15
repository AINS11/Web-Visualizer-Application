<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class app_access_tbl extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $primaryKey='Access_ID'; 
    
    protected $casts = [
        
        'SuperAdmin_Dashboard' => 'boolean',
        'Dashboard' => 'boolean',
        'User_Manage' => 'boolean',
        'Device_Manage' => 'boolean',
        'Program_Manage' => 'boolean',
        'DataService_Manage' => 'boolean',
        'DataPublish_Manage'=>'boolean',
        'Role_manage' => 'boolean',
        'Access_Manage' => 'boolean',
    ];
}
