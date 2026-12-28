<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'role', 'organization', 'location', 'started_on', 'ended_on', 'description', 'sort_order', 'is_visible',
])]
class Experience extends Model
{
    protected function casts(): array
    {
        return [
            'started_on' => 'date',
            'ended_on' => 'date',
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
