<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::disableForeignKeyConstraints();

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('material_id')->constrained();
            $table->decimal('length_cm', 6, 2);
            $table->decimal('width_cm', 6, 2);
            $table->text('note')->nullable();
            $table->decimal('consumption_dm2', 8, 2)->default(0);
            $table->decimal('price', 10, 2)->default(0);
            $table->enum('status', ['na_cekanju', 'prihvacena', 'u_izradi', 'spremna', 'preuzeta', 'odbijena', 'otkazana'])->default('na_cekanju');
            $table->string('rejection_reason', 255)->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->index(['user_id', 'status']);
            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
