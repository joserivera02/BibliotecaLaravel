<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $fillable = ['name', 'nationality_id'];

    /**
     * Relación con Nationality.
     * Un author pertenece a una nationality.
     */
    public function nationality()
    {
        return $this->belongsTo(Nationality::class);
    }
}
