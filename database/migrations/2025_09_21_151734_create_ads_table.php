<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('category_id')->index();
            
            // Contenu de l'annonce
            $table->string('title', 200)->index();
            $table->string('slug', 220)->unique();
            $table->text('description');
            $table->decimal('price', 10, 2)->nullable()->index();
            $table->enum('price_type', ['fixed', 'negotiable', 'free'])->default('fixed');
            $table->string('currency', 3)->default('EUR');
            
            // Localisation
            $table->string('city', 100)->index();
            $table->string('region', 100)->nullable();
            $table->string('postal_code', 10)->nullable()->index();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            
            // Contact
            $table->string('contact_name', 100)->nullable();
            $table->string('contact_phone', 20)->nullable();
            $table->string('contact_email', 150)->nullable();
            $table->boolean('hide_phone')->default(false);
            $table->boolean('hide_email')->default(false);
            
            // Statut et modération
            $table->enum('status', ['draft', 'active', 'sold', 'expired', 'rejected', 'deleted'])->default('active')->index();
            $table->timestamp('expires_at')->nullable()->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_premium')->default(false);
            
            // Statistiques et IA
            $table->integer('views')->default(0)->index();
            $table->integer('contacts')->default(0);
            $table->integer('favorites')->default(0);
            $table->decimal('ai_quality_score', 3, 2)->default(0);
            $table->json('ai_tags')->nullable();
            $table->json('ai_similar_ads')->nullable();
            
            // SEO
            $table->string('meta_title', 160)->nullable();
            $table->text('meta_description')->nullable();
            
            // Données étendues
            $table->json('custom_fields')->nullable();
            $table->json('delivery_options')->nullable();
            
            $table->timestamps();
            
            // Relations
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories');
            
            // Index pour performances et IA
            $table->index(['category_id', 'status', 'created_at']);
            $table->index(['city', 'status', 'price']);
            $table->index(['user_id', 'status']);
            $table->index(['is_featured', 'status', 'created_at']);
            $table->index(['ai_quality_score', 'status']);
            
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};