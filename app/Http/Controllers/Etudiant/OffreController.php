<?php
namespace App\Http\Controllers\Etudiant;
use App\Http\Controllers\Controller;
use App\Models\OffreStage;
use App\Models\Candidature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class OffreController extends Controller {
    public function index(Request $request) {
        $query = OffreStage::with('entreprise')->where('statut','ouverte')->where('date_limite','>=',now());
        if ($s = $request->search) { $query->where('titre','like',"%$s%"); }
        $offres = $query->latest()->paginate(12);
        $etudiant = Auth::user()->etudiant;
        $candidaturesIds = $etudiant ? $etudiant->candidatures()->pluck('offre_id')->toArray() : [];
        return view('etudiant.offres.index', compact('offres','candidaturesIds'));
    }
    public function show(OffreStage $offre) {
        $offre->load('entreprise');
        $etudiant    = Auth::user()->etudiant;
        $candidature = $etudiant ? Candidature::where('etudiant_id',$etudiant->id)->where('offre_id',$offre->id)->first() : null;
        return view('etudiant.offres.show', compact('offre','candidature'));
    }
}
