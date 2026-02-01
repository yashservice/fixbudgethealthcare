<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientReceipt extends Model
{
    use HasFactory;

    // ✅ Explicitly set table name
    protected $table = 'tbl_receipt';

    protected $fillable = ['patient_id', 'mode','type', 'amount', 'updated_at', 'created_at'];
}
