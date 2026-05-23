<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('user_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('session_id', 64);
            $table->string('event_type', 50);
            $table->unsignedBigInteger('listing_id')->nullable();
            $table->string('category_slug')->nullable();
            $table->string('search_query')->nullable();
            $table->unsignedSmallInteger('time_spent')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index(['user_id', 'event_type']);
            $table->index('session_id');
            $table->index('listing_id');
        });
    }
    public function down(): void {
        Schema::dropIfExists('user_events');
    }
};
