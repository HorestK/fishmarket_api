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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id', 'category_id_fk')
                ->references('id')->on('categories');
            $table->string('name');
            $table->text('description');
            $table->string('image')->nullable();
            $table->integer('stock')->unsigned();
            $table->decimal('price', 10, 2)->unsigned();

            $table->decimal('sale_price', 10, 2)->unsigned()->nullable();
            $table->timestamp('sale_start_date')->nullable();
            $table->timestamp('sale_end_date')->nullable();

            $table->index(['sale_price', 'sale_start_date', 'sale_end_date'], 'active_sale_idx');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
