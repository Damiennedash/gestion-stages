<?php
namespace App\Http\Controllers\Tuteur;
use App\Http\Controllers\Controller;
use App\Models\Rapport;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class RapportController extends Controller {
    public function index() {
        $tuteur = Auth::user()->tuteur;
        $rapports = Rapport::whereHas('stage', fn($q) => $q->where('tuteur_id',$tuteur->id))->with(['etudiant.user','stage'])->latest()->paginate(15);
        return view('tuteur.rapports.index', compact('rapports'));
    }
    public function show(Rapport $rapport) {
        $rapport->load(['etudiant.user','stage.entreprise']);
        return view('tuteur.rapports.show', compact('rapport'));
    }
    public function valider(Request $request, Rapport $rapport) {
        $rapport->update(['statut'=>'valide_tuteur','commentaire_tuteur'=>$request->commentaire,'date_validation'=>now()]);
        Notification::create(['user_id'=>$rapport->etudiant->user_id,'titre'=>'Rapport valide','message'=>"Votre rapport {$rapport->titre} a ete valide",'type'=>'success']);
        return back()->with('success','Rapport valide.');
    }
    public function refuser(Request $request, Rapport $rapport) {
        $request->validate(['commentaire_tuteur'=>'required|string']);
        $rapport->update(['statut'=>'refuse_tuteur','commentaire_tuteur'=>$request->commentaire_tuteur]);
        Notification::create(['user_id'=>$rapport->etudiant->user_id,'titre'=>'Rapport refuse','message'=>"Corrections requises : {$request->commentaire_tuteur}",'type'=>'danger']);
        return back()->with('success','Rapport refuse avec commentaire.');
    }
}
