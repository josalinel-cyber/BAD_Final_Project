<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;

    protected $primaryKey = 'CourseID';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $fillable = [
        'CourseCode',
        'CourseTitle',
        'Units',
        'PrerequisiteID',
    ];

    public function sections()
    {
        return $this->hasMany(CourseSection::class, 'CourseID', 'CourseID');
    }

    public function prerequisite()
    {
        return $this->belongsTo(Course::class, 'PrerequisiteID', 'CourseID');
    }
}
