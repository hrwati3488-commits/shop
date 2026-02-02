<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ripot extends Model
{
    protected $table = 'ripots';

    protected $fillable = [
        'user_id',
        'pesan',
        'balasan',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
