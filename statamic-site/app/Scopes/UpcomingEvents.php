<?php

namespace App\Scopes;

use Statamic\Query\Scopes\Scope;

class UpcomingEvents extends Scope
{
    public function apply($query, $values)
    {
        $query->where('date', '>=', now());
    }
}
