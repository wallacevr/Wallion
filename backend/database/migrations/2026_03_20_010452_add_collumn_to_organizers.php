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
        Schema::table('organizers', function (Blueprint $table) {
            $table->string('document')->nullable();
            $table->string('bank_code')->nullable();
            $table->string('agencia')->nullable();
            $table->string('conta')->nullable();
            $table->string('conta_dv')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organizers', function (Blueprint $table) {
            //
            $table->dropColumn([
                'document',
                'bank_code',
                'agencia', 
                'conta',
                'conta_dv',       
            ]);
        });
    }
};
