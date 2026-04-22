<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Rapport extends Model
{
    protected $fillable = ['stage_id','etudiant_id','titre','fichier_path','statut','commentaire_tuteur','commentaire_admin','note','mention','date_soumission','date_validation'];
    protected $casts    = ['date_soumission'=>'datetime','date_validation'=>'datetime'];

    public function stage()    { return $this->belongsTo(Stage::class); }
    public function etudiant() { return $this->belongsTo(Etudiant::class); }

    public function getMentionFromNote(): string
    {
        if ($this->note === null) return '';
        return match(true) {
            $this->note >= 16 => 'Très bien',
            $this->note >= 14 => 'Bien',
            $this->note >= 12 => 'Assez bien',
            $this->note >= 10 => 'Passable',
            default           => 'Insuffisant',
        };
    }

    public function getBadgeClass(): string
    {
        return match($this->statut) {
            'soumis'        => 'warning',
            'en_revision'   => 'info',
            'valide_tuteur' => 'primary',
            'refuse_tuteur' => 'danger',
            'valide_final'  => 'success',
            'refuse_final'  => 'danger',
            default         => 'secondary',
        };
    }
    public function getLibelleStatut(): string
    {
        return match($this->statut) {
            'soumis'        => 'Soumis',
            'en_revision'   => 'En révision',
            'valide_tuteur' => 'Validé par tuteur',
            'refuse_tuteur' => 'Refusé par tuteur',
            'valide_final'  => 'Validé (final)',
            'refuse_final'  => 'Refusé (final)',
            default         => 'Inconnu',
        };
    }
}
