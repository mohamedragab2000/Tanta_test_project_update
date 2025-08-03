<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Replay extends Model
{
    use HasFactory;
    protected $fillable = [
            'title_replay',
            'message_replay',
            'ticket_id' ,
            'project_id',
            'user_creator' ,
    ];

     public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

      public function user()
    {
        return $this->belongsTo(User::class, 'user_creator');
    }
    public function project()
{
    return $this->belongsTo(Project::class);
}
}
