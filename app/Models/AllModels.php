<?php
// app/Models/OffreStage.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OffreStage extends Model
{
    protected $table    = 'offres_stage';
    protected $fillable = ['entreprise_id','titre','description','competences','duree','lieu','remuneration','date_limite','statut','nb_postes'];
    protected $casts    = ['date_limite' => 'date'];

    public function entreprise()    { return $this->belongsTo(Entreprise::class); }
    public function candidatures()  { return $this->hasMany(Candidature::class, 'offre_id'); }
    public function stages()        { return $this->hasMany(Stage::class, 'offre_id'); }

    public function isOuverte(): bool { return $this->statut === 'ouverte'; }

    public function scopeOuverte($q)  { return $q->where('statut', 'ouverte'); }
    public function scopeSearch($q, $s) {
        return $q->where('titre', 'like', "%$s%")
                 ->orWhere('description', 'like', "%$s%")
                 ->orWhere('competences', 'like', "%$s%");
    }
}

// ─────────────────────────────────────────────────────────────────────────────

// app/Models/Candidature.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidature extends Model
{
    protected $fillable = ['etudiant_id','offre_id','cv_path','lettre_path','message','statut','motif_refus','date_postulation'];
    protected $casts    = ['date_postulation' => 'datetime'];

    public function etudiant() { return $this->belongsTo(Etudiant::class); }
    public function offre()    { return $this->belongsTo(OffreStage::class, 'offre_id'); }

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

// ─────────────────────────────────────────────────────────────────────────────

// app/Models/Stage.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    protected $fillable = ['etudiant_id','entreprise_id','tuteur_id','offre_id','sujet','description','date_debut','date_fin','lieu','statut','observation_admin'];
    protected $casts    = ['date_debut' => 'date', 'date_fin' => 'date'];

    public function etudiant()   { return $this->belongsTo(Etudiant::class); }
    public function entreprise() { return $this->belongsTo(Entreprise::class); }
    public function tuteur()     { return $this->belongsTo(Tuteur::class); }
    public function offre()      { return $this->belongsTo(OffreStage::class, 'offre_id'); }
    public function visites()    { return $this->hasMany(Visite::class); }
    public function rapports()   { return $this->hasMany(Rapport::class); }
    public function evaluations(){ return $this->hasMany(Evaluation::class); }
    public function documents()  { return $this->hasMany(DocumentPdf::class); }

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

    public function getDureeJours(): int
    {
        return $this->date_debut->diffInDays($this->date_fin);
    }

    public function getProgressionPercent(): int
    {
        $total    = $this->getDureeJours();
        $ecoule   = $this->date_debut->diffInDays(now());
        return $total > 0 ? min(100, intval(($ecoule / $total) * 100)) : 0;
    }
}

// ─────────────────────────────────────────────────────────────────────────────

// app/Models/Visite.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visite extends Model
{
    protected $fillable = ['stage_id','tuteur_id','date_visite','lieu','objectif','commentaire','statut'];
    protected $casts    = ['date_visite' => 'datetime'];

    public function stage()  { return $this->belongsTo(Stage::class); }
    public function tuteur() { return $this->belongsTo(Tuteur::class); }

    public function getBadgeClass(): string
    {
        return match($this->statut) {
            'planifiee'  => 'info',
            'effectuee'  => 'success',
            'annulee'    => 'danger',
            default      => 'secondary',
        };
    }
}

// ─────────────────────────────────────────────────────────────────────────────

// app/Models/Rapport.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rapport extends Model
{
    protected $fillable = ['stage_id','etudiant_id','titre','fichier_path','statut','commentaire_tuteur','commentaire_admin','date_soumission','date_validation'];
    protected $casts    = ['date_soumission' => 'datetime', 'date_validation' => 'datetime'];

    public function stage()    { return $this->belongsTo(Stage::class); }
    public function etudiant() { return $this->belongsTo(Etudiant::class); }

    public function getBadgeClass(): string
    {
        return match($this->statut) {
            'soumis'         => 'warning',
            'en_revision'    => 'info',
            'valide_tuteur'  => 'primary',
            'refuse_tuteur'  => 'danger',
            'valide_final'   => 'success',
            'refuse_final'   => 'danger',
            default          => 'secondary',
        };
    }

    public function getLibelleStatut(): string
    {
        return match($this->statut) {
            'soumis'         => 'Soumis',
            'en_revision'    => 'En révision',
            'valide_tuteur'  => 'Validé par tuteur',
            'refuse_tuteur'  => 'Refusé par tuteur',
            'valide_final'   => 'Validé (final)',
            'refuse_final'   => 'Refusé (final)',
            default          => 'Inconnu',
        };
    }
}

// ─────────────────────────────────────────────────────────────────────────────

// app/Models/Evaluation.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = ['stage_id','evaluateur_id','evaluateur_type','note','commentaire','type'];

    public function stage()      { return $this->belongsTo(Stage::class); }
    public function evaluateur() { return $this->morphTo(); }
}

// ─────────────────────────────────────────────────────────────────────────────

// app/Models/Notification.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['user_id','titre','message','type','lien','lu'];
    protected $casts    = ['lu' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
}

// ─────────────────────────────────────────────────────────────────────────────

// app/Models/DocumentPdf.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentPdf extends Model
{
    protected $table    = 'documents_pdf';
    protected $fillable = ['stage_id','type','fichier_path','genere_par'];

    public function stage()  { return $this->belongsTo(Stage::class); }
    public function auteur() { return $this->belongsTo(User::class, 'genere_par'); }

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
