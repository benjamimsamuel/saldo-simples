<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
        });

        Schema::create('entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('description');
            $table->enum('kind', ['receita', 'despesa']);
            $table->integer('cents');
            $table->date('day')->index();
        });

        foreach (['Alimentação', 'Lazer', 'Moradia', 'Salário', 'Saúde', 'Transporte', 'Outros'] as $name) {
            DB::table('categories')->insert(['name' => $name]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('entries');
        Schema::dropIfExists('categories');
    }
};
