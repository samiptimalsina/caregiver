<?php

namespace Modules\Frontend\app\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = [
        'title',
        'description',
        'media_type',
        'media_path',
        'youtube_url',
        'orientation',
        'category',
        'sort_order',
        'status',
    ];

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        $videoId = self::youtubeVideoId($this->youtube_url);

        return $videoId ? "https://www.youtube-nocookie.com/embed/{$videoId}?autoplay=1&rel=0" : null;
    }

    public static function youtubeVideoId(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');
        $path = trim($parts['path'] ?? '', '/');
        $videoId = null;

        if ($host === 'youtu.be' || $host === 'www.youtu.be') {
            $videoId = explode('/', $path)[0] ?? null;
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
            parse_str($parts['query'] ?? '', $query);
            $videoId = $query['v'] ?? null;

            if (!$videoId && preg_match('~^(?:embed|shorts|live)/([^/]+)~', $path, $matches)) {
                $videoId = $matches[1];
            }
        }

        return is_string($videoId) && preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId) ? $videoId : null;
    }
}
