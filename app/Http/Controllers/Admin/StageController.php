<?php
// app/Http/Controllers/Admin/StageController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Stage, Etudiant, Entreprise, Tuteur, OffreStage};
use Illuminate\Http\Request;

class StageController extends Controller
{
    public function index(Request $request)
    {
        $query = Stage::with(['etudiant.user', 'entreprise', 'tuteur.user']);
        if ($s = $request->search) {
            $query->where('sujet', 'like', "%$s%")
                  ->orWhereHas('etudiant.user', fn($q) => $q->where('name', 'like', "%$s%"));
        }
        if ($statut = $request->statut) { $query->where('statut', $statut); }
        $stages = $query->latest()->paginate(15);
        return view('admin.stages.index', compact('stages'));
    }

    public function create()
    {
        $etudiants  = Etudiant::with('user')->get();
        $entreprises = Entreprise::where('verified', true)->get();
        $tuteurs    = Tuteur::with('user')->get();
        return view('admin.stages.create', compact('etudiants', 'entreprises', 'tuteurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'etudiant_id'   => 'required|exists:etudiants,id',
            'entreprise_id' => 'required|exists:entreprises,id',
            'tuteur_id'     => 'nullable|exists:tuteurs,id',
            'sujet'         => 'required|string|max:255',
            'date_debut'    => 'required|date',
            'date_fin'      => 'required|date|after:date_debut',
        ]);

        $stage = Stage::create($request->only([
            'etudiant_id','entreprise_id','tuteur_id','offre_id',
            'sujet','description','date_debut','date_fin','lieu',
        ]));

        // Notifier l'étudiant
        $etudiant = Etudiant::find($request->etudiant_id);
        \App\Models\Notification::create([
            'user_id' => $etudiant->user_id,
            'titre'   => 'Stage créé',
            'message' => "Votre stage « {$stage->sujet} » a été enregistré.",
            'type'    => 'success',
        ]);

        return redirect()->route('admin.stages')->with('success', 'Stage créé avec succès.');
    }

    public function edit(Stage $stage)
    {
        $etudiants   = Etudiant::with('user')->get();
        $entreprises = Entreprise::where('verified', true)->get();
        $tuteurs     = Tuteur::with('user')->get();
        return view('admin.stages.edit', compact('stage', 'etudiants', 'entreprises', 'tuteurs'));
    }

    public function update(Request $request, Stage $stage)
    {
        $request->validate([
            'sujet'      => 'required|string',
            'date_debut' => 'required|date',
            'date_fin'   => 'required|date|after:date_debut',
            'statut'     => 'required|in:en_cours,termine,valide,refuse',
        ]);

        $stage->update($request->only(['etudiant_id','entreprise_id','tuteur_id','sujet','description','date_debut','date_fin','lieu','statut','observation_admin']));

        return redirect()->route('admin.stages')->with('success', 'Stage mis à jour.');
    }

    public function destroy(Stage $stage)
    {
        $stage->delete();
        return redirect()->route('admin.stages')->with('success', 'Stage supprimé.');
    }

    public function valider(Stage $stage)
    {
        $stage->update(['statut' => 'valide']);
        \App\Models\Notification::create([
            'user_id' => $stage->etudiant->user_id,
            'titre'   => '🎉 Stage validé !',
            'message' => "Votre stage « {$stage->sujet} » a été validé par l'administration.",
            'type'    => 'success',
        ]);
        return back()->with('success', 'Stage validé.');
    }
}
