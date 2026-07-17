<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollDeduction extends Model
{
    protected $fillable = [
        'payroll_id',
        'deduction_id',
        'amount'
    ];

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }

    public function deduction()
    {
        return $this->belongsTo(Deduction::class);
    }
}