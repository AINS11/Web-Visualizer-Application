<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class event_tbl extends Model
{
    use HasFactory;
    use SoftDeletes;
    
    protected $primaryKey='Event_ID';
}
