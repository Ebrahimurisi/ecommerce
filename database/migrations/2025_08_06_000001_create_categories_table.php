<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTable extends Migration
{
    public function up()
{
    Schema::create('categories', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->boolean('is_main')->default(true);
        $table->foreignId('supplier_id')->constrained()->cascadeOnDelete();
        $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete(); // العمود الجديد
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}


    public function down()
    {
        Schema::dropIfExists('categories');
    }
}
