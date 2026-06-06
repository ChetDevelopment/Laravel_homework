<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $fillable = ['name', 'description'];

    public function students()
    {
        return $this->belongsToMany(
            Student::class,
            'student_classes',
            'class_id',
            'student_id'
        );
    }

    public function teachers()
    {
        return $this->belongsToMany(
            Teacher::class,
            'teacher_class_subjects',
            'class_id',
            'teacher_id'
        )->withPivot('subject_id');
    }

    public function terms()
    {
        return $this->belongsToMany(
            Term::class,
            'add_class_to_terms',
            'class_id',
            'term_id'
        );
    }
}
