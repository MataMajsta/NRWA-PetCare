<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class healthrecord extends Model
{
    use HasFactory;

    protected $table = 'healthrecord';

    protected $fillable = [
        'tip',
        'opis',
        'datum',
        'sljedecidatum',
        'petId'
    ];

    public function pet(){
        return $this->belongsTo(Pet::class);
    }

    public function scopeFindByPet($query, $id) {
        return $query->where('petId', $id)->get();
    }

    public function scopeFindUpcoming($query) {
        $pom = date('Y-m-d H:i:s', strtotime('+1 months +2 hours'));
        try { 
            $podaci = $query->where([['sljedecidatum', '<', $pom],['sljedecidatum', '>', date('Y-m-d H:i:s')],['pet.korisnikId', Auth::user()->id]])
            ->join('pet', 'healthrecord.petId', '=', 'pet.id')
            ->select('healthrecord.*')
            ->get();

            return $podaci;
        } catch(error) {
            return error;
        }
    }

    public function scopeFindUpcomingAdmin($query, $id) {
        if(Auth::user()->uloga != 'admin')return 'Nemate pristup!';
        $pom = date('Y-m-d H:i:s', strtotime('+1 months +2 hours'));
        try { 
            $podaci = $query->where([['sljedecidatum', '<', $pom],['sljedecidatum', '>', date('Y-m-d H:i:s')],['pet.korisnikId', $id]])
            ->join('pet', 'healthrecord.petId', '=', 'pet.id')
            ->select('healthrecord.*')
            ->get();

            return $podaci;
        } catch(error) {
            return error;
        }
    }

    public function scopeFindById($query, $id) {
        return $query->findOrFail($id);
    }
}