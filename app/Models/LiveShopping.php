<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiveShopping extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'host_name',
        'schedule_time',
        'description',
        'thumbnail',
        'stream_url',
        'status',
    ];

    protected $casts = [
        'schedule_time' => 'datetime',
    ];

    /**
     * Helper to get YouTube Embed URL if applicable.
     */
    public function getEmbedUrlAttribute(): ?string
    {
        if (empty($this->stream_url)) {
            return null;
        }

        // Check if YouTube link
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $this->stream_url, $match)) {
            return "https://www.youtube.com/embed/" . $match[1] . "?autoplay=1&rel=0";
        }

        return $this->stream_url;
    }
}
