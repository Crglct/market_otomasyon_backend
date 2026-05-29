<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {

            $table->id();

            $table->string('name');

            $table->text('description')
                ->nullable();

            $table->string('slug')
                ->unique();


            $table->foreignId('category_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('brand_id')
                ->constrained()
                ->cascadeOnDelete();



            $table->boolean('active')
                ->default(true);

            $table->integer('view_count')
                ->default(0);


            $table->decimal(
                'price',
                10,
                2
            );

            $table->integer('stock')
                ->default(0);

            $table->decimal(
                'discount_rate',
                5,
                2
            )->default(0);

            $table->string('barcode')
                ->unique();

            $table->date('expire_date')
                ->nullable();

            $table->string('size')
                ->nullable();

            $table->enum(
                'size_type',
                [
                    'ML',
                    'L',
                    'GR',
                    'KG',
                    'ADET'
                ]
            )->nullable();

            $table->string('country')
                ->nullable();

            $table->text('contents')
                ->nullable();

            $table->text('storage')
                ->nullable();

            $table->text('usage_recommendation')
                ->nullable();

            $table->string('business_number')
                ->nullable();

            $table->string('manufacturer_name')
                ->nullable();

            $table->string('manufacturer_code')
                ->nullable();

            $table->softDeletes();

            $table->timestamps();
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