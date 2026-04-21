<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Entreprise extends Model
{
    protected $fillable = ['user_id','nom','secteur','adresse','ville','description','logo_path','site_web','siret','verified','verified_at'];
    protected $casts    = ['verified'=>'boolean','verified_at'=>'datetime'];

    public function user()        { return $this->belongsTo(User::class); }
    public function offres()      { return $this->hasMany(OffreStage::class); }
    public function stages()      { return $this->hasMany(Stage::class); }
    public function evaluations() { return $this->morphMany(Evaluation::class,'evaluateur'); }
    public function offresOuvertes() { return $this->offres()->where('statut','ouverte'); }
}
