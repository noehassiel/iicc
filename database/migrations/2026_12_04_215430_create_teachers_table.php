<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations. The teachers already on the Nosotros page are loaded so the admin starts with them.
     */
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_zh')->nullable();
            $table->string('photo_path')->nullable();
            $table->unsignedTinyInteger('years_teaching')->nullable();
            $table->string('teaching_mode')->default('both');
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        $teachers = [
            ['img/Nosotros/maestros/monica-qiu.webp', 'Monica Qiu', '邱聯慈', 2, 'in_person'],
            ['img/Nosotros/maestros/nora-wang.webp', 'Nora Wang', '王鐸', 11, 'both'],
            ['img/Nosotros/maestros/becky-cheng.webp', 'Becky Cheng', '鄭雅方', 7, 'both'],
            ['img/Nosotros/maestros/irene-chang.webp', 'Irene Chang', '張萌', 2, 'online'],
            ['img/Nosotros/maestros/jodie-chen.webp', 'Jodie Chen', '陳思伃', 3, 'online'],
            ['img/Nosotros/maestros/min-yi-chen.webp', 'Min Yi Chen', '陳敏瑜', 2, 'in_person'],
            ['img/Nosotros/maestros/zoey-qiu-mei.webp', 'Zoey Qiu Mei', '邱梅盈熙', 2, 'in_person'],
            ['img/Nosotros/maestros/ruby-her.webp', 'Ruby Her', '賀立汝', 1, 'both'],
            ['img/Nosotros/maestros/diana-chang.webp', 'Diana Chang', '常翔', 18, 'in_person'],
            ['img/Nosotros/maestros/jose-castro.webp', 'José Antonio Castro Gutiérrez', null, 1, 'both'],
            ['img/Nosotros/maestros/debby-lin.webp', 'Debby Lin', '林霈芸', 2, 'online'],
            ['img/Nosotros/maestros/melissa-feng.webp', 'Melissa Feng', '馮昊', 6, 'both'],
        ];

        foreach ($teachers as $position => [$photo, $name, $nameZh, $years, $mode]) {
            DB::table('teachers')->insert([
                'name' => $name,
                'name_zh' => $nameZh,
                'photo_path' => $photo,
                'years_teaching' => $years,
                'teaching_mode' => $mode,
                'is_published' => true,
                'position' => $position,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
