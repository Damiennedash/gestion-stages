<?php
// ═══════════════════════════════════════════════════════════════════
//  ESPACE ENTREPRISE
// ═══════════════════════════════════════════════════════════════════

// app/Http/Controllers/Entreprise/DashboardController.php
namespace App\Http\Controllers\Entreprise;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $entreprise   = Auth::user()->entreprise;
        $offres       = $entreprise->offres()->withCount('candidatures')->latest()->take(5)->get();
        $candidatures = \App\Models\Candidature::whereHas('offre', fn($q) => $q->where('entreprise_id', $entreprise->id))
                          ->with(['etudiant.user', 'offre'])->where('statut', 'en_attente')->latest()->take(5)->get();
        $stagiaires   = \App\Models\Stage::where('entreprise_id', $entreprise->id)->with('etudiant.user')->where('statut', 'en_cours')->get();

        return view('entreprise.dashboard.index', compact('entreprise','offres','candidatures','stagiaires'));
    }
}


// app/Http/Controllers/Entreprise/OffreController.php
namespace App\Http\Controllers\Entreprise;

use App\Http\Controllers\Controller;
use App\Models\OffreStage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OffreController extends Controller
{
    public function index()
    {
        $entreprise = Auth::user()->entreprise;
        $offres     = $entreprise->offres()->withCount('candidatures')->latest()->paginate(10);
        return view('entreprise.offres.index', compact('offres'));
    }

    public function create()
    {
        return view('entreprise.offres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre'        => 'required|string|max:255',
            'description'  => 'required|string',
            'duree'        => 'required|string',
            'date_limite'  => 'required|date|after:today',
        ]);

        $entreprise = Auth::user()->entreprise;
        OffreStage::create(array_merge(
            $request->only(['titre','description','competences','duree','lieu','remuneration','date_limite','nb_postes']),
            ['entreprise_id' => $entreprise->id]
        ));

        return redirect()->route('entreprise.offres')->with('success', 'Offre publiée avec succès.');
    }

    public function edit(OffreStage $offre)
    {
        $this->authorize_entreprise($offre);
        return view('entreprise.offres.edit', compact('offre'));
    }

    public function update(Request $request, OffreStage $offre)
    {
        $this->authorize_entreprise($offre);
        $request->validate(['titre' => 'required|string', 'description' => 'required|string', 'date_limite' => 'required|date']);
        $offre->update($request->only(['titre','description','competences','duree','lieu','remuneration','date_limite','statut','nb_postes']));
        return redirect()->route('entreprise.offres')->with('success', 'Offre mise à jour.');
    }

    public function destroy(OffreStage $offre)
    {
        $this->authorize_entreprise($offre);
        $offre->delete();
        return redirect()->route('entreprise.offres')->with('success', 'Offre supprimée.');
    }

    private function authorize_entreprise(OffreStage $offre)
    {
        abort_unless($offre->entreprise->user_id === Auth::id(), 403);
    }
}


// app/Http/Controllers/Entreprise/CandidatureController.php
namespace App\Http\Controllers\Entreprise;

use App\Http\Controllers\Controller;
use App\Models\{Candidature, Stage, OffreStage};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidatureController extends Controller
{
    public function index()
    {
        $entreprise   = Auth::user()->entreprise;
        $candidatures = Candidature::whereHas('offre', fn($q) => $q->where('entreprise_id', $entreprise->id))
                          ->with(['etudiant.user', 'offre'])->latest()->paginate(15);
        return view('entreprise.candidatures.index', compact('candidatures'));
    }

    public function show(Candidature $candidature)
    {
        $candidature->load(['etudiant.user', 'offre']);
        return view('entreprise.candidatures.show', compact('candidature'));
    }

    public function accepter(Candidature $candidature)
    {
        $candidature->update(['statut' => 'acceptee']);
        \App\Models\Notification::create([
            'user_id' => $candidature->etudiant->user_id,
            'titre'   => '🎉 Candidature acceptée',
            'message' => "Votre candidature pour « {$candidature->offre->titre} » a été acceptée !",
            'type'    => 'success',
        ]);
        return back()->with('success', 'Candidature acceptée.');
    }

    public function refuser(Request $request, Candidature $candidature)
    {
        $candidature->update(['statut' => 'refusee', 'motif_refus' => $request->motif]);
        \App\Models\Notification::create([
            'user_id' => $candidature->etudiant->user_id,
            'titre'   => 'Candidature non retenue',
            'message' => "Votre candidature pour « {$candidature->offre->titre} » n'a pas été retenue.",
            'type'    => 'warning',
        ]);
        return back()->with('success', 'Candidature refusée.');
    }

    public function selectionner(Candidature $candidature)
    {
        $candidature->update(['statut' => 'selectionnee']);
        \App\Models\Notification::create([
            'user_id' => $candidature->etudiant->user_id,
            'titre'   => '✅ Vous êtes sélectionné(e) !',
            'message' => "Félicitations ! Vous avez été sélectionné(e) pour le stage « {$candidature->offre->titre} ».",
            'type'    => 'success',
        ]);
        return back()->with('success', 'Étudiant sélectionné.');
    }
}


// app/Http/Controllers/Entreprise/EvaluationController.php
namespace App\Http\Controllers\Entreprise;

use App\Http\Controllers\Controller;
use App\Models\{Stage, Evaluation};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluationController extends Controller
{
    public function create(Stage $stage)
    {
        return view('entreprise.evaluations.create', compact('stage'));
    }

    public function store(Request $request, Stage $stage)
    {
        $request->validate([
            'note'       => 'required|numeric|min:0|max:20',
            'commentaire'=> 'required|string',
        ]);

        $entreprise = Auth::user()->entreprise;
        Evaluation::updateOrCreate(
            ['stage_id' => $stage->id, 'evaluateur_type' => Entreprise::class, 'evaluateur_id' => $entreprise->id],
            ['note' => $request->note, 'commentaire' => $request->commentaire, 'type' => 'entreprise']
        );

        return back()->with('success', 'Évaluation enregistrée.');
    }
}


// ═══════════════════════════════════════════════════════════════════
//  ESPACE TUTEUR
// ═══════════════════════════════════════════════════════════════════

// app/Http/Controllers/Tuteur/DashboardController.php
namespace App\Http\Controllers\Tuteur;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $tuteur   = Auth::user()->tuteur;
        $stages   = $tuteur->stagesEnCours()->with(['etudiant.user', 'entreprise'])->get();
        $visites  = $tuteur->visites()->where('statut', 'planifiee')->orderBy('date_visite')->take(5)->get();
        $rapports = \App\Models\Rapport::whereHas('stage', fn($q) => $q->where('tuteur_id', $tuteur->id))
                     ->whereIn('statut', ['soumis'])->with(['etudiant.user'])->latest()->take(5)->get();

        return view('tuteur.dashboard.index', compact('tuteur','stages','visites','rapports'));
    }
}


// app/Http/Controllers/Tuteur/VisiteController.php
namespace App\Http\Controllers\Tuteur;

use App\Http\Controllers\Controller;
use App\Models\{Visite, Stage};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VisiteController extends Controller
{
    public function index()
    {
        $tuteur  = Auth::user()->tuteur;
        $visites = $tuteur->visites()->with('stage.etudiant.user')->orderBy('date_visite', 'desc')->paginate(15);
        return view('tuteur.visites.index', compact('visites'));
    }

    public function create()
    {
        $tuteur = Auth::user()->tuteur;
        $stages = $tuteur->stagesEnCours()->with('etudiant.user')->get();
        return view('tuteur.visites.create', compact('stages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'stage_id'    => 'required|exists:stages,id',
            'date_visite' => 'required|date|after:now',
            'lieu'        => 'nullable|string',
            'objectif'    => 'nullable|string',
        ]);

        $tuteur = Auth::user()->tuteur;
        $visite = Visite::create(array_merge($request->only(['stage_id','date_visite','lieu','objectif']), ['tuteur_id' => $tuteur->id]));

        $stage = Stage::find($request->stage_id);
        \App\Models\Notification::create([
            'user_id' => $stage->etudiant->user_id,
            'titre'   => '📅 Visite planifiée',
            'message' => "Une visite est prévue le " . \Carbon\Carbon::parse($request->date_visite)->format('d/m/Y à H:i') . ".",
            'type'    => 'info',
        ]);

        return redirect()->route('tuteur.visites')->with('success', 'Visite planifiée.');
    }

    public function edit(Visite $visite)
    {
        $tuteur = Auth::user()->tuteur;
        $stages = $tuteur->stagesEnCours()->with('etudiant.user')->get();
        return view('tuteur.visites.edit', compact('visite', 'stages'));
    }

    public function update(Request $request, Visite $visite)
    {
        $request->validate(['date_visite' => 'required|date', 'statut' => 'required|in:planifiee,effectuee,annulee']);
        $visite->update($request->only(['date_visite','lieu','objectif','commentaire','statut']));
        return redirect()->route('tuteur.visites')->with('success', 'Visite mise à jour.');
    }
}


// app/Http/Controllers/Tuteur/RapportController.php
namespace App\Http\Controllers\Tuteur;

use App\Http\Controllers\Controller;
use App\Models\Rapport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RapportController extends Controller
{
    public function index()
    {
        $tuteur   = Auth::user()->tuteur;
        $rapports = Rapport::whereHas('stage', fn($q) => $q->where('tuteur_id', $tuteur->id))
                     ->with(['etudiant.user', 'stage'])->latest()->paginate(15);
        return view('tuteur.rapports.index', compact('rapports'));
    }

    public function show(Rapport $rapport)
    {
        $rapport->load(['etudiant.user', 'stage.entreprise']);
        return view('tuteur.rapports.show', compact('rapport'));
    }

    public function valider(Request $request, Rapport $rapport)
    {
        $rapport->update(['statut' => 'valide_tuteur', 'commentaire_tuteur' => $request->commentaire, 'date_validation' => now()]);
        \App\Models\Notification::create([
            'user_id' => $rapport->etudiant->user_id,
            'titre'   => '✅ Rapport validé par votre tuteur',
            'message' => "Votre rapport « {$rapport->titre} » a été validé par votre tuteur.",
            'type'    => 'success',
        ]);
        return back()->with('success', 'Rapport validé.');
    }

    public function refuser(Request $request, Rapport $rapport)
    {
        $request->validate(['commentaire_tuteur' => 'required|string']);
        $rapport->update(['statut' => 'refuse_tuteur', 'commentaire_tuteur' => $request->commentaire_tuteur]);
        \App\Models\Notification::create([
            'user_id' => $rapport->etudiant->user_id,
            'titre'   => '❌ Rapport refusé par votre tuteur',
            'message' => "Votre rapport nécessite des corrections : {$request->commentaire_tuteur}",
            'type'    => 'danger',
        ]);
        return back()->with('success', 'Rapport refusé avec commentaire.');
    }
}
