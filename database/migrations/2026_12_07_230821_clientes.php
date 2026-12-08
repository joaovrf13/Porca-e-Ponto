<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   function up()
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nome')->require();
            $table->string('documento')->require()->unique();
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });
    }


    public function down(){
        
        Schema::dropIfExists('clientes');
    }
};
