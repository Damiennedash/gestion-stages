<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $fillable = ['user_id','numero_etudiant','filiere','niveau','date_naissance','adresse','bio','cv_path','lettre_path'];

    public function user()         { return $this->belongsTo(User::class); }
    public function candidatures() { return $this->hasMany(Candidature::class); }
    public function stages()       { return $this->hasMany(Stage::class); }
    public function rapports()     { return $this->hasMany(Rapport::class); }
    public function stageEnCours() { return $this->hasOne(Stage::class)->where('statut','en_cours')->latest(); }
}
