<?php

namespace App\Http\Controllers;

use App\Models\Healthrecord;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HealthrecordController extends Controller
{
    //FINDUPCOMING
    public function findUpcoming(Request $request) {
        return Healthrecord::findUpcoming();
    }

    //FINDUPCOMING admin
    public function findUpcomingAdmin(Request $request, $id) {
        return Healthrecord::findUpcomingAdmin($id);
    }

    //FINDBYID
    public function findById($id){
        try
        {
            $podaci = Healthrecord::findById($id);
            $pet = Pet::findById($podaci->petId);
            if(is_string($pet)) {
                throw new \Exception($pet);
            } else return response()->json($podaci);
        }
        catch (\Exception $e){
            return response()->json($e->getMessage());

        }

    }

    //FINDBYPET
    public function findByPet($id){
        try
        {
            $pet = Pet::findById($id);
            if(is_string($pet)) {
                throw new \Exception($pet);
            } else {
                $podaci = Healthrecord::findByPet($id);
                return response()->json($podaci);
            }
        }
        catch (\Exception $e){
            return response()->json($e->getMessage());
        }
    }

    //CREATE
    public function create(Request $request, $id){
        $pet = Pet::findById($id);
            if(is_string($pet)) {
                throw new \Exception($pet);
            } else {
                if($request->datum > date('Y-m-d H:i:s') || $request->datum >= $request->sljedecidatum) {
                    return response()->json('Netočan unos datuma!', 422);
                }
                try{
                $validator = Validator::make( $request->all(),[
                        'tip' => 'required|string',
                        'opis' => 'required|string',
                        'datum' => 'required',
                        'sljedecidatum' => 'required',
                    ]);
                    if($validator->fails()) {

                        return response()->json($validator->errors(),422);
                    }

                    $podaci = Healthrecord::create([
                        'tip' => $request->tip,
                        'opis' => $request->opis,
                        'petId' => $id,
                        'datum' => $request->datum,
                        'sljedecidatum' => $request->sljedecidatum,
                    ]);

                    return response()->json($podaci->ime, 201);
                }
                catch (\Exception $e){
                    return response()->json($e->getMessage());

                }
            }
    }

    //UPDATE
    public function update(Request $request, $id){
        try
        {
            $validated = $request->validate([
                'tip' => 'required|string',
                'opis' => 'required|string',
                'datum' => 'required',
                'sljedecidatum' => 'required',
            ]);
            
            if($request->datum > date('Y-m-d H:i:s') || $request->datum >= $request->sljedecidatum) {
                return response()->json('Netočan unos datuma!', 422);
            }
            $podaci = Healthrecord::findById($id);
            $pet = Pet::findById($podaci->petId);
            if(is_string($pet)) {
                return $pet;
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
            $podaci = Healthrecord::findOrFail($id);
            $pet = Pet::findById($podaci->petId);
            if(is_string($pet)) {
                return $pet;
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