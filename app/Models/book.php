<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class book extends Model
{
    use HasFactory;
    protected $fillable=[
        'book_name',
        'book_desc',
        'book_price',
        'cover_image',
        'book_pdf',
    ];
}
