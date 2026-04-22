<?php
namespace App\Http\Controllers\Entreprise;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidatureController extends Controller
{
    public function index()
    {
        $entreprise   = Auth::user()->entreprise;
        $candidatures = Candidature::whereHas('offre', fn($q) => $q->where('entreprise_id', $entreprise->id))
                            ->with(['etudiant.user', 'offre'])
                            ->latest()
                            ->paginate(15);
        return view('entreprise.candidatures.index', compact('candidatures'));
    }

    public function show(Candidature $candidature)
    {
        $candidature->load(['etudiant.user', 'offre']);
        return view('entreprise.candidatures.show', compact('candidature'));
    }

    public function accepter(Request $request, Candidature $candidature)
    {
        $request->validate([
            'date_entretien'  => 'required|date|after:now',
            'lieu_entretien'  => 'required|string|max:255',
            'lien_entretien'  => 'nullable|url|max:500',
        ], [
            'date_entretien.required' => 'La date et heure de l\'entretien sont obligatoires.',
            'date_entretien.after'    => 'La date de l\'entretien doit être dans le futur.',
            'lieu_entretien.required' => 'Le lieu de l\'entretien est obligatoire.',
            'lien_entretien.url'      => 'Le lien de visio doit être une URL valide.',
        ]);

        $candidature->update([
            'statut'          => 'acceptee',
            'date_entretien'  => $request->date_entretien,
            'lieu_entretien'  => $request->lieu_entretien,
            'lien_entretien'  => $request->lien_entretien,
        ]);

        // Date formatée en français
        $dateFormatee = \Carbon\Carbon::parse($request->date_entretien)->locale('fr')->isoFormat('dddd D MMMM YYYY [à] HH[h]mm');

        $message  = "Votre candidature pour \"{$candidature->offre->titre}\" a été acceptée.\n\n";
        $message .= "📅 Entretien prévu le : {$dateFormatee}\n";
        $message .= "📍 Lieu : {$request->lieu_entretien}";
        if ($request->lien_entretien) {
            $message .= "\n🔗 Lien visio : {$request->lien_entretien}";
        }
        $message .= "\n\nPrésentez-vous à l'heure et apportez une copie de votre CV. Bonne chance !";

        Notification::create([
            'user_id' => $candidature->etudiant->user_id,
            'titre'   => '🎉 Candidature acceptée — Entretien programmé',
            'message' => $message,
            'type'    => 'success',
        ]);

        return back()->with('success', 'Candidature acceptée. L\'étudiant a été notifié de l\'entretien.');
    }

    public function refuser(Request $request, Candidature $candidature)
    {
        $candidature->update([
            'statut'      => 'refusee',
            'motif_refus' => $request->motif,
        ]);

        Notification::create([
            'user_id' => $candidature->etudiant->user_id,
            'titre'   => 'Candidature non retenue',
            'message' => "Votre candidature pour \"{$candidature->offre->titre}\" n'a pas été retenue." .
                         ($request->motif ? " Motif : {$request->motif}" : ''),
            'type'    => 'warning',
        ]);

        return back()->with('success', 'Candidature refusée.');
    }

    public function selectionner(Candidature $candidature)
    {
        // Sélectionner ce candidat
        $candidature->update(['statut' => 'selectionnee']);

        // Fermer l'offre — plus visible pour les autres étudiants
        $candidature->offre->update(['statut' => 'fermee']);

        // Refuser automatiquement les autres candidatures
        Candidature::where('offre_id', $candidature->offre_id)
            ->where('id', '!=', $candidature->id)
            ->whereIn('statut', ['en_attente', 'acceptee'])
            ->each(function ($autre) use ($candidature) {
                $autre->update([
                    'statut'      => 'refusee',
                    'motif_refus' => 'Un autre candidat a été sélectionné pour ce poste.',
                ]);
                Notification::create([
                    'user_id' => $autre->etudiant->user_id,
                    'titre'   => 'Poste pourvu',
                    'message' => "Le poste \"{$candidature->offre->titre}\" a été pourvu. Votre candidature n'a pas été retenue cette fois-ci. Continuez à postuler !",
                    'type'    => 'warning',
                ]);
            });

        Notification::create([
            'user_id' => $candidature->etudiant->user_id,
            'titre'   => '🏆 Félicitations — Vous êtes sélectionné(e) !',
            'message' => "Vous avez été sélectionné(e) pour le stage : \"{$candidature->offre->titre}\". L'entreprise va vous contacter pour la suite.",
            'type'    => 'success',
        ]);

        return back()->with('success', 'Étudiant sélectionné. L\'offre est maintenant fermée pour les autres candidats.');
    }
}
