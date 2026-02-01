<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'father_name', 'email', 'mobile_number', 'address', 'city', 'state', 'zip_code', 'country', 'created_user_id', 'created_user_ip', 'created_at', 'updated_user_id', 'updated_user_ip', 'updated_at', 'banned_user_id', 'banned_user_ip', 'banned_at', 'deleted_user_id', 'deleted_user_ip', 'deleted_at', 'is_deleted'];
}
