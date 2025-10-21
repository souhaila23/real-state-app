<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = ['property_id', 'client_id', 'scheduled_at', 'status'];

    protected $casts = [ 'scheduled_at' => 'datetime:Y-m-d\TH:i:sP',];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}
