<?php

// app/Http/Controllers/VisitController.php
namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VisitController extends Controller
{
    public function requestVisit(Request $request)
{
    if (Auth::user()->role !== 'client') {
        return response()->json(['message' => 'Seuls les clients peuvent demander une visite'], 403);
    }

    $request->validate([
        'property_id' => 'required|exists:properties,id',
        'scheduled_at' => 'nullable|date',
    ]);

    $visit = Visit::create([
        'property_id' => $request->property_id,
        'client_id'   => Auth::id(),
        'scheduled_at'=> $request->scheduled_at ?? now(),
    ]);

    return response()->json([
        'message' => 'Visite demandée avec succès',
        'visit'   => $visit
    ], 201);
}

    public function myVisits()
    {
        return Visit::with('property')
            ->where('client_id', Auth::id())
            ->get();
    }

    public function allVisits()
{
    if (Auth::user()->role !== 'agent') {
        return response()->json(['message' => 'Seuls les agents peuvent voir toutes les visites'], 403);
    }

    return Visit::with('property','client')->get();
}


    public function updateStatus(Request $request, Visit $visit)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,done'
        ]);

        $visit->update(['status' => $request->status]);

        return response()->json([
            'message' => 'Statut mis à jour',
            'visit'   => $visit
        ]);
    }

    // Reporter la visite (client)
    public function reschedule(Request $request, $id)
    {
        $user = Auth::user();
        $visit = Visit::findOrFail($id);

        if ($visit->client_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $request->validate([
            'scheduled_at' => 'required|date|after:now',
        ]);

        $visit->scheduled_at = $request->scheduled_at;
        $visit->status = 'pending'; // reset status à pending si report
        $visit->save();

        return response()->json($visit);
    }

    // Annuler la visite (client)
    public function cancel($id)
    {
        $user = Auth::user();
        $visit = Visit::findOrFail($id);

        if ($visit->client_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $visit->delete();

        return response()->json(['message' => 'Visite annulée']);
    }
}
