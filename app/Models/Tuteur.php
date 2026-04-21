<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Tuteur extends Model
{
    protected $fillable = ['user_id','specialite','departement','bureau','nb_etudiants_max'];

    public function user()           { return $this->belongsTo(User::class); }
    public function stages()         { return $this->hasMany(Stage::class); }
    public function visites()        { return $this->hasMany(Visite::class); }
    public function evaluations()    { return $this->morphMany(Evaluation::class,'evaluateur'); }
    public function stagesEnCours()  { return $this->stages()->where('statut','en_cours'); }
}
