<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Comments extends Model
{
    protected $fillable = [
        'commentable_id',
        'commentable_type',
        'name'
    ];

    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

}
