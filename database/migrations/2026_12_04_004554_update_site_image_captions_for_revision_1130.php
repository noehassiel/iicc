<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Client revision 1130: "chino mandarín" in the class-photo captions, 華語 instead of 中文, and
     * specific captions for the first four summer course photos. Only touches captions still holding the old text.
     */
    public function up(): void
    {
        $classCaptions = [
            'Clase de chino para niños en el IICC' => ['Clase de chino mandarín para niños en el IICC', 'IICC 兒童華語課'],
            'Clase de chino para adolescentes en el IICC' => ['Clase de chino mandarín para adolescentes en el IICC', 'IICC 青少年華語課'],
            'Clase de chino para adultos en el IICC' => ['Clase de chino mandarín para adultos en el IICC', 'IICC 成人華語課'],
            'Clase grupal de chino en el IICC' => ['Clase grupal de chino mandarín en el IICC', 'IICC 華語團體課'],
            'Clase particular de chino en el IICC' => ['Clase particular de chino mandarín en el IICC', 'IICC 華語個人課'],
        ];

        foreach ($classCaptions as $old => [$es, $zh]) {
            DB::table('site_images')->where('caption_es', $old)->update(['caption_es' => $es, 'caption_zh' => $zh]);
        }

        $summer = [
            'img/other/CursodeVerano.webp' => ['La pintura de tinta soplada', '傳統吹墨畫'],
            'img/other/CursodeVerano2.webp' => ['Juego del Go', '圍棋體驗'],
            'img/other/CursodeVerano3.webp' => ['Experimento de la escritura de caracteres chinos', '漢字書寫體驗'],
            'img/other/CursodeVerano4.webp' => ['Pintando máscaras de la Ópera de Pekín', '彩繪京劇臉譜'],
        ];

        foreach ($summer as $path => [$es, $zh]) {
            DB::table('site_images')
                ->where('section', 'otros-servicios.verano')
                ->where('caption_es', 'Curso de Verano en IICC')
                ->where(fn ($query) => $query->where('path', $path)->orWhere('original_path', $path))
                ->update(['caption_es' => $es, 'caption_zh' => $zh]);
        }
    }

    public function down(): void
    {
        // Captions are content; nothing to undo.
    }
};
