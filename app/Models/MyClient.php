<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class MyClient extends Model
{
    protected $table = 'my_client';
    protected $guarded = [];

    protected static function booted()
    {
        static::created(function ($client) {
            Cache::put($client->slug, $client->toJson(), 0);
        });

        static::updated(function ($client) {
            Cache::forget($client->slug);
            Cache::put($client->slug, $client->toJson(), 0);
        });

        static::deleted(function ($client) {
            $client->deleted_at = now();
            $client->saveQuietly();
            Cache::forget($client->slug);
        });
    }
}
