<?php
namespace App\Http\Controllers\Entreprise;
use App\Http\Controllers\Controller;
use App\Models\Candidature;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class CandidatureController extends Controller {
    public function index() {
        $entreprise = Auth::user()->entreprise;
        $candidatures = Candidature::whereHas('offre', fn($q) => $q->where('entreprise_id',$entreprise->id))->with(['etudiant.user','offre'])->latest()->paginate(15);
        return view('entreprise.candidatures.index', compact('candidatures'));
    }
    public function show(Candidature $candidature) {
        $candidature->load(['etudiant.user','offre']);
        return view('entreprise.candidatures.show', compact('candidature'));
    }
    public function accepter(Candidature $candidature) {
        $candidature->update(['statut'=>'acceptee']);
        Notification::create(['user_id'=>$candidature->etudiant->user_id,'titre'=>'Candidature acceptee','message'=>"Votre candidature pour {$candidature->offre->titre} a ete acceptee",'type'=>'success']);
        return back()->with('success','Candidature acceptee.');
    }
    public function refuser(Request $request, Candidature $candidature) {
        $candidature->update(['statut'=>'refusee','motif_refus'=>$request->motif]);
        Notification::create(['user_id'=>$candidature->etudiant->user_id,'titre'=>'Candidature non retenue','message'=>"Votre candidature pour {$candidature->offre->titre} n a pas ete retenue",'type'=>'warning']);
        return back()->with('success','Candidature refusee.');
    }
    public function selectionner(Candidature $candidature) {
        $candidature->update(['statut'=>'selectionnee']);
        Notification::create(['user_id'=>$candidature->etudiant->user_id,'titre'=>'Vous etes selectionne','message'=>"Felicitations pour {$candidature->offre->titre}",'type'=>'success']);
        return back()->with('success','Etudiant selectionne.');
    }
}
