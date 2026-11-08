<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            //
            $table->dropColumn('tech');
            // tambah kolom catgories dan tech

            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('tech_id')->constrained('technologies')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');

            $table->dropForeign(['tech_id']);
            $table->dropColumn('tech_id');

            // 2. Kembalikan kolom tech yang sebelumnya dihapus
            $table->string('tech')->nullable(); // sesuaikan tipe datanya dengan tipe awal kolom tech

        });
    }
};
