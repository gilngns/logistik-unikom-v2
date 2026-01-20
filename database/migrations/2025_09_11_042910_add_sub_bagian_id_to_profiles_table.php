<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->unsignedBigInteger('sub_bagian_id')->nullable()->after('bagian_id');

            $table->foreign('sub_bagian_id')
                  ->references('id')->on('sub_bagians')
                  ->cascadeOnUpdate()
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropForeign(['sub_bagian_id']);
            $table->dropColumn('sub_bagian_id');
        });
    }
};
