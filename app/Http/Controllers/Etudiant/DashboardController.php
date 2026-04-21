<?php
namespace App\Http\Controllers\Etudiant;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
class DashboardController extends Controller {
    public function index() {
        $etudiant = Auth::user()->etudiant;
        $stage    = $etudiant ? $etudiant->stageEnCours()->with(["entreprise","tuteur.user"])->first() : null;
        $visites  = $stage ? $stage->visites()->orderBy("date_visite")->get() : collect();
        $rapports = $etudiant ? $etudiant->rapports()->latest()->take(3)->get() : collect();
        $candidatures = $etudiant ? $etudiant->candidatures()->with("offre.entreprise")->latest()->take(5)->get() : collect();
        $notifications = Auth::user()->notificationsNonLues()->latest()->take(5)->get();
        return view("etudiant.dashboard.index", compact("etudiant","stage","visites","rapports","candidatures","notifications"));
    }
}