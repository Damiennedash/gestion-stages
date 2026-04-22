<?php
// app/Http/Controllers/Admin/UserController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Etudiant, Tuteur, Entreprise};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // ── Étudiants ────────────────────────────────────────────────────
    public function etudiants(Request $request)
    {
        $query = Etudiant::with('user');
        if ($s = $request->search) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%"));
        }
        if ($niveau = $request->niveau) { $query->where('niveau', $niveau); }
        $etudiants = $query->latest()->paginate(15);
        return view('admin.etudiants.index', compact('etudiants'));
    }

    public function createEtudiant()
    {
        return view('admin.etudiants.create');
    }

    public function storeEtudiant(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|unique:users',
            'password'        => 'required|min:8',
            'phone'           => 'nullable|string',
            'numero_etudiant' => 'required|unique:etudiants',
            'filiere'         => 'required|string',
            'niveau'          => 'required|string',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'etudiant',
            'phone'    => $request->phone,
        ]);

        Etudiant::create([
            'user_id'         => $user->id,
            'numero_etudiant' => $request->numero_etudiant,
            'filiere'         => $request->filiere,
            'niveau'          => $request->niveau,
        ]);

        $this->notifier($user->id, 'Bienvenue !', 'Votre compte étudiant a été créé par l\'administration.', 'success');

        return redirect()->route('admin.etudiants')->with('success', 'Étudiant créé avec succès.');
    }

    public function editEtudiant(Etudiant $etudiant)
    {
        return view('admin.etudiants.edit', compact('etudiant'));
    }

    public function updateEtudiant(Request $request, Etudiant $etudiant)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $etudiant->user_id,
            'filiere' => 'required|string',
            'niveau'  => 'required|string',
        ]);

        $etudiant->user->update(['name' => $request->name, 'email' => $request->email, 'phone' => $request->phone]);
        $etudiant->update(['filiere' => $request->filiere, 'niveau' => $request->niveau]);

        return redirect()->route('admin.etudiants')->with('success', 'Étudiant mis à jour.');
    }

    public function destroyUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'Utilisateur supprimé.');
    }

    // ── Tuteurs ────────────────────────────────────────────────────
    public function tuteurs()
    {
        $tuteurs = Tuteur::with(['user', 'stages.etudiant.user', 'stages.entreprise'])
                         ->withCount('stages')
                         ->paginate(15);

        $stagesSanstuteur = \App\Models\Stage::whereNull('tuteur_id')
                             ->with(['etudiant.user', 'entreprise'])
                             ->get();

        return view('admin.tuteurs.index', compact('tuteurs', 'stagesSanstuteur'));
    }

    public function createTuteur()
    {
        return view('admin.tuteurs.create');
    }

    public function storeTuteur(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users',
            'password'   => 'required|min:8',
            'specialite' => 'nullable|string',
            'departement'=> 'nullable|string',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'tuteur',
            'phone'    => $request->phone,
        ]);

        Tuteur::create([
            'user_id'      => $user->id,
            'specialite'   => $request->specialite,
            'departement'  => $request->departement,
            'bureau'       => $request->bureau,
        ]);

        return redirect()->route('admin.tuteurs')->with('success', 'Tuteur créé avec succès.');
    }

    // ── Entreprises ────────────────────────────────────────────────
    public function entreprises(Request $request)
    {
        $query = Entreprise::with('user');
        if ($request->non_verifiees) { $query->where('verified', false); }
        $entreprises = $query->latest()->paginate(15);
        return view('admin.entreprises.index', compact('entreprises'));
    }

    public function validerEntreprise(Entreprise $entreprise)
    {
        $entreprise->update(['verified' => true, 'verified_at' => now()]);
        $this->notifier($entreprise->user_id, 'Compte validé !', 'Votre compte entreprise a été validé. Vous pouvez maintenant publier des offres.', 'success');
        return back()->with('success', 'Entreprise validée.');
    }

    // ── Affectation tuteur ────────────────────────────────────────
    public function affecter(Request $request)
    {
        $request->validate(['stage_id' => 'required', 'tuteur_id' => 'required']);
        $stage = \App\Models\Stage::findOrFail($request->stage_id);
        $stage->update(['tuteur_id' => $request->tuteur_id]);
        $this->notifier($stage->etudiant->user_id, 'Tuteur assigné', 'Un tuteur a été affecté à votre stage.', 'info');
        return back()->with('success', 'Tuteur affecté avec succès.');
    }

    private function notifier(int $userId, string $titre, string $message, string $type = 'info')
    {
        \App\Models\Notification::create([
            'user_id' => $userId,
            'titre'   => $titre,
            'message' => $message,
            'type'    => $type,
        ]);
    }
}
