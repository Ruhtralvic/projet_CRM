<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Deal extends Model
{
    use SoftDeletes;
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'client_id',
        'user_id',
        'title',
        'amount',
        'stage',
        'status',
        'closed_at',
        'notes',
    ];

    protected $casts = [
        'closed_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

