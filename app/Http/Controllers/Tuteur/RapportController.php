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
        $request->validate([
            'note'        => 'nullable|numeric|min:0|max:20',
            'commentaire' => 'nullable|string|max:2000',
        ]);

        $note    = $request->note !== null ? (float) $request->note : null;
        $mention = $note !== null ? $rapport->fill(['note' => $note])->getMentionFromNote() : null;

        $rapport->update([
            'statut'            => 'valide_tuteur',
            'commentaire_tuteur'=> $request->commentaire,
            'note'              => $note,
            'mention'           => $mention,
            'date_validation'   => now(),
        ]);

        $noteStr = $note !== null ? " — Note : {$note}/20 ({$mention})" : '';
        Notification::create([
            'user_id' => $rapport->etudiant->user_id,
            'titre'   => 'Rapport validé par le tuteur',
            'message' => "Votre rapport \"{$rapport->titre}\" a été validé par votre tuteur{$noteStr}.",
            'type'    => 'success',
        ]);
        return back()->with('success', 'Rapport validé avec succès.');
    }
    public function refuser(Request $request, Rapport $rapport) {
        $request->validate(['commentaire_tuteur'=>'required|string']);
        $rapport->update(['statut'=>'refuse_tuteur','commentaire_tuteur'=>$request->commentaire_tuteur]);
        Notification::create(['user_id'=>$rapport->etudiant->user_id,'titre'=>'Rapport refuse','message'=>"Corrections requises : {$request->commentaire_tuteur}",'type'=>'danger']);
        return back()->with('success','Rapport refuse avec commentaire.');
    }
}
