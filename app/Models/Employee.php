<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'position_id',
        'employee_number',
        'full_name',
        'gender',
        'phone',
        'email',
        'address',
        'employment_status',
        'join_date'
    ];

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }
}