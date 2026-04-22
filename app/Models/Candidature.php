<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Candidature extends Model
{
    protected $fillable = ['etudiant_id','offre_id','cv_path','lettre_path','message','statut','motif_refus','date_postulation','date_entretien','lieu_entretien','lien_entretien'];
    protected $casts    = ['date_postulation'=>'datetime', 'date_entretien'=>'datetime'];

    public function etudiant() { return $this->belongsTo(Etudiant::class); }
    public function offre()    { return $this->belongsTo(OffreStage::class,'offre_id'); }

    public function getBadgeClass(): string
    {
        return match($this->statut) {
            'en_attente'   => 'warning',
            'acceptee'     => 'info',
            'selectionnee' => 'success',
            'refusee'      => 'danger',
            default        => 'secondary',
        };
    }
}
