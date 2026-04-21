<?php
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
        $types = ['attestation','validation','rapport_final','fiche_suivi'];
        abort_unless(in_array($type,$types), 404);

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
