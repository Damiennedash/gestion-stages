<?php
// app/Http/Controllers/Etudiant/DashboardController.php
namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $etudiant = Auth::user()->etudiant;
        $stage    = $etudiant ? $etudiant->stageEnCours()->with(['entreprise', 'tuteur.user'])->first() : null;
        $visites  = $stage ? $stage->visites()->orderBy('date_visite')->get() : collect();
        $rapports = $etudiant ? $etudiant->rapports()->latest()->take(3)->get() : collect();
        $candidatures = $etudiant ? $etudiant->candidatures()->with('offre.entreprise')->latest()->take(5)->get() : collect();
        $notifications = Auth::user()->notificationsNonLues()->latest()->take(5)->get();

        return view('etudiant.dashboard.index', compact('etudiant','stage','visites','rapports','candidatures','notifications'));
    }
}


// ─────────────────────────────────────────────────────────────────────────────
// app/Http/Controllers/Etudiant/OffreController.php
namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\{OffreStage, Candidature};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OffreController extends Controller
{
    public function index(Request $request)
    {
        $query = OffreStage::with('entreprise')->where('statut', 'ouverte')
                            ->where('date_limite', '>=', now());
        if ($s = $request->search) { $query->search($s); }
        $offres = $query->latest()->paginate(12);

        $etudiant = Auth::user()->etudiant;
        $candidaturesIds = $etudiant ? $etudiant->candidatures()->pluck('offre_id')->toArray() : [];

        return view('etudiant.offres.index', compact('offres', 'candidaturesIds'));
    }

    public function show(OffreStage $offre)
    {
        $offre->load('entreprise');
        $etudiant    = Auth::user()->etudiant;
        $candidature = $etudiant ? Candidature::where('etudiant_id', $etudiant->id)->where('offre_id', $offre->id)->first() : null;
        return view('etudiant.offres.show', compact('offre', 'candidature'));
    }
}


// ─────────────────────────────────────────────────────────────────────────────
// app/Http/Controllers/Etudiant/CandidatureController.php
namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\{Candidature, OffreStage};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidatureController extends Controller
{
    public function index()
    {
        $etudiant = Auth::user()->etudiant;
        $candidatures = $etudiant->candidatures()->with('offre.entreprise')->latest()->paginate(10);
        return view('etudiant.candidatures.index', compact('candidatures'));
    }

    public function postuler(Request $request, OffreStage $offre)
    {
        $etudiant = Auth::user()->etudiant;

        if (Candidature::where('etudiant_id', $etudiant->id)->where('offre_id', $offre->id)->exists()) {
            return back()->with('error', 'Vous avez déjà postulé à cette offre.');
        }

        $request->validate([
            'cv'      => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'lettre'  => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'message' => 'nullable|string|max:1000',
        ]);

        $cvPath     = $request->file('cv')     ? $request->file('cv')->store('candidatures/cv', 'public')         : $etudiant->cv_path;
        $lettrePath = $request->file('lettre') ? $request->file('lettre')->store('candidatures/lettres', 'public') : $etudiant->lettre_path;

        Candidature::create([
            'etudiant_id' => $etudiant->id,
            'offre_id'    => $offre->id,
            'cv_path'     => $cvPath,
            'lettre_path' => $lettrePath,
            'message'     => $request->message,
        ]);

        // Notifier l'entreprise
        \App\Models\Notification::create([
            'user_id' => $offre->entreprise->user_id,
            'titre'   => 'Nouvelle candidature',
            'message' => Auth::user()->name . " a postulé à « {$offre->titre} ».",
            'type'    => 'info',
        ]);

        return back()->with('success', 'Candidature envoyée avec succès !');
    }
}


// ─────────────────────────────────────────────────────────────────────────────
// app/Http/Controllers/Etudiant/RapportController.php
namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Rapport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RapportController extends Controller
{
    public function index()
    {
        $etudiant = Auth::user()->etudiant;
        $rapports = $etudiant->rapports()->with('stage')->latest()->get();
        return view('etudiant.rapports.index', compact('rapports'));
    }

    public function create()
    {
        $etudiant = Auth::user()->etudiant;
        $stage    = $etudiant->stageEnCours()->first();
        abort_unless($stage, 403, 'Aucun stage en cours.');
        return view('etudiant.rapports.create', compact('stage'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre'   => 'required|string|max:255',
            'fichier' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $etudiant = Auth::user()->etudiant;
        $stage    = $etudiant->stageEnCours()->firstOrFail();

        $path = $request->file('fichier')
            ? $request->file('fichier')->store('rapports', 'public')
            : null;

        Rapport::create([
            'stage_id'    => $stage->id,
            'etudiant_id' => $etudiant->id,
            'titre'       => $request->titre,
            'fichier_path'=> $path,
        ]);

        // Notifier le tuteur
        if ($stage->tuteur) {
            \App\Models\Notification::create([
                'user_id' => $stage->tuteur->user_id,
                'titre'   => 'Nouveau rapport soumis',
                'message' => Auth::user()->name . " a soumis un rapport : {$request->titre}",
                'type'    => 'info',
            ]);
        }

        return redirect()->route('etudiant.rapports')->with('success', 'Rapport soumis avec succès.');
    }

    public function edit(Rapport $rapport)
    {
        $this->authorize_etudiant($rapport);
        abort_unless(in_array($rapport->statut, ['soumis', 'refuse_tuteur', 'refuse_final']), 403, 'Ce rapport ne peut plus être modifié.');
        return view('etudiant.rapports.edit', compact('rapport'));
    }

    public function update(Request $request, Rapport $rapport)
    {
        $this->authorize_etudiant($rapport);
        $request->validate(['titre' => 'required|string', 'fichier' => 'nullable|file|mimes:pdf,doc,docx|max:10240']);

        $path = $request->file('fichier')
            ? $request->file('fichier')->store('rapports', 'public')
            : $rapport->fichier_path;

        $rapport->update(['titre' => $request->titre, 'fichier_path' => $path, 'statut' => 'soumis']);
        return redirect()->route('etudiant.rapports')->with('success', 'Rapport mis à jour.');
    }

    private function authorize_etudiant(Rapport $rapport)
    {
        abort_unless($rapport->etudiant->user_id === Auth::id(), 403);
    }
}


// ─────────────────────────────────────────────────────────────────────────────
// app/Http/Controllers/Etudiant/ProfilController.php
namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    public function edit()
    {
        $user     = Auth::user();
        $etudiant = $user->etudiant;
        return view('etudiant.profil.edit', compact('user', 'etudiant'));
    }

    public function update(Request $request)
    {
        $user     = Auth::user();
        $etudiant = $user->etudiant;

        $request->validate([
            'name'   => 'required|string|max:255',
            'phone'  => 'nullable|string',
            'bio'    => 'nullable|string|max:1000',
            'cv'     => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'lettre' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $user->update(['name' => $request->name, 'phone' => $request->phone]);

        $updates = ['bio' => $request->bio, 'adresse' => $request->adresse];
        if ($request->hasFile('cv'))     { $updates['cv_path']     = $request->file('cv')->store('etudiants/cv', 'public'); }
        if ($request->hasFile('lettre')) { $updates['lettre_path'] = $request->file('lettre')->store('etudiants/lettres', 'public'); }
        if ($request->hasFile('avatar')) {
            $user->update(['avatar' => $request->file('avatar')->store('avatars', 'public')]);
        }

        $etudiant->update($updates);
        return back()->with('success', 'Profil mis à jour.');
    }
}
