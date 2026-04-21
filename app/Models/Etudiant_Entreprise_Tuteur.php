<?php
// app/Models/Etudiant.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $fillable = ['user_id', 'numero_etudiant', 'filiere', 'niveau', 'date_naissance', 'adresse', 'bio', 'cv_path', 'lettre_path'];

    public function user()         { return $this->belongsTo(User::class); }
    public function candidatures() { return $this->hasMany(Candidature::class); }
    public function stages()       { return $this->hasMany(Stage::class); }
    public function rapports()     { return $this->hasMany(Rapport::class); }

    public function stageEnCours()
    {
        return $this->hasOne(Stage::class)->where('statut', 'en_cours')->latest();
    }
}


// app/Models/Entreprise.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entreprise extends Model
{
    protected $fillable = ['user_id', 'nom', 'secteur', 'adresse', 'ville', 'description', 'logo_path', 'site_web', 'siret', 'verified', 'verified_at'];
    protected $casts    = ['verified' => 'boolean', 'verified_at' => 'datetime'];

    public function user()       { return $this->belongsTo(User::class); }
    public function offres()     { return $this->hasMany(OffreStage::class); }
    public function stages()     { return $this->hasMany(Stage::class); }
    public function evaluations(){ return $this->morphMany(Evaluation::class, 'evaluateur'); }

    public function offresOuvertes() { return $this->offres()->where('statut', 'ouverte'); }
}


// app/Models/Tuteur.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tuteur extends Model
{
    protected $fillable = ['user_id', 'specialite', 'departement', 'bureau', 'nb_etudiants_max'];

    public function user()       { return $this->belongsTo(User::class); }
    public function stages()     { return $this->hasMany(Stage::class); }
    public function visites()    { return $this->hasMany(Visite::class); }
    public function evaluations(){ return $this->morphMany(Evaluation::class, 'evaluateur'); }

    public function stagesEnCours() { return $this->stages()->where('statut', 'en_cours'); }
}
