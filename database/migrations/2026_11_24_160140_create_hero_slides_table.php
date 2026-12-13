<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow')->nullable();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('button_text')->nullable();
            $table->string('button_url')->nullable();
            $table->string('image_url');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });

        DB::table('hero_slides')->insert([
            [
                'eyebrow' => 'Viajes pensados para ti',
                'title' => "Viaja lejos.\nSiéntete acompañado.",
                'subtitle' => 'Descubre destinos y paquetes para explorar a tu manera. Cuéntanos qué imaginas y empieza a planear tu próxima historia.',
                'button_text' => 'Explorar viajes',
                'button_url' => '#viajes',
                'image_url' => 'https://images.unsplash.com/photo-1530789253388-582c481c54b0?auto=format&fit=crop&w=1500&q=90',
                'sort_order' => 1,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'eyebrow' => 'Un viaje para inspirarte',
                'title' => "Descubre paisajes.\nCrea recuerdos.",
                'subtitle' => 'Vive rutas naturales, cultura local y experiencias diseñadas para viajar con tranquilidad.',
                'button_text' => 'Ver destinos',
                'button_url' => '#destinos',
                'image_url' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1500&q=90',
                'sort_order' => 2,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'eyebrow' => 'Experiencias con sentido',
                'title' => "Viaja lejos.\nVive cerca.",
                'subtitle' => 'Conecta con comunidades locales y descubre cada destino desde una perspectiva auténtica.',
                'button_text' => 'Conocer experiencias',
                'button_url' => '#experiencias',
                'image_url' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1500&q=90',
                'sort_order' => 3,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
