<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['title', 'author_id', 'description'];

    /**
     * Relación con Nationality.
     * Un author pertenece a una nationality.
     */
    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    /**
     * Relación con Loans.
     * Un author pertenece a una nationality.
     */
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function scopeDisponibles($query)
    {
        return $query->whereDoesntHave('loans', function ($q) {
            $q->where('status', 'prestado');
        });
    }

    public function estaPrestado(): bool
    {
        return $this->loans()
            ->where('status', 'prestado')
            ->exists();
    }
}
