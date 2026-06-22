<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Controllers\Controller;

class PetController extends Controller
{
    //FINDBYUSER
    public function findByUser() {
        $podaci = Pet::findByUser();
        return response()->json($podaci, 200);
    }

    //FINDBYUSER admin
    public function findByUserAdmin($id) {
        if(Auth::user()->uloga != 'admin')return 'Nemate pristup!';
        $podaci = Pet::findByUserAdmin($id);
        return response()->json($podaci, 200);
    }

    //FINDBYID
    public function findById($id){
        try
        {
            $podaci = Pet::findById($id);
            return response()->json($podaci);
        }
        catch (\Exception $e){
            return response()->json($e->getMessage());

        }
    }

    //CREATE
    public function create(Request $request){

        try{
           $validator = Validator::make($request->all(),[
                'ime' => 'required|string',
                'vrsta' => 'required|string',
                'pasmina' => 'required|string',
                'datumrodjenja' => 'required',
                'spol' => 'required'
            ]);
            if($validator->fails()) {
                return response()->json($validator->errors(),422);
            }
            if($request->datumrodjenja > date('Y-m-d H:i:s')) {
                return response()->json('Netočan unos datuma!', 422);
            }

            $podaci = Pet::create([
                'ime' => $request->ime,
                'vrsta' => $request->vrsta,
                'korisnikId' => Auth::user()->id,
                'datumrodjenja' => $request->datumrodjenja,
                'spol' => $request->spol,
                'pasmina' => $request->pasmina
            ]);

            return response()->json($podaci->id, 201);
        }
        catch (\Exception $e){
            return response()->json($e->getMessage());

        }
    }

    //UPDATE
    public function update(Request $request, $id){
        try
        {
            if($request->datumrodjenja > date('Y-m-d H:i:s')) {
                return response()->json('Netočan unos datuma!', 422);
            }
            $validated = $request->validate([
                'ime' => 'required|string',
                'korisnikId' => 'required|exists:users,id',
                'vrsta' => 'required|string',
                'pasmina' => 'required|string',
                'datumrodjenja' => 'required',
                'spol' => 'required'
            ]);

            $podaci = Pet::findById($id);
            if(is_string($podaci)) {
                throw new \Exception($podaci);
            } else {
                $podaci->update($validated);

                return 'Updated!';
            }
        }
        catch (\Exception $e){
            return response()->json($e->getMessage());
        }
    }

    //DELETE
    public function delete($id){
        try
        {
            $podaci = Pet::findById($id);
            if(is_string($podaci)) {
                throw new \Exception($podaci);
            } else {
                $podaci->delete();
                return response()->json(204);
            }
        }
        catch (\Exception $e){
            return response()->json($e->getMessage());
        }
    }
}