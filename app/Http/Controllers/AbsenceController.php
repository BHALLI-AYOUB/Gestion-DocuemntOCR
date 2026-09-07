<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absence;
use App\Models\Demande;
use Illuminate\Support\Facades\DB;

class AbsenceController extends Controller
{
    public function index(){
        $user = auth()->user();
        $absences = Absence::with('demande.user')
            ->whereHas('demande', fn ($query) => $query->when(!$user->isRH(), fn ($q) => $q->where('user_id', $user->id)))
            ->latest()->paginate(15);
        return view('absence.index', compact('absences'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date_demandé' => 'required|date|after_or_equal:today',
            'absence_type' => 'required|in:Personnelle,Médicale,Administrative',
            'motif' => 'required|string|max:1000',
        ]);
        DB::transaction(function () use ($data, $request) {
            $demande = Demande::create(['user_id' => $request->user()->id, 'type' => 'Permission d’absence', 'status' => 'En attente']);
            $demande->absence()->create($data + ['to_responsable_id' => $request->user()->responsable_hiarchique]);
        });
        return back()->with('success', 'Votre demande de permission a été enregistrée.');
    }

    public function decide(Request $request, Absence $absence)
    {
        abort_unless($request->user()->isRH(), 403);
        $data = $request->validate(['status' => 'required|in:Validé,Refusé']);
        abort_if($absence->demande->user_id === $request->user()->id, 403);
        abort_unless($absence->demande->status === 'En attente', 409);
        $absence->demande->update($data);
        return back()->with('success', 'Décision enregistrée.');
    }
}
