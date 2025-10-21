<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; // obligatoire
use App\Models\Property;
use Illuminate\Http\Request;
use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use App\Http\Resources\PropertyResource;
use Illuminate\Support\Facades\Validator;


class PropertyController extends Controller
{
  
    
    public function index()
    {
        $properties = Property::with('agent')->latest()->paginate(10);
        return PropertyResource::collection($properties);
    }

    // public function show($id)
    // {
    //     try {
    //         $property = Property::with(['agent','visits.client'])->findOrFail($id);
    //         return new PropertyResource($property);
    //     } catch (\Throwable $e) {
    //         return response()->json(['status'=>false,'message'=>'Not found'], 404);
    //     }
    // }
   public function show($id)
{
    $property = Property::with('agent')->find($id);

    if (!$property) {
        return response()->json([
            'status' => false,
            'message' => 'Property not found',
        ], 404);
    }

    return new PropertyResource($property);
}


  public function store(StorePropertyRequest $request)
{
    try {
        // 1. Récupérer les données validées (exclut agent_id)
        $data = $request->validated();

        // 2. Ajouter l'agent connecté manuellement
        $data['agent_id'] = $request->user()->id;

        // 3. Gestion du fichier image si présent
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('properties', 'public');
        }

        // 4. Créer la propriété
        $property = Property::create($data);

        // 5. Retourner la ressource
        return (new PropertyResource($property))
            ->response()
            ->setStatusCode(201);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Creation failed',
            'error' => $e->getMessage()
        ], 500);
    }
}


    public function update(UpdatePropertyRequest $request, $id)
    {
        try {
            $property = Property::findOrFail($id);

            // Optionnel : empêcher un agent de modifier l’annonce d’un autre
            if ($request->user()->role === 'agent' && $property->agent_id !== $request->user()->id) {
                return response()->json(['status'=>false,'message'=>'Forbidden'], 403);
            }

            $data = $request->validated();
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('properties', 'public');
            }
            $property->update($data);

            return new PropertyResource($property);
        } catch (\Throwable $e) {
            return response()->json(['status'=>false,'message'=>'Update failed','error'=>$e->getMessage()], 500);
        }
    }

    public function destroy(Request $request, $id)
    {
        try {
            $property = Property::findOrFail($id);

            if ($request->user()->role === 'agent' && $property->agent_id !== $request->user()->id) {
                return response()->json(['status'=>false,'message'=>'Forbidden'], 403);
            }

            $property->delete();
            return response()->json(['status'=>true,'message'=>'Property deleted']);
        } catch (\Throwable $e) {
            return response()->json(['status'=>false,'message'=>'Delete failed','error'=>$e->getMessage()], 500);
        }
    }


    public function search(Request $request)
{
    try {
        // Validation : au moins un critère doit être fourni
        $request->validate([
            'type' => 'nullable|string|in:villa,maison,appartement',
            'title' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
        ]);

        $query = Property::query();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->filled('address')) {
            $query->where('address', 'like', '%' . $request->address . '%');
        }

        $properties = $query->get();

        return response()->json([
            'status' => true,
            'count' => $properties->count(),
            'data' => $properties
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'status' => false,
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Server error',
            'error' => $e->getMessage()
        ], 500);
    }
}


}
