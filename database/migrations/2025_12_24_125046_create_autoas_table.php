<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('autoas', function (Blueprint $table) {
        $table->id();
        $table->string('plaka');   
        $table->string('marka');  
        $table->string('modeloa'); 
        $table->timestamps();      
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autoas');
    }
};
