<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
   protected $fillable = [
    'title', 'address','size','bedrooms','bathrooms',
    'price','image','description','type','status','agent_id'
];

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
    public function visits()
    {
        return $this->hasMany(Visit::class);
    }
   
}
