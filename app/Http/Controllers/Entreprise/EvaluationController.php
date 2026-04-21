<?php
namespace App\Http\Controllers\Entreprise;
use App\Http\Controllers\Controller;
use App\Models\Stage;
use App\Models\Evaluation;
use App\Models\Entreprise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class EvaluationController extends Controller {
    public function create(Stage $stage) { return view('entreprise.evaluations.create', compact('stage')); }
    public function store(Request $request, Stage $stage) {
        $request->validate(['note'=>'required|numeric|min:0|max:20','commentaire'=>'required|string']);
        $entreprise = Auth::user()->entreprise;
        Evaluation::updateOrCreate(['stage_id'=>$stage->id,'evaluateur_type'=>Entreprise::class,'evaluateur_id'=>$entreprise->id],['note'=>$request->note,'commentaire'=>$request->commentaire,'type'=>'entreprise']);
        return back()->with('success','Evaluation enregistree.');
    }
}
