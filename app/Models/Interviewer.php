<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Interviewer extends Model
{
    protected $fillable = ['name', 'designation', 'company', 'experience_years', 'bio', 'hourly_rate', 'location', 'is_available', 'email'];

    protected function casts(): array
    {
        return ['is_available' => 'boolean', 'experience_years' => 'integer', 'hourly_rate' => 'integer'];
    }

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class)->withTimestamps();
    }
}
