<?php
namespace App\Http\Controllers\Tuteur;
use App\Http\Controllers\Controller;
use App\Models\Visite;
use App\Models\Stage;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class VisiteController extends Controller {
    public function index() {
        $tuteur = Auth::user()->tuteur;
        $visites = $tuteur->visites()->with('stage.etudiant.user')->orderBy('date_visite','desc')->paginate(15);
        return view('tuteur.visites.index', compact('visites'));
    }
    public function create() {
        $tuteur = Auth::user()->tuteur;
        $stages = $tuteur->stagesEnCours()->with('etudiant.user')->get();
        return view('tuteur.visites.create', compact('stages'));
    }
    public function store(Request $request) {
        $request->validate(['stage_id'=>'required|exists:stages,id','date_visite'=>'required|date','lieu'=>'nullable|string','objectif'=>'nullable|string']);
        $tuteur = Auth::user()->tuteur;
        Visite::create(array_merge($request->only(['stage_id','date_visite','lieu','objectif']),['tuteur_id'=>$tuteur->id]));
        $stage = Stage::find($request->stage_id);
        Notification::create(['user_id'=>$stage->etudiant->user_id,'titre'=>'Visite planifiee','message'=>"Une visite est prevue le {$request->date_visite}",'type'=>'info']);
        return redirect()->route('tuteur.visites')->with('success','Visite planifiee.');
    }
    public function edit(Visite $visite) {
        $tuteur = Auth::user()->tuteur;
        $stages = $tuteur->stagesEnCours()->with('etudiant.user')->get();
        return view('tuteur.visites.edit', compact('visite','stages'));
    }
    public function update(Request $request, Visite $visite) {
        $request->validate(['date_visite'=>'required|date','statut'=>'required|in:planifiee,effectuee,annulee']);
        $visite->update($request->only(['date_visite','lieu','objectif','commentaire','statut']));
        return redirect()->route('tuteur.visites')->with('success','Visite mise a jour.');
    }
}
