<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Jetstream\HasProfilePhoto;

class Student extends Model
{
    use HasFactory, HasProfilePhoto;

    protected $fillable = [
        'nis', 'name', 'email', 'phone', 'gender', 'birth_date', 'birth_place', 'address', 'city',
        'class_name', 'class_number', 'major', 'parent_name', 'parent_phone', 'parent_email',
        'academic_year', 'status', 'profile_photo_path',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'datetime:Y-m-d',
        ];
    }

    public function attendances()
    {
        return $this->hasMany(StudentAttendance::class);
    }

    public function getFullClassNameAttribute()
    {
        return $this->class_name . ' ' . $this->class_number;
    }

    public function getIsActiveAttribute()
    {
        return $this->status === 'active';
    }
}
