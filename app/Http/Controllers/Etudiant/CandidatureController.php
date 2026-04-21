<?php
namespace App\Http\Controllers\Etudiant;
use App\Http\Controllers\Controller;
use App\Models\Candidature;
use App\Models\OffreStage;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class CandidatureController extends Controller {
    public function index() {
        $etudiant = Auth::user()->etudiant;
        $candidatures = $etudiant->candidatures()->with('offre.entreprise')->latest()->paginate(10);
        return view('etudiant.candidatures.index', compact('candidatures'));
    }
    public function postuler(Request $request, OffreStage $offre) {
        $etudiant = Auth::user()->etudiant;
        if (Candidature::where('etudiant_id',$etudiant->id)->where('offre_id',$offre->id)->exists()) {
            return back()->with('error','Vous avez deja postule a cette offre.');
        }
        $request->validate(['cv'=>'nullable|file|mimes:pdf,doc,docx|max:5120','message'=>'nullable|string|max:1000']);
        Candidature::create(['etudiant_id'=>$etudiant->id,'offre_id'=>$offre->id,'message'=>$request->message]);
        Notification::create(['user_id'=>$offre->entreprise->user_id,'titre'=>'Nouvelle candidature','message'=>Auth::user()->name." a postule a l offre {$offre->titre}",'type'=>'info']);
        return back()->with('success','Candidature envoyee avec succes !');
    }
}
