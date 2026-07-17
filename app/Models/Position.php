<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $fillable = [
        'name',
        'basic_salary',
        'allowance',
        'description'
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
