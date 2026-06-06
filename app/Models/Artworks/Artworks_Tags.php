<?php

namespace App\Models\Artworks;

use Illuminate\Database\Eloquent\Model;

class Artworks_Tags extends Model
{
    protected $table = 'artwork_tags';

    protected $fillable = [
        'art_id',
        'tag_name'
    ];

    public function artwork()
    {
        return $this->belongsTo(Artworks::class, 'art_id', 'art_id');
    }
}
