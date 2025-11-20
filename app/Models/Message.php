<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'capsule_id',
        'sender_name',
        'content'
    ];

    public function capsule()
    {
        return $this->belongsTo(Capsule::class);
    }
}
