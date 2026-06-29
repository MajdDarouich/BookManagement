<?php

namespace App\Models;

use App\CategorySelection;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_category');
    }

}
