<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable {
public function roles() { return $this->belongsToMany(Role::class); }
public function company() { return $this->belongsTo(Company::class); }
public function hasRole($role) { return $this->roles()->where('name',$role)->exists(); }
}
