<?php
namespace App\Http\Controllers\Etudiant;
use App\Http\Controllers\Controller;
use App\Models\Rapport;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class RapportController extends Controller {
    public function index() {
        $etudiant = Auth::user()->etudiant;
        $rapports = $etudiant->rapports()->with('stage')->latest()->get();
        return view('etudiant.rapports.index', compact('rapports'));
    }
    public function create() {
        $etudiant = Auth::user()->etudiant;
        $stage = $etudiant->stageEnCours()->first();
        abort_unless($stage, 403, 'Aucun stage en cours.');
        return view('etudiant.rapports.create', compact('stage'));
    }
    public function store(Request $request) {
        $request->validate(['titre'=>'required|string|max:255','fichier'=>'nullable|file|mimes:pdf,doc,docx|max:10240']);
        $etudiant = Auth::user()->etudiant;
        $stage = $etudiant->stageEnCours()->firstOrFail();
        $path = $request->file('fichier') ? $request->file('fichier')->store('rapports','public') : null;
        Rapport::create(['stage_id'=>$stage->id,'etudiant_id'=>$etudiant->id,'titre'=>$request->titre,'fichier_path'=>$path]);
        if ($stage->tuteur) { Notification::create(['user_id'=>$stage->tuteur->user_id,'titre'=>'Nouveau rapport soumis','message'=>Auth::user()->name." a soumis : {$request->titre}",'type'=>'info']); }
        return redirect()->route('etudiant.rapports')->with('success','Rapport soumis.');
    }
    public function edit(Rapport $rapport) {
        abort_unless($rapport->etudiant->user_id === Auth::id(), 403);
        return view('etudiant.rapports.edit', compact('rapport'));
    }
    public function update(Request $request, Rapport $rapport) {
        abort_unless($rapport->etudiant->user_id === Auth::id(), 403);
        $request->validate(['titre'=>'required|string','fichier'=>'nullable|file|mimes:pdf,doc,docx|max:10240']);
        $path = $request->file('fichier') ? $request->file('fichier')->store('rapports','public') : $rapport->fichier_path;
        $rapport->update(['titre'=>$request->titre,'fichier_path'=>$path,'statut'=>'soumis']);
        return redirect()->route('etudiant.rapports')->with('success','Rapport mis a jour.');
    }
}
