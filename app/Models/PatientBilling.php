<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientBilling extends Model
{
    use HasFactory;

    // ✅ Explicitly set table name
    protected $table = 'tbl_billing';

    protected $fillable = ['patient_id', 'cdate', 'package_id', 'type', 'amount', 'is_cancel', 'created_at'];
}
