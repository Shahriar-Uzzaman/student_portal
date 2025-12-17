<?php

namespace App\Models\Academic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Department extends Model
{
    use HasFactory, HasApiTokens;
    
    protected $fillable = [
        'name',
        'short_name',
        'department_head_id',
        'email',
        'phone',
        'faculty_id',
    ];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }
}
