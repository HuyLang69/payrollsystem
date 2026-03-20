<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    // Tell Laravel the table name (if not using plural convention)
    protected $table = 'payrolls';

    protected $fillable = [
        'employee_name',
        'salary',
        'bonus',
        'deductions',
    ];
}