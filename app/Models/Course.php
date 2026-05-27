<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Lecture;
use App\Models\User;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category',
        'duration',
        'price',
        'is_paid',
    ];

    protected $casts = [
        'price' => 'float',
    ];

    public function lectures()
    {
        return $this->hasMany(Lecture::class)->orderBy('order');
    }

    public function students()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function isPaid()
    {
        return ($this->is_paid ?? false) || ($this->price ?? 0) > 0;
    }

    public function formattedPrice()
    {
        return $this->isPaid() ? '$'.number_format($this->price, 2) : 'Free';
    }
}
