<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = ['first_name', 'last_name', 'email', 'phone', 'profile', 'password'];

    public function classes()
    {
        return $this->belongsToMany(
            SchoolClass::class,
            'teacher_class_subject',
            'teacher_id',
            'class_id'
        )->withPivot('subject_id');
    }
}
