<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deduction extends Model
{
    protected $fillable = [
        'name',
        'amount',
        'description'
    ];

    public function payrollDeductions()
    {
        return $this->hasMany(PayrollDeduction::class);
    }
}
