<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = ['stage_id','evaluateur_id','evaluateur_type','note','commentaire','type'];
    public function stage()      { return $this->belongsTo(Stage::class); }
    public function evaluateur() { return $this->morphTo(); }
}
