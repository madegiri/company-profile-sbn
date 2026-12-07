<?php

namespace App\Models;

use App\Support\Text;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class News extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'slug', 'user_id', 'news_thumbnail', 'news_gallery', 'news_title', 'news_desc',
    ];

    protected function casts(): array
    {
        return ['news_gallery' => 'array'];
    }

    public function setNewsTitleAttribute($value)
    {
        $this->attributes['news_title'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function excerpt(int $limit = 120): string
    {
        return Text::excerpt($this->news_desc, $limit);
    }

    public function publishedDate(): string
    {
        return $this->created_at->locale('id')->translatedFormat('d F Y');
    }
}
