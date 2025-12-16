<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseRegistration extends Model
{
    use HasFactory;

    protected $primaryKey = 'RegistrationID';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $fillable = [
        'StudentID',
        'SectionID',
        'Status',
        'DateRegistered',
        'ApprovedBy',
        'Remarks',
    ];

    protected $casts = [
        'DateRegistered' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'StudentID', 'StudentID');
    }

    public function section()
    {
        return $this->belongsTo(CourseSection::class, 'SectionID', 'SectionID');
    }

    public function approver()
    {
        return $this->belongsTo(Staff::class, 'ApprovedBy', 'StaffID');
    }
}
