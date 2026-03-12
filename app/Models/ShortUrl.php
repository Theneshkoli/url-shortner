<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShortUrl extends Model
{
    use HasFactory;

    protected $table = 'short_urls';

    protected $fillable = [
        'code',
        'original_url',
        'created_by',
        'company_id',
        'is_public',
        'visits',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
