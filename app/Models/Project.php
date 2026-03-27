<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'description', 'tech_stack',
        'github_url', 'live_url', 'image',
        'is_featured', 'sort_order', 'status',
    ];

    protected $casts = [
        'is_featured' => 'integer',
        'sort_order'  => 'integer',
    ];
}