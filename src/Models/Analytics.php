<?php

namespace Dancycodes\Todopackage\Models;

use Illuminate\Database\Eloquent\Model;

class Analytics extends Model
{
    protected $table = 'analytics';
    
    protected $fillable = [
        'total_created', 
        'total_completed', 
        'total_uncompleted'
    ];

    public static function incrementCreated()
    {
        self::query()->increment('total_created');
    }

    public static function decrementCreated()
    {
        self::query()->decrement('total_created');
    }

    public static function incrementCompleted()
    {
        self::query()->increment('total_completed');
    }

    public static function incrementUncompleted()
    {
        self::query()->increment('total_uncompleted');
    }

    public static function decrementCompleted()
    {
        self::query()->decrement('total_completed');
    }

    public static function decrementUncompleted()
    {
        self::query()->decrement('total_uncompleted');
    }

    public static function getCounts()
    {
        $analytics = self::first();
        
        if (!$analytics) {
            return [
                'total_created' => 0,
                'total_completed' => 0,
                'total_uncompleted' => 0,
            ];
        }

        return [
            'total_created' => $analytics->total_created,
            'total_completed' => $analytics->total_completed,
            'total_uncompleted' => $analytics->total_uncompleted,
        ];
    }
}
