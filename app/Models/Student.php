<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;

    protected $primaryKey = 'StudentID';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $fillable = [
        'FirstName',
        'LastName',
        'Email',
        'Prog',
        'YearLevel',
    ];

    public function courseRegistrations()
    {
        return $this->hasMany(CourseRegistration::class, 'StudentID', 'StudentID');
    }
}
