<?php

namespace App\Models;

use App\FormatStatus;
use Illuminate\Database\Eloquent\Model;

class Cover extends Model
{
    protected $fillable = [
        'format',
        'color',
        'book_id',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    protected $casts = [
        'format' => FormatStatus::class,
    ];
}
