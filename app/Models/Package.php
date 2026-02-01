<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = ['department_id', 'name', 'description', 'rate', 'commission_type', 'commission_value', 'created_user_id', 'created_user_ip', 'created_at', 'updated_user_id', 'updated_user_ip', 'updated_at', 'deleted_user_id', 'deleted_user_ip', 'deleted_at', 'is_deleted'];
}
