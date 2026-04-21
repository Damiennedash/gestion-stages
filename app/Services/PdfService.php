<?php
// app/Services/PdfService.php
namespace App\Services;

use App\Models\Stage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class PdfService
{
    /**
     * Génère un PDF et retourne le chemin de stockage (relatif à storage/app/public).
     */
    public function generer(Stage $stage, string $type): string
    {
        $stage->load(['etudiant.user', 'entreprise', 'tuteur.user', 'rapports']);

        $view = match($type) {
            'attestation'   => 'pdf.attestation',
            'validation'    => 'pdf.validation',
            'rapport_final' => 'pdf.rapport_final',
            'fiche_suivi'   => 'pdf.fiche_suivi',
        };

        $pdf = Pdf::loadView($view, ['stage' => $stage])
                  ->setPaper('A4', 'portrait');

        $filename  = "{$type}_{$stage->id}_" . Str::random(8) . ".pdf";
        $directory = storage_path('app/public/pdf_generes');

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $pdf->save("{$directory}/{$filename}");

        return "pdf_generes/{$filename}";
    }
}
