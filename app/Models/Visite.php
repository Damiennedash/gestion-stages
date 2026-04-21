<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Visite extends Model
{
    protected $fillable = ['stage_id','tuteur_id','date_visite','lieu','objectif','commentaire','statut'];
    protected $casts    = ['date_visite'=>'datetime'];

    public function stage()  { return $this->belongsTo(Stage::class); }
    public function tuteur() { return $this->belongsTo(Tuteur::class); }

    public function getBadgeClass(): string
    {
        return match($this->statut) {
            'planifiee' => 'info',
            'effectuee' => 'success',
            'annulee'   => 'danger',
            default     => 'secondary',
        };
    }
}
