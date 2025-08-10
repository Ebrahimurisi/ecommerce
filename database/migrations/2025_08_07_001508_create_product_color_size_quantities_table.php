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
        Schema::create('product_color_size_quantity', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('color_id')->constrained()->cascadeOnDelete();
            $table->foreignId('size_id')->constrained()->cascadeOnDelete();
            $table->integer('quantity')->nullable()->comment('الكمية المتاحة، null تعني غير محدودة');
            $table->string('sku')->unique()->comment('رقم تعريف فريد للتركيبة');
            $table->boolean('is_quantity_limited')->default(true)->comment('هل الكمية محدودة أم لا');
            
            $table->decimal('price', 10, 2)->nullable()->comment('سعر خاص لكل تركيبة لون ومقاس');
            $table->boolean('is_active')->default(true)->comment('حالة التركيبة (نشط أو معطل)');
            $table->string('image_path')->nullable()->comment('رابط الصورة المرتبطة باللون والمقاس');
            $table->boolean('is_primary_image')->default(false)->comment('تعيين الصورة الرئيسية للتركيبة');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_color_size_quantity');
    }
};
