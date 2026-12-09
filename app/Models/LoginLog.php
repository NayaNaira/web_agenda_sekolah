<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoginLog extends Model
{
    protected $guarded = [];

<<<<<<< HEAD
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
=======
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
>>>>>>> 8ebd86a205592bd9349150b291e52a9a02230151
