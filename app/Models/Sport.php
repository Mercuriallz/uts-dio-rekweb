<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Sport extends Model
{
    use HasFactory;

    protected $table = 'sport';

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'description',
        'on_date',
        'off_date',
        'location',
    ];
}
