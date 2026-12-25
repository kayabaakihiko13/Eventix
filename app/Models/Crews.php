<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Crews extends Authenticatable
{
    use HasFactory;

    protected $table = 'crews';

    protected $primaryKey = 'crew_id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'username',
        'password',
        'number_phone',
        'identity_file_path',
    ];

    protected $hidden = [
        'password',
    ];

    public $timestamps = true;

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
