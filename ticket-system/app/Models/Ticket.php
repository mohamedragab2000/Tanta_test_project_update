<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;
    protected $fillable = [
            'title_ticket',
            'description__ticket',
            'ticket_from',
            'user_creator',
            'project_id',
            'status' ,
            'priority',
             'attachment',

    ] ;
         public function creator()
    {
        return $this->belongsTo(User::class, 'user_creator');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function replays()
    {
        return $this->hasMany(Replay::class);
    }

}
