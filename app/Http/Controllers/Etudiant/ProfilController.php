<?php
namespace App\Http\Controllers\Etudiant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ProfilController extends Controller {
    public function edit() {
        $user = Auth::user(); $etudiant = $user->etudiant;
        return view('etudiant.profil.edit', compact('user','etudiant'));
    }
    public function update(Request $request) {
        $user = Auth::user(); $etudiant = $user->etudiant;
        $request->validate(['name'=>'required|string|max:255','phone'=>'nullable|string']);
        $user->update(['name'=>$request->name,'phone'=>$request->phone]);
        $updates = ['bio'=>$request->bio];
        if ($request->hasFile('cv')) { $updates['cv_path'] = $request->file('cv')->store('etudiants/cv','public'); }
        $etudiant->update($updates);
        return back()->with('success','Profil mis a jour.');
    }
}
