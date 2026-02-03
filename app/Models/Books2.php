<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Books2 extends Model
{
    use HasFactory;

    // Specify the table name explicitly
    protected $table = 'books2';

    // Fields that are mass assignable
    protected $fillable = [
        'title',
        'author',
        'year'
    ];
}
