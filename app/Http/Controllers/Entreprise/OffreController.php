<?php
namespace App\Http\Controllers\Entreprise;
use App\Http\Controllers\Controller;
use App\Models\OffreStage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class OffreController extends Controller {
    public function index() {
        $entreprise = Auth::user()->entreprise;
        $offres = $entreprise->offres()->withCount('candidatures')->latest()->paginate(10);
        return view('entreprise.offres.index', compact('offres'));
    }
    public function create() { return view('entreprise.offres.create'); }
    public function store(Request $request) {
        $request->validate(['titre'=>'required|string|max:255','description'=>'required|string','duree'=>'required|string','date_limite'=>'required|date|after:today']);
        $entreprise = Auth::user()->entreprise;
        OffreStage::create(array_merge($request->only(['titre','description','competences','duree','lieu','remuneration','date_limite','nb_postes']),['entreprise_id'=>$entreprise->id]));
        return redirect()->route('entreprise.offres')->with('success','Offre publiee.');
    }
    public function edit(OffreStage $offre) {
        abort_unless($offre->entreprise->user_id === Auth::id(), 403);
        return view('entreprise.offres.edit', compact('offre'));
    }
    public function update(Request $request, OffreStage $offre) {
        abort_unless($offre->entreprise->user_id === Auth::id(), 403);
        $request->validate(['titre'=>'required|string','description'=>'required|string','date_limite'=>'required|date']);
        $offre->update($request->only(['titre','description','competences','duree','lieu','remuneration','date_limite','statut','nb_postes']));
        return redirect()->route('entreprise.offres')->with('success','Offre mise a jour.');
    }
    public function destroy(OffreStage $offre) {
        abort_unless($offre->entreprise->user_id === Auth::id(), 403);
        $offre->delete();
        return redirect()->route('entreprise.offres')->with('success','Offre supprimee.');
    }
}
