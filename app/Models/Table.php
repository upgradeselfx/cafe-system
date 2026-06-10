<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    // Tambahkan 'status' di sini
    protected $fillable = [
        'name',
        'capacity',
        'status',
    ];
}
