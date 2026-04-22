<?php
namespace App\Http\Controllers\Tuteur;
use App\Http\Controllers\Controller;
use App\Models\Rapport;
use Illuminate\Support\Facades\Auth;
class DashboardController extends Controller {
    public function index() {
        $tuteur   = Auth::user()->tuteur;
        $stages   = $tuteur->stagesEnCours()->with(['etudiant.user','entreprise'])->get();
        $visites  = $tuteur->visites()->where('statut','planifiee')->orderBy('date_visite')->take(5)->get();
        $rapports = Rapport::whereHas('stage', fn($q) => $q->where('tuteur_id',$tuteur->id))->whereIn('statut',['soumis'])->with(['etudiant.user'])->latest()->take(5)->get();
        return view('tuteur.dashboard.index', compact('tuteur','stages','visites','rapports'));
    }

    public function etudiants() {
        $tuteur = Auth::user()->tuteur;
        $stages = $tuteur->stages()->with(['etudiant.user','entreprise','rapports'])->latest()->get();
        return view('tuteur.etudiants.index', compact('stages'));
    }
}
