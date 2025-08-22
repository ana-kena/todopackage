<?php

namespace Dancycodes\Todopackage\Traits;

trait Searchable
{
    public static function searchColumn($column, $value)
    {
        $cleanValue = trim($value);

        return static::where($column,"LIKE","%". $cleanValue ."%");
    }

    public static function searchColumns($columns, $value)
    {
        $cleanValue = trim($value);

        return static::where(function($query) use ($columns, $cleanValue) {
            foreach ($columns as $column) {
                $query->orWhere($column, 'LIKE', '%' . $cleanValue . '%');
            }
        });
    }
}
