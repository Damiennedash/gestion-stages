<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OffreStage extends Model
{
    protected $table    = 'offres_stage';
    protected $fillable = ['entreprise_id','titre','description','competences','duree','lieu','remuneration','date_limite','statut','nb_postes'];
    protected $casts    = ['date_limite'=>'date'];

    public function entreprise()   { return $this->belongsTo(Entreprise::class); }
    public function candidatures() { return $this->hasMany(Candidature::class,'offre_id'); }
    public function stages()       { return $this->hasMany(Stage::class,'offre_id'); }
    public function isOuverte(): bool { return $this->statut === 'ouverte'; }

    public function scopeOuverte($q)    { return $q->where('statut','ouverte'); }
    public function scopeSearch($q,$s)  {
        return $q->where('titre','like',"%$s%")
                 ->orWhere('description','like',"%$s%")
                 ->orWhere('competences','like',"%$s%");
    }
}
