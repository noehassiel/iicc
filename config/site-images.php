<?php

/*
|--------------------------------------------------------------------------
| Editable photo sections
|--------------------------------------------------------------------------
|
| Every photo of the public site that the institute can change from /admin/imagenes. Sections are grouped by page.
| Spanish captions are the translation keys of lang/zh_TW.json, so the Chinese caption is seeded from there.
|
| mode        gallery  photos can be added, removed and reordered between `min` and `max`.
|             slots    a fixed set of places (`slots`); photos can only be replaced.
| recommended the number of photos the layout was designed around (gallery only).
| captions    whether the section shows a caption / description per photo.
| online      whether a photo can carry the "En línea" tag.
| defaults    the photos that ship with the site: list of [path, caption, online] (gallery) or slot => [path, caption].
|
*/

$cursos = static fn (string $folder, array $shots, string $caption): array => array_map(
    static fn (array $shot): array => ["img/Cursos/{$folder}/{$folder}{$shot[0]}.jpg", $caption, $shot[1]],
    $shots,
);

$space = static fn (string $folder, array $photos): array => array_map(
    static fn (array $photo): array => ["img/Nosotros/instituto/{$photo[0]}.webp", $photo[1], false],
    $photos,
);

return [
    'pages' => [
        'inicio' => 'Inicio',
        'cursos' => 'Cursos',
        'certificaciones' => 'Certificaciones',
        'becas' => 'Becas',
        'otros-servicios' => 'Otros Servicios',
        'nosotros' => 'Nosotros',
        'contacto' => 'Contacto',
    ],

    'sections' => [
        'inicio.servicios' => [
            'page' => 'inicio',
            'title' => 'Tarjetas de servicios',
            'where' => 'Las tres tarjetas grandes que aparecen debajo del banner (Cursos, Certificaciones y Becas).',
            'mode' => 'slots',
            'ratio' => 'horizontal 4:3',
            'captions' => false,
            'slots' => ['cursos' => 'Tarjeta «Cursos a tu medida»', 'certificaciones' => 'Tarjeta «Certificaciones oficiales»', 'becas' => 'Tarjeta «Becas y movilidad»'],
            'defaults' => [
                'cursos' => ['img/Inicio/Cursosatumedida.jpg'],
                'certificaciones' => ['img/Inicio/Certificacionesoficiales.jpg'],
                'becas' => ['img/Inicio/Becasymovilidad.jpg'],
            ],
        ],

        'cursos.ninos' => [
            'page' => 'cursos',
            'title' => 'Galería de Niños',
            'where' => 'Tarjeta «Niños» en «Cursos por edades» y la galería de fotos de la sección Niños. La 3.ª foto es la portada de la tarjeta y la 4.ª aparece en el carrusel de la parte superior.',
            'mode' => 'gallery', 'min' => 4, 'max' => 10, 'recommended' => 6, 'ratio' => 'horizontal 4:3',
            'captions' => true, 'online' => true,
            'defaults' => $cursos('Claseninos', [[5, false], [4, false], [2, false], [6, false], [3, false], [1, true]], 'Clase de chino mandarín para niños en el IICC'),
        ],
        'cursos.adolescentes' => [
            'page' => 'cursos',
            'title' => 'Galería de Adolescentes',
            'where' => 'Tarjeta «Adolescentes» y la galería de la sección Adolescentes. La 3.ª foto es la portada de la tarjeta y la 2.ª aparece en el carrusel superior.',
            'mode' => 'gallery', 'min' => 3, 'max' => 10, 'recommended' => 5, 'ratio' => 'horizontal 4:3',
            'captions' => true, 'online' => true,
            'defaults' => $cursos('Claseadolescente', [[3, false], [2, false], [4, false], [5, false], [1, true]], 'Clase de chino mandarín para adolescentes en el IICC'),
        ],
        'cursos.adultos' => [
            'page' => 'cursos',
            'title' => 'Galería de Adultos',
            'where' => 'Tarjeta «Adultos» y la galería de la sección Adultos. La 1.ª foto es la portada de la tarjeta y la 2.ª aparece en el carrusel superior.',
            'mode' => 'gallery', 'min' => 2, 'max' => 8, 'recommended' => 4, 'ratio' => 'horizontal 4:3',
            'captions' => true, 'online' => true,
            'defaults' => $cursos('Claseadultos', [[2, false], [3, false], [1, false], [4, true]], 'Clase de chino mandarín para adultos en el IICC'),
        ],
        'cursos.grupal' => [
            'page' => 'cursos',
            'title' => 'Clases grupales',
            'where' => 'Las dos tarjetas «Presenciales» y «En línea» de Clases Grupales. La foto presencial alterna entre dos imágenes; la primera también aparece en el carrusel superior.',
            'mode' => 'slots', 'ratio' => 'horizontal 4:3',
            'captions' => true, 'online' => false,
            'slots' => ['1' => 'Presencial (foto principal)', '2' => 'Presencial (la que aparece al alternar)', '3' => 'En línea'],
            'defaults' => [
                '1' => ['img/Cursos/Clasegrupal/Clasegrupal3.jpg', 'Clase grupal de chino mandarín en el IICC'],
                '2' => ['img/Cursos/Clasegrupal/Clasegrupal2.jpg', 'Clase grupal de chino mandarín en el IICC'],
                '3' => ['img/Cursos/Clasegrupal/Clasegrupal1.jpg', 'Clase grupal de chino mandarín en el IICC'],
            ],
        ],
        'cursos.particular' => [
            'page' => 'cursos',
            'title' => 'Clases particulares',
            'where' => 'Mosaico junto a «Clases particulares»: la primera foto se muestra grande y las demás en una fila de tres.',
            'mode' => 'gallery', 'min' => 2, 'max' => 7, 'recommended' => 4, 'ratio' => 'horizontal 4:3 (la primera) y cuadrada',
            'captions' => true, 'online' => true,
            'defaults' => $cursos('Claseparticular', [[2, false], [3, true], [1, true], [4, true]], 'Clase particular de chino mandarín en el IICC'),
        ],
        'cursos.mapa' => [
            'page' => 'cursos',
            'title' => 'Mapa de niveles',
            'where' => 'La imagen del mapa de niveles. Se muestra una según el idioma del sitio.',
            'mode' => 'slots', 'ratio' => 'ancha, con todo el texto legible',
            'captions' => false,
            'slots' => ['es' => 'Mapa en español', 'zh' => 'Mapa en chino'],
            'defaults' => [
                'es' => ['img/Cursos/Mapa-denivelesenespanol.png'],
                'zh' => ['img/Cursos/Mapa-denivelesenchino.png'],
            ],
        ],

        'certificaciones.logos' => [
            'page' => 'certificaciones',
            'title' => 'Logotipos de los exámenes',
            'where' => 'El logotipo de cada examen en su tarjeta.',
            'mode' => 'slots', 'ratio' => 'cuadrada, fondo transparente o blanco',
            'captions' => false,
            'slots' => ['yct' => 'YCT', 'hsk' => 'HSK', 'hskk' => 'HSKK', 'bct' => 'BCT', 'cccc' => 'CCCC', 'tocfl' => 'TOCFL'],
            'defaults' => array_map(static fn (string $logo): array => ["img/certificaciones/{$logo}.webp"], array_combine(
                ['yct', 'hsk', 'hskk', 'bct', 'cccc', 'tocfl'],
                ['yct', 'hsk', 'hskk', 'bct', 'cccc', 'tocfl'],
            )),
        ],

        'becas.portada' => [
            'page' => 'becas',
            'title' => 'Foto principal',
            'where' => 'La foto vertical junto al título de la página.',
            'mode' => 'slots', 'ratio' => 'vertical 4:5',
            'captions' => false, 'alt' => 'Beca de Excelencia IICC',
            'slots' => ['foto' => 'Foto principal'],
            'defaults' => ['foto' => ['img/Becas/becas-y-movilidad.webp']],
        ],
        'becas.excelencia-principal' => [
            'page' => 'becas',
            'title' => 'Beca de Excelencia: foto grande',
            'where' => 'La foto ancha de la ceremonia al inicio de la sección «Beca de Excelencia IICC».',
            'mode' => 'slots', 'ratio' => 'panorámica 16:9',
            'captions' => false, 'alt' => 'Beca de Excelencia IICC',
            'slots' => ['foto' => 'Foto de la ceremonia'],
            'defaults' => ['foto' => ['img/Becas/beca-ceremonia.webp']],
        ],
        'becas.excelencia-galeria' => [
            'page' => 'becas',
            'title' => 'Beca de Excelencia: fotos pequeñas',
            'where' => 'La fila de fotos debajo de la foto grande. Se acomodan de 4 en 4 en computadora y de 2 en 2 en celular.',
            'mode' => 'gallery', 'min' => 2, 'max' => 8, 'recommended' => 4, 'ratio' => 'horizontal 4:3',
            'captions' => false, 'alt' => 'Beca de Excelencia IICC',
            'defaults' => array_map(static fn (string $photo): array => ["img/Becas/{$photo}.webp", null, false], ['beca-foto-grupal', 'beca-excelencia-1', 'beca-excelencia-2', 'beca-excelencia-3']),
        ],
        'becas.taiwan' => [
            'page' => 'becas',
            'title' => 'Alumnos en Taiwán',
            'where' => 'Fotos de «Más momentos en Taiwán». Se acomodan de 3 en 3.',
            'mode' => 'gallery', 'min' => 3, 'max' => 9, 'recommended' => 3, 'ratio' => 'cuadrada',
            'captions' => false,
            'defaults' => array_map(static fn (int $i): array => ["img/Becas/Beca-TW{$i}.png", null, false], [1, 2, 3]),
        ],
        'becas.china' => [
            'page' => 'becas',
            'title' => 'Alumnos en China Continental',
            'where' => 'Fotos de «Más momentos en China Continental». Se acomodan de 3 en 3.',
            'mode' => 'gallery', 'min' => 3, 'max' => 9, 'recommended' => 3, 'ratio' => 'cuadrada',
            'captions' => false,
            'defaults' => array_map(static fn (int $i): array => ["img/Becas/Beca-CN{$i}.png", null, false], [1, 2, 3]),
        ],

        'otros-servicios.verano' => [
            'page' => 'otros-servicios',
            'title' => 'Galería del Curso de Verano',
            'where' => 'La foto grande junto a los datos del curso de verano y la cinta de fotos que se desplaza sola. Al tocar una foto se abre ampliada con su texto.',
            'mode' => 'gallery', 'min' => 4, 'max' => 20, 'recommended' => 10, 'ratio' => 'horizontal 4:3',
            'captions' => true, 'online' => false,
            'defaults' => [
                ['img/other/CursodeVerano.webp', 'La pintura de tinta soplada', false],
                ['img/other/CursodeVerano2.webp', 'Juego del Go', false],
                ['img/other/CursodeVerano3.webp', 'Experimento de la escritura de caracteres chinos', false],
                ['img/other/CursodeVerano4.webp', 'Pintando máscaras de la Ópera de Pekín', false],
                ['img/other/cultural-tanghulu.webp', 'Taller gastronómico preparación de Tanghulu', false],
                ['img/other/cultural-dumplings.webp', 'Taller gastronómico preparación de dumplings', false],
                ['img/other/cultural-tinta-soplada.webp', 'Clase de arte tradicional pintura de tinta soplada', false],
                ['img/other/cultural-diabolo-taller.webp', 'Arte tradicional taller de diábolo', false],
                ['img/other/cultural-diabolo-clase.webp', 'Clase del diábolo tradicional', false],
                ['img/other/cultural-artes-marciales.webp', 'Clase de artes marciales chinas y expresión corporal', false],
            ],
        ],
        'otros-servicios.traduccion' => [
            'page' => 'otros-servicios',
            'title' => 'Traducción e interpretación: experiencia en acción',
            'where' => 'Las tres fotos de «Nuestra Experiencia en Acción», cada una con su texto debajo.',
            'mode' => 'slots', 'ratio' => 'horizontal 4:3',
            'captions' => true,
            'slots' => ['1' => 'Foto 1', '2' => 'Foto 2', '3' => 'Foto 3'],
            'defaults' => [
                '1' => ['img/other/Traduccion1.webp', 'Presencia profesional y confianza en tu stand.'],
                '2' => ['img/other/Traduccion2.webp', 'Atención a compradores y explicación técnica directa.'],
                '3' => ['img/other/Traduccion3.webp', 'Interpretación precisa y fluida en negociaciones clave.'],
            ],
        ],

        'nosotros.historia-portada' => [
            'page' => 'nosotros',
            'title' => 'Nuestra Historia: foto principal',
            'where' => 'La foto junto al texto «Desde 2003: Mucho más que una escuela».',
            'mode' => 'slots', 'ratio' => 'horizontal 4:3',
            'captions' => false, 'alt' => 'Planta Baja (afuera)',
            'slots' => ['foto' => 'Foto principal'],
            'defaults' => ['foto' => ['img/Nosotros/instituto/exterior-puerta-principal.webp']],
        ],
        'nosotros.historia-fotos' => [
            'page' => 'nosotros',
            'title' => 'Nuestra Historia: fotos históricas',
            'where' => 'Las dos fotos grupales de miembros y donantes, cada una con su texto debajo.',
            'mode' => 'slots', 'ratio' => 'horizontal',
            'captions' => true,
            'slots' => ['1' => 'Foto izquierda', '2' => 'Foto derecha'],
            'defaults' => [
                '1' => ['img/Nosotros/miembros-2005-2011.webp', 'Miembros de la institución (2005-2011)'],
                '2' => ['img/Nosotros/donantes-y-miembros-historicos.webp', 'Foto grupal de donantes y miembros históricos'],
            ],
        ],
        'nosotros.afuera' => [
            'page' => 'nosotros',
            'title' => 'Entorno: Planta Baja (afuera)',
            'where' => 'Galería de «Planta Baja (afuera)». La 2.ª foto es la portada de la tarjeta y la 3.ª aparece junto al texto «Nuestro Entorno».',
            'mode' => 'gallery', 'min' => 3, 'max' => 8, 'recommended' => 4, 'ratio' => 'horizontal 4:3',
            'captions' => true, 'online' => false,
            'defaults' => $space('afuera', [['exterior-puerta-principal', 'Entrada principal'], ['exterior-patio-1', 'Patio'], ['exterior-patio-2', 'Patio'], ['exterior-cocina-sanitario', 'Cocina y sanitario de hombres']]),
        ],
        'nosotros.interior' => [
            'page' => 'nosotros',
            'title' => 'Entorno: Planta Baja (interior)',
            'where' => 'Galería de «Planta Baja (interior)». La 1.ª foto es la portada de la tarjeta.',
            'mode' => 'gallery', 'min' => 1, 'max' => 10, 'recommended' => 6, 'ratio' => 'horizontal 4:3',
            'captions' => true, 'online' => false,
            'defaults' => $space('interior', [['interior-recepcion', 'Recepción'], ['interior-direccion', 'Dirección general'], ['interior-aula-1', 'Aula'], ['interior-aula-2', 'Aula'], ['interior-pasillo', 'Pasillo'], ['interior-biblioteca', 'Biblioteca']]),
        ],
        'nosotros.piso1' => [
            'page' => 'nosotros',
            'title' => 'Entorno: Primer Piso',
            'where' => 'Galería de «Primer Piso». La 1.ª foto es la portada de la tarjeta.',
            'mode' => 'gallery', 'min' => 1, 'max' => 16, 'recommended' => 12, 'ratio' => 'horizontal 4:3',
            'captions' => true, 'online' => false,
            'defaults' => $space('piso1', [
                ['piso1-aula-ninos-1', 'Salón infantil'], ['piso1-aula-ninos-2', 'Salón infantil'], ['piso1-aula-ninos-3', 'Salón infantil'], ['piso1-aula-ninos-4', 'Salón infantil'],
                ['piso1-aula-1-1', 'Salón infantil'], ['piso1-aula-1-2', 'Salón infantil'], ['piso1-aula-2', 'Aula'], ['piso1-aula-3-1', 'Aula'], ['piso1-aula-3-2', 'Aula'],
                ['piso1-pasillo', 'Pasillo'], ['piso1-sanitario-1', 'Sanitario de damas'], ['piso1-sanitario-2', 'Sanitario de damas'],
            ]),
        ],

        'contacto.foto' => [
            'page' => 'contacto',
            'title' => 'Foto de la página',
            'where' => 'La foto junto a los datos de contacto.',
            'mode' => 'slots', 'ratio' => 'horizontal 4:3',
            'captions' => false, 'alt' => 'Estudiantes de IICC estudiando juntos en la biblioteca',
            'slots' => ['foto' => 'Foto de la página'],
            'defaults' => ['foto' => ['img/Inicio/Banner_Inicio_1.jpg']],
        ],
    ],
];
