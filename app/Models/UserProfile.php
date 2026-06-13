<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $fillable = [
        'name',
        'is_admin',
        'email',
        'job_title',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
