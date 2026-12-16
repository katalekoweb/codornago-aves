<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saas_settings', function (Blueprint $table) {
            $table->id();

            // Identidade da Plataforma
            $table->string('site_name', 120)->default('Gestão Avícola');
            $table->string('tagline', 255)->nullable();
            $table->string('logo_path')->nullable();
            $table->string('favicon_path')->nullable();

            // Contactos e Atendimento (Landing Page & Suporte)
            $table->string('email', 150)->nullable();
            $table->string('support_email', 150)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('whatsapp', 40)->nullable();
            $table->text('whatsapp_default_message')->nullable();
            $table->string('address', 255)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('business_hours', 150)->nullable();

            // Redes Sociais
            $table->string('instagram_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('tiktok_url')->nullable();

            // Conteúdo Principal da Landing Page
            $table->string('hero_badge', 120)->nullable();
            $table->string('hero_title', 255)->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_cta_text', 80)->nullable();
            $table->string('hero_cta_url')->nullable();
            $table->string('hero_image_path')->nullable();
            $table->string('demo_video_url')->nullable();
            $table->text('footer_about')->nullable();

            // SEO & Meta Tags
            $table->string('meta_title', 160)->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('og_image_path')->nullable();
            $table->string('google_analytics_id', 60)->nullable();
            $table->string('facebook_pixel_id', 60)->nullable();

            // Operação e Legal
            $table->boolean('maintenance_mode')->default(false);
            $table->boolean('allow_registrations')->default(true);
            $table->string('terms_url')->nullable();
            $table->string('privacy_url')->nullable();

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saas_settings');
    }
};
