<?php

namespace App\Scopes;

use Statamic\Query\Scopes\Scope;

class PastEvents extends Scope
{
    public function apply($query, $values)
    {
        $query->where('date', '<', now());
    }
}
