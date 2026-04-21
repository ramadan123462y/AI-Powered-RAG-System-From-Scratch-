<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RagEmbedding extends Model
{
   protected $fillable = [
        'source_id',
        'source_type',
        'content',
        'embedding'
    ];

    protected $casts = [
        'embedding' => 'array'
    ];
}
