<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use app\Models\User;

class Role extends Model
{
    public function users()
    {
        return $this->haOne(User::class);
    }

    protected $fillable = [
        'role_name',
        'description'
    ];
}
