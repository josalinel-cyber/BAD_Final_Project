<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Staff extends Model
{
    use HasFactory;

    protected $primaryKey = 'StaffID';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $fillable = [
        'FullName',
        'Credentials',
    ];

    public function registrationLogs()
    {
        return $this->hasMany(RegistrationLog::class, 'PerformedBy', 'StaffID');
    }

    public function courseSections()
    {
        return $this->hasMany(CourseSection::class, 'InstructorID', 'StaffID');
    }
}
