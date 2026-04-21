<?php
// app/Http/Controllers/Admin/RapportController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rapport;
use Illuminate\Http\Request;

class RapportController extends Controller
{
    public function index(Request $request)
    {
        $query = Rapport::with(['etudiant.user', 'stage.entreprise']);
        if ($statut = $request->statut) { $query->where('statut', $statut); }
        $rapports = $query->latest()->paginate(15);
        return view('admin.rapports.index', compact('rapports'));
    }

    public function show(Rapport $rapport)
    {
        $rapport->load(['etudiant.user', 'stage.entreprise', 'stage.tuteur.user']);
        return view('admin.rapports.show', compact('rapport'));
    }

    public function valider(Request $request, Rapport $rapport)
    {
        $rapport->update([
            'statut'            => 'valide_final',
            'commentaire_admin' => $request->commentaire,
            'date_validation'   => now(),
        ]);
        \App\Models\Notification::create([
            'user_id' => $rapport->etudiant->user_id,
            'titre'   => '✅ Rapport validé',
            'message' => "Votre rapport « {$rapport->titre} » a été validé par l'administration.",
            'type'    => 'success',
        ]);
        return back()->with('success', 'Rapport validé.');
    }

    public function refuser(Request $request, Rapport $rapport)
    {
        $request->validate(['commentaire' => 'required|string']);
        $rapport->update([
            'statut'            => 'refuse_final',
            'commentaire_admin' => $request->commentaire,
        ]);
        \App\Models\Notification::create([
            'user_id' => $rapport->etudiant->user_id,
            'titre'   => '❌ Rapport refusé',
            'message' => "Votre rapport a été refusé : {$request->commentaire}",
            'type'    => 'danger',
        ]);
        return back()->with('success', 'Rapport refusé.');
    }
}


// ─────────────────────────────────────────────────────────────────────────────
// app/Http/Controllers/Admin/PdfController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Stage, DocumentPdf};
use App\Services\PdfService;
use Illuminate\Support\Facades\Auth;

class PdfController extends Controller
{
    public function __construct(private PdfService $pdfService) {}

    public function generer(Stage $stage, string $type)
    {
        $types = ['attestation', 'validation', 'rapport_final', 'fiche_suivi'];
        abort_unless(in_array($type, $types), 404);

        $path = $this->pdfService->generer($stage, $type);

        DocumentPdf::create([
            'stage_id'     => $stage->id,
            'type'         => $type,
            'fichier_path' => $path,
            'genere_par'   => Auth::id(),
        ]);

        return response()->download(storage_path("app/public/$path"));
    }
}
