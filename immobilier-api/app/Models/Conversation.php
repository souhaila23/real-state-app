<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Conversation extends Model
{
     use HasFactory;

    protected $fillable = ['agent_id', 'client_id'];

    // Relation vers les messages
    public function messages() {
        return $this->hasMany(Message::class);
    }

    // Relation agent
    public function agent() {
        return $this->belongsTo(User::class, 'agent_id');
    }

    // Relation client
    public function client() {
        return $this->belongsTo(User::class, 'client_id');
    }
}
