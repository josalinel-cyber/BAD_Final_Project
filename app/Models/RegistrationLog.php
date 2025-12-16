<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RegistrationLog extends Model
{
    use HasFactory;

    protected $table = 'registration_logs';
    protected $primaryKey = 'LogID';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'RegistrationID',
        'Action',
        'ActionTimestamp',
        'PerformedBy',
        'Notes',
    ];

    protected $casts = [
        'ActionTimestamp' => 'datetime',
    ];

    public function registration()
    {
        return $this->belongsTo(CourseRegistration::class, 'RegistrationID', 'RegistrationID');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'PerformedBy', 'StaffID');
    }
}
