<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('matricule')->unique();
            $table->string('nom_ar');
            $table->string('prenom_ar');
            $table->string('nom_fr')->nullable();
            $table->string('prenom_fr')->nullable();
            $table->string('specialite');
            $table->string('niveau');
            $table->string('phone')->nullable();
            $table->string('wilaya_naissance')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('students');
    }
};
