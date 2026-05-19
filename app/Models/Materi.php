<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Materi extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'slug',
        'deskripsi',
        'konten',
        'video_url',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quizzes()
{
    return $this->hasMany(Quiz::class);
}

public function quizResults()
{
    return $this->hasMany(QuizResult::class);
}
}
