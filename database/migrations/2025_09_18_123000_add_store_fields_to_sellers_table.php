<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('sellers', function (Blueprint $table) {
            $table->string('store_name')->nullable();
            $table->string('gst_number')->nullable();
            $table->string('store_address')->nullable();
            $table->string('store_contact')->nullable();
        });
    }
    public function down() {
        Schema::table('sellers', function (Blueprint $table) {
            $table->dropColumn(['store_name', 'gst_number', 'store_address', 'store_contact']);
        });
    }
};
