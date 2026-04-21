<?php
// app/Http/Controllers/Admin/DashboardController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Etudiant, Entreprise, Tuteur, Stage, Rapport, OffreStage, Candidature};

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_etudiants'   => Etudiant::count(),
            'total_entreprises' => Entreprise::count(),
            'total_tuteurs'     => Tuteur::count(),
            'total_stages'      => Stage::count(),
            'stages_en_cours'   => Stage::where('statut', 'en_cours')->count(),
            'stages_valides'    => Stage::where('statut', 'valide')->count(),
            'rapports_en_attente' => Rapport::whereIn('statut', ['soumis', 'valide_tuteur'])->count(),
            'offres_ouvertes'   => OffreStage::where('statut', 'ouverte')->count(),
            'entreprises_non_verifiees' => Entreprise::where('verified', false)->count(),
            'candidatures_total' => Candidature::count(),
        ];

        $stagesRecents    = Stage::with(['etudiant.user', 'entreprise', 'tuteur.user'])->latest()->take(5)->get();
        $rapportsRecents  = Rapport::with(['etudiant.user', 'stage'])->latest()->take(5)->get();

        return view('admin.dashboard.index', compact('stats', 'stagesRecents', 'rapportsRecents'));
    }
}
