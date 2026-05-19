<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'name',
        'description',
        'dept_head',
        'dept_code',
        'dept_image',
        'status',
        'created_at',
        'updated_at',
    ];
}
