<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;


class Lecture extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'description',
        'video_url',
        'uploaded_video_path',
        'pdf_notes_path',
        'order',
        'is_free',
    ];

    protected $casts = [
        'is_free' => 'boolean',
    ];

    public function getPdfNotesUrlAttribute()
    {
        return $this->pdf_notes_path ? asset($this->pdf_notes_path) : null;
    }

    public function getUploadedVideoUrlAttribute()
    {
        return $this->uploaded_video_path ? asset($this->uploaded_video_path) : null;
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function completedByUsers()
    {
        return $this->belongsToMany(User::class, 'lecture_user')->withPivot('completed_at')->withTimestamps();
    }

    public function isFree()
    {
        return $this->is_free;
    }
}
