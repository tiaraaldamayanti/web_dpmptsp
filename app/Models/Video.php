<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $table = 'video';

    protected $fillable = ['judul', 'deskripsi', 'link_youtube'];
}

function getYoutubeId($url) {
    // pola regex support youtu.be, embed, dan watch?v=
    preg_match(
        '/(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|embed)\/|.*[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/',
        $url,
        $matches
    );
    return $matches[1] ?? null;
}
