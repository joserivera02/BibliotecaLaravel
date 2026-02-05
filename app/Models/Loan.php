<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = ['book_id', 'user_id', 'loan_date', 'return_date', 'status'];

    /**
     * Relación con el Libro.
     * Un author pertenece a una nationality.
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Relación con author.
     * Un author pertenece a una nationality.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
