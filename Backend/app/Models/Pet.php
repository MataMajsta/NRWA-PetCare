<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Pet extends Model
{
    use HasFactory;

    protected $table = 'pet';

    protected $fillable = [
        'ime',
        'vrsta',
        'pasmina',
        'datumrodjenja',
        'spol',
        'korisnikId'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function healthrecord(){
        return $this->hasMany(healthrecord::class);
    }

    public function scopeFindByUser($query) {
        return $query->where('korisnikId', Auth::user()->id)->get();
    }

    public function scopeFindByUserAdmin($query, $id) {
        return $query->where('korisnikId', $id)->get();
    }

    public function scopeFindById($query, $id) {
        $pet = $query->findOrFail($id);
        if($pet->korisnikId == Auth::user()->id)return $pet;
        else return 'Ljubimac ne pripada korisniku!';
    }

    public function scopeFindByIdAdmin($query, $id) {
        $pet = $query->findOrFail($id);
        if(Auth::user()->uloga == admin)return $pet;
        else return 'Nemate pristup!';
    }
}