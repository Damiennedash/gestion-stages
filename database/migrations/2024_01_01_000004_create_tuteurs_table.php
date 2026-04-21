<?php
// database/migrations/2024_01_01_000004_create_tuteurs_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tuteurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('specialite')->nullable();
            $table->string('departement')->nullable();
            $table->string('bureau')->nullable();
            $table->integer('nb_etudiants_max')->default(5);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('tuteurs'); }
};
