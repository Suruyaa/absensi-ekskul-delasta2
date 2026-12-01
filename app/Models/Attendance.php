<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendances';

    protected $fillable = [
        'student_id',
        'schedule_id',
        'tanggal',
        'waktu_scan',
        'status'
    ];

    // Tambahkan relasi ke Model Student
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    // Tambahkan relasi ke Model Schedule (jika diperlukan)
    public function schedule()
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }
}