<?php

namespace Dancycodes\Todopackage\Traits;

use Dancycodes\Todopackage\Models\Analytics;

trait HasAnalytics
{
    protected static function bootHasAnalytics()
    {
        static::created(function ($model) {
            Analytics::incrementCreated();
            Analytics::incrementUncompleted();
        });

        static::updated(function ($model) 
        {
            $completionColumn = config('analytics.completion_column');
            $completionValue = config('analytics.completion_value');
            
            if ($model->wasChanged($completionColumn)) {
                $currentValue = $model->getAttribute($completionColumn);
                $previousValue = $model->getOriginal($completionColumn);
                
                // Checks if model was was just marked as completed
                if ($currentValue == $completionValue && $previousValue != $completionValue) {
                    Analytics::incrementCompleted();
                    Analytics::decrementUncompleted();
                }
                
                // Checks if model was just marked as uncompleted  
                if ($currentValue != $completionValue && $previousValue == $completionValue) {
                    Analytics::decrementCompleted();
                    Analytics::incrementUncompleted();
                }
            }
        });

        static::deleted(function ($model) 
        {
            $completionColumn = config('analytics.completion_column');
            $completionValue = config('analytics.completion_value');

            Analytics::decrementCreated();
            
            // We need to decrease the right counter based on the todo's status
            if ($model->getAttribute($completionColumn) == $completionValue) {
                Analytics::decrementCompleted();
            } else {
                Analytics::decrementUncompleted();
            }
        });
    }
}
