<?php

namespace App\Models;

use App\Casts\AsUUID;
use App\Concerns\SearchWhereLike;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model as BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Console\ModelMakeCommand;

/**
 * @property mixed $id
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Model newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Model newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Model onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Model query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Model withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Model withoutTrashed()
 * @mixin \Eloquent
 */
class Model extends BaseModel
{
    use HasUuids;
    use SearchWhereLike;
    use SoftDeletes;

    protected function casts()
    {
        return [
            'id' => AsUUID::class,
        ];
    }
}
