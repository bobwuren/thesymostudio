<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{ protected $fillable = ['nom'];
    public function members()
{

    return $this->hasMany(TeamMember::class);
}

}
