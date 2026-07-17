<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $fillable = [
        'employee_id',
        'payroll_period',
        'basic_salary',
        'allowance',
        'bonus',
        'overtime',
        'total_deduction',
        'total_salary',
        'notes'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function payrollDeductions()
    {
        return $this->hasMany(PayrollDeduction::class);
    }
}
