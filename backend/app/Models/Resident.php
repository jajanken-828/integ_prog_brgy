<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resident extends Model
{
    use HasFactory;

    protected $fillable = [
        'lastname',
        'firstname',
        'middlename',
        'address',
        'email',
        'marital_status',
        'age',
        'sex',
        'bday',
        'nationality',
        'ethnicity',
        'voter_status',
        'picture',
    ];
}
