<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Word extends Model
{
    use HasFactory;

    protected $fillable = ['language_id', 'word', 'meaning', 'example_sentence'];

    public function language()
    {
        return $this->belongsTo(Language::class);
    }
}