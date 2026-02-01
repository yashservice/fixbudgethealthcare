<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'father_name', 'mobile_number', 'aadhar_card_number', 'address', 'experience', 'created_user_id', 'created_user_ip', 'created_at', 'updated_user_id', 'updated_user_ip', 'updated_at', 'deleted_user_id', 'deleted_user_ip', 'deleted_at', 'is_deleted'];
}
