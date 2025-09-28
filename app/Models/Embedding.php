<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Embedding extends Model
{
    use HasFactory;

    protected $fillable = ['entity_type', 'entity_id', 'vector'];

    public function entity()
    {
        return $this->morphTo(null, 'entity_type', 'entity_id');
    }
}

