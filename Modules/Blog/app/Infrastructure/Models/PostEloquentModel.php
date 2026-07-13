<?php

namespace Modules\Blog\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;

class PostEloquentModel extends Model
{
    protected $table = 'posts';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'title',
        'slug',
        'content',
        'status',
    ];
}
