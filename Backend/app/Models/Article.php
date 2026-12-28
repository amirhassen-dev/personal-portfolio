<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'title_am',
        'slug',
        'summary',
        'summary_am',
        'content',
        'thumbnail_url',
        'read_time',
        'published_label',
        'tags',
        'is_published',
        'sort_order',
    ];

    protected $casts = [
        'tags' => 'array',
        'is_published' => 'boolean',
        'read_time' => 'integer',
        'sort_order' => 'integer',
    ];
}
