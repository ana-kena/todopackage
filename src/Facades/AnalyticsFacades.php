<?php

namespace Dancycodes\Todopackage\Facades;

use Dancycodes\Todopackage\Models\Analytics;
use Illuminate\Support\Facades\Facade;

class AnalyticsFacades extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'analytics';
    }

    public static function getTotalCreated(): int
    {
        $counts = Analytics::getCounts();
        return $counts['total_created'];
    }

    public static function getTotalCompleted(): int
    {
        $counts = Analytics::getCounts();
        return $counts['total_completed'];
    }

    public static function getTotalUncompleted(): int
    {
        $counts = Analytics::getCounts();
        return $counts['total_uncompleted'];
    }

    public static function getAll(): array
    {
        return Analytics::getCounts();
    }
}
