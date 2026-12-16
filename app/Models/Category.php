<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //
    protected $fillable = ['name'];

    protected $hidden = ['id'];

    public function users()
    {
      return $this->belongsToMany(User::class)->withPivot('created_at', 'updated_at', 'description', 'status', 'priority');
    }
}
