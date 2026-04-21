<?php
namespace App\Http\Controllers\Entreprise;
use App\Http\Controllers\Controller;
use App\Models\Candidature;
use App\Models\Stage;
use Illuminate\Support\Facades\Auth;
class DashboardController extends Controller {
    public function index() {
        $entreprise   = Auth::user()->entreprise;
        $offres       = $entreprise->offres()->withCount('candidatures')->latest()->take(5)->get();
        $candidatures = Candidature::whereHas('offre', fn($q) => $q->where('entreprise_id',$entreprise->id))->with(['etudiant.user','offre'])->where('statut','en_attente')->latest()->take(5)->get();
        $stagiaires   = Stage::where('entreprise_id',$entreprise->id)->with('etudiant.user')->where('statut','en_cours')->get();
        return view('entreprise.dashboard.index', compact('entreprise','offres','candidatures','stagiaires'));
    }
}
