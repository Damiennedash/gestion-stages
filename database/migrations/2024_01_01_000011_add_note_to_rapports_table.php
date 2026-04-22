<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rapports', function (Blueprint $table) {
            $table->decimal('note', 4, 2)->nullable()->after('commentaire_tuteur'); // /20
            $table->string('mention')->nullable()->after('note');
        });
    }

    public function down(): void
    {
        Schema::table('rapports', function (Blueprint $table) {
            $table->dropColumn(['note', 'mention']);
        });
    }
};
