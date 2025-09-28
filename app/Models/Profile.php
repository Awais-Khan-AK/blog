<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'bio', 'hourly_rate', 'company_name', 'website', 'location'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

