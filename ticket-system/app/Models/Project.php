<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
       use HasFactory;
     protected $fillable = [
        'proj_name',
        'description',
        'user_creator',
        'status'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_creator');
    }

    public function tickets(){
      return   $this->hasMany(Ticket::class  );
    }


}
