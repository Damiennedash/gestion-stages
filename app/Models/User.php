<?php
// app/Models/User.php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'phone', 'avatar', 'actif'];
    protected $hidden   = ['password', 'remember_token'];
    protected $casts    = ['email_verified_at' => 'datetime', 'password' => 'hashed', 'actif' => 'boolean'];

    // ── Helpers rôle ────────────────────────────────────────────────
    public function isAdmin(): bool      { return $this->role === 'admin'; }
    public function isEtudiant(): bool   { return $this->role === 'etudiant'; }
    public function isTuteur(): bool     { return $this->role === 'tuteur'; }
    public function isEntreprise(): bool { return $this->role === 'entreprise'; }

    // ── Relations ────────────────────────────────────────────────────
    public function etudiant()    { return $this->hasOne(Etudiant::class); }
    public function tuteur()      { return $this->hasOne(Tuteur::class); }
    public function entreprise()  { return $this->hasOne(Entreprise::class); }
    public function notifications_user() { return $this->hasMany(Notification::class); }

    public function notificationsNonLues()
    {
        return $this->hasMany(Notification::class)->where('lu', false);
    }
}
