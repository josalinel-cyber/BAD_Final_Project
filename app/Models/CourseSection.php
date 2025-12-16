<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseSection extends Model
{
    use HasFactory;

    protected $primaryKey = 'SectionID';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $fillable = [
        'CourseID',
        'Term',
        'Capacity',
        'EnrolledCount',
        'ScheduleID',
        'InstructorID',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'CourseID', 'CourseID');
    }

    public function courseRegistrations()
    {
        return $this->hasMany(CourseRegistration::class, 'SectionID', 'SectionID');
    }

    public function instructor()
    {
        return $this->belongsTo(Staff::class, 'InstructorID', 'StaffID');
    }
}
