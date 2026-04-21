<?php
// database/migrations/2024_01_01_000002_create_etudiants_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('numero_etudiant')->unique();
            $table->string('filiere');
            $table->string('niveau'); // B1, B2, B3, M1, M2
            $table->string('date_naissance')->nullable();
            $table->string('adresse')->nullable();
            $table->text('bio')->nullable();
            $table->string('cv_path')->nullable();
            $table->string('lettre_path')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('etudiants'); }
};
