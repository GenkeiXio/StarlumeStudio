<?php

namespace App\Models\Artworks;

use Illuminate\Database\Eloquent\Model;

class Artworks extends Model
{
    protected $primaryKey = 'art_id';

    protected $fillable = [
        'admin_id',
        'title',
        'description',
        'image_path',
        'category',
        'status',
        'medium',
        'views'
    ];

    public function tags()
    {
        return $this->hasMany(Artworks_Tags::class, 'art_id', 'art_id');
    }

    public function admin()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'admin_id');
    }
}
