<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('course')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('tasks')->whereNull('course')->update(['course' => '']);

        Schema::table('tasks', function (Blueprint $table) {
            $table->string('course')->nullable(false)->change();
        });
    }
};
