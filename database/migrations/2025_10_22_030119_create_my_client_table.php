<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMyClientTable extends Migration
{
    public function up()
    {
        Schema::create('my_client', function (Blueprint $table) {
            $table->id(); // id int NOT NULL GENERATED ALWAYS AS IDENTITY
            $table->char('name', 250);
            $table->char('slug', 100);
            $table->enum('is_project', ['0', '1'])->default('0');
            $table->char('self_capture', 1)->default('1');
            $table->char('client_prefix', 4);
            $table->char('client_logo', 255)->default('no-image.jpg');
            $table->text('address')->nullable();
            $table->char('phone_number', 50)->nullable();
            $table->char('city', 50)->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->primary('id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('my_client');
    }
}
