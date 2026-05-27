<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Course;
use App\Models\Lecture;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_image',
    ];

    public function getProfileImageUrlAttribute()
    {
        if ($this->profile_image) {
            return asset('profile_images/' . $this->profile_image);
        }

        return asset('https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=667eea&color=fff&size=256');
    }

    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class)->withTimestamps();
    }

    public function completedLectures()
    {
        return $this->belongsToMany(Lecture::class, 'lecture_user')->withPivot('completed_at')->withTimestamps();
    }

    public function isEnrolled(Course $course)
    {
        return $this->enrolledCourses()->where('course_id', $course->id)->exists();
    }

    public function hasCompletedLecture(Lecture $lecture)
    {
        return $this->completedLectures()->where('lecture_id', $lecture->id)->exists();
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }
}
