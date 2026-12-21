<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Technology extends Model
{
    protected $fillable = ['name', 'slug'];

    public function interviewers(): BelongsToMany
    {
        return $this->belongsToMany(Interviewer::class)->withTimestamps();
    }
}
