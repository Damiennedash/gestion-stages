<?php
// app/Http/Controllers/Auth/RegisterController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Entreprise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    public function showEtudiantForm()
    {
        return view('auth.register-etudiant');
    }

    public function registerEtudiant(Request $request)
    {
        $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['required', 'email', 'unique:users'],
            'password'         => ['required', 'confirmed', Rules\Password::min(6)],
            'phone'            => ['nullable', 'string'],
            'numero_etudiant'  => ['required', 'string', 'unique:etudiants'],
            'filiere'          => ['required', 'string'],
            'niveau'           => ['required', 'string'],
        ], [
            'email.unique'           => 'Cette adresse email est déjà utilisée.',
            'numero_etudiant.unique' => 'Ce numéro étudiant est déjà enregistré.',
            'password.confirmed'     => 'Les mots de passe ne correspondent pas.',
            'password.min'           => 'Le mot de passe doit contenir au moins 6 caractères.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'etudiant',
            'phone'    => $request->phone,
            'actif'    => true,
        ]);

        Etudiant::create([
            'user_id'         => $user->id,
            'numero_etudiant' => $request->numero_etudiant,
            'filiere'         => $request->filiere,
            'niveau'          => $request->niveau,
        ]);

        Auth::login($user);
        return redirect()->route('etudiant.dashboard')
            ->with('success', 'Bienvenue ! Votre compte étudiant a été créé.');
    }

    public function showEntrepriseForm()
    {
        return view('auth.register-entreprise');
    }

    public function registerEntreprise(Request $request)
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'unique:users'],
            'password'    => ['required', 'confirmed', Rules\Password::min(6)],
            'nom'         => ['required', 'string'],
            'secteur'     => ['nullable', 'string'],
            'adresse'     => ['nullable', 'string'],
            'ville'       => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'entreprise',
            'actif'    => true,
        ]);

        Entreprise::create([
            'user_id'     => $user->id,
            'nom'         => $request->nom,
            'secteur'     => $request->secteur,
            'adresse'     => $request->adresse,
            'ville'       => $request->ville,
            'description' => $request->description,
            'verified'    => false,
        ]);

        Auth::login($user);
        return redirect()->route('entreprise.dashboard')
            ->with('success', 'Votre compte entreprise a été créé. En attente de validation par l\'administrateur.');
    }
}
