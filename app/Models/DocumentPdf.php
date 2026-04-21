<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DocumentPdf extends Model
{
    protected $table    = 'documents_pdf';
    protected $fillable = ['stage_id','type','fichier_path','genere_par'];
    public function stage()  { return $this->belongsTo(Stage::class); }
    public function auteur() { return $this->belongsTo(User::class,'genere_par'); }
    public function getLibelleType(): string
    {
        return match($this->type) {
            'attestation'   => 'Attestation de Stage',
            'validation'    => 'Validation de Stage',
            'rapport_final' => 'Rapport Final',
            'fiche_suivi'   => 'Fiche de Suivi',
            default         => 'Document',
        };
    }
}
