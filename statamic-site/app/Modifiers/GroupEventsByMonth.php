<?php

namespace App\Modifiers;

use Statamic\Modifiers\Modifier;

class GroupEventsByMonth extends Modifier
{
    public function index($value, $params, $context)
    {
        $timezone = config('app.timezone');

        $grouped = collect($value)->groupBy(function ($entry) use ($timezone) {
            return $entry->date()->copy()->setTimezone($timezone)->format('Y-m');
        });

        $groups = $grouped->map(function ($items, $key) use ($timezone) {
            $date = $items->first()->date()->copy()->setTimezone($timezone);

            return [
                'key' => $key,
                'group' => $date->locale(config('app.locale'))->isoFormat('MMMM YYYY'),
                'items' => $items,
            ];
        })->values();

        return collect($grouped)->merge(['groups' => $groups]);
    }
}
