<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    protected $fillable = ['etudiant_id','entreprise_id','tuteur_id','offre_id','sujet','description','date_debut','date_fin','lieu','statut','observation_admin'];
    protected $casts    = ['date_debut'=>'date','date_fin'=>'date'];

    public function etudiant()    { return $this->belongsTo(Etudiant::class); }
    public function entreprise()  { return $this->belongsTo(Entreprise::class); }
    public function tuteur()      { return $this->belongsTo(Tuteur::class); }
    public function offre()       { return $this->belongsTo(OffreStage::class,'offre_id'); }
    public function visites()     { return $this->hasMany(Visite::class); }
    public function rapports()    { return $this->hasMany(Rapport::class); }
    public function evaluations() { return $this->hasMany(Evaluation::class); }
    public function documents()   { return $this->hasMany(DocumentPdf::class); }

    public function getBadgeClass(): string
    {
        return match($this->statut) {
            'en_cours' => 'primary',
            'termine'  => 'secondary',
            'valide'   => 'success',
            'refuse'   => 'danger',
            default    => 'secondary',
        };
    }
    public function getDureeJours(): int { return $this->date_debut->diffInDays($this->date_fin); }
    public function getProgressionPercent(): int
    {
        $total  = $this->getDureeJours();
        $ecoule = $this->date_debut->diffInDays(now());
        return $total > 0 ? min(100, intval(($ecoule/$total)*100)) : 0;
    }
}
