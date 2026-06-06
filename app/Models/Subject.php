<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name', 'desc'];

    public function teachers()
    {
        return $this->belongsTo(
            Teacher::class,
            'teacher_class_subject',
            'subject_id',
            'teacher_id'
        );
    }
}
