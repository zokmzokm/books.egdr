<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('email')->unique(); $t->string('password');
            $t->rememberToken(); $t->timestamps();
        });
        Schema::create('books', function (Blueprint $t) {
            $t->id(); $t->string('slug')->unique(); $t->string('title'); $t->text('description');
            $t->string('category'); $t->unsignedInteger('price_piastres');
        });
        Schema::create('pages', function (Blueprint $t) {
            $t->id(); $t->foreignId('book_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('number'); $t->string('topic'); $t->text('body'); $t->text('search_text');
            $t->unique(['book_id','number']);
        });
        Schema::create('purchases', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('book_id')->constrained()->cascadeOnDelete();
            $t->string('reference',36)->unique(); $t->unsignedInteger('amount_piastres');
            $t->string('channel'); $t->unsignedInteger('last_page')->default(1); $t->timestamps();
            $t->unique(['user_id','book_id']);
        });
    }
    public function down(): void
    {
        foreach (['purchases','pages','books','users'] as $table) Schema::dropIfExists($table);
    }
};
