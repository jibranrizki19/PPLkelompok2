<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = ['jenis', 'book_id', 'pemohon_id', 'pemilik_id', 'status'];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemohon_id');
    }
}
