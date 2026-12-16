<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Medida;
use App\Models\Producto;
use App\Models\Subcategoria;
use Illuminate\Database\Seeder;

class CatalogoOficialSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================================================
        // 1. TANQUES TIPO AUSTRALIANO (ARMOTANQUES) - Visible en Home (#1)
        // =====================================================================
        $catArmotanques = Categoria::updateOrCreate(
            ['slug' => 'tanques-tipo-australiano'],
            [
                'nombre' => 'Tanques Tipo Australiano (Armotanques)',
                'descripcion' => 'Soluciones modulares de ingeniería en lámina de acero galvanizado (calibres 14, 16 y 18) con recubrimiento interior en geomembrana de 0.8 mm. Diseñados bajo normas NSR-10 y AWWA D103-97 para almacenamiento de agua y proyectos acuícolas.',
                'imagen' => 'tanque-1-anillo.jpg',
                'orden' => 1,
                'activo' => true,
            ]
        );

        $prod1 = Producto::updateOrCreate(
            ['slug' => 'tanque-de-un-anillo-sin-techo'],
            [
                'categoria_id' => $catArmotanques->id,
                'nombre' => 'Tanque de Un Anillo sin Techo (Altura: 1.20 m)',
                'descripcion' => 'Estructura modular en lámina corrugada de acero galvanizado con altura de 1.20 metros. Incluye recubrimiento en geomembrana de alta densidad, tornillería galvanizada y 2 acoples de salida de Ø 2 pulgadas.',
                'imagen' => 'tanque-1-anillo.jpg',
                'orden' => 1,
                'activo' => true,
            ]
        );
        $this->sincronizarMedidas($prod1, [
            ['diametro' => 2.24, 'capacidad' => 4500],
            ['diametro' => 2.98, 'capacidad' => 8000],
            ['diametro' => 3.73, 'capacidad' => 12500],
            ['diametro' => 4.47, 'capacidad' => 18000],
            ['diametro' => 5.22, 'capacidad' => 24500],
            ['diametro' => 5.96, 'capacidad' => 32000],
            ['diametro' => 6.71, 'capacidad' => 40600],
            ['diametro' => 7.45, 'capacidad' => 50000],
            ['diametro' => 8.20, 'capacidad' => 60600],
            ['diametro' => 8.94, 'capacidad' => 72000],
            ['diametro' => 9.69, 'capacidad' => 84600],
            ['diametro' => 10.43, 'capacidad' => 98200],
            ['diametro' => 11.92, 'capacidad' => 128000],
            ['diametro' => 12.67, 'capacidad' => 144500],
            ['diametro' => 14.90, 'capacidad' => 200500],
            ['diametro' => 15.65, 'capacidad' => 221000],
            ['diametro' => 16.39, 'capacidad' => 242600],
            ['diametro' => 17.89, 'capacidad' => 288700],
            ['diametro' => 19.38, 'capacidad' => 338900],
        ]);

        $prod2 = Producto::updateOrCreate(
            ['slug' => 'tanque-de-dos-anillos-sin-techo'],
            [
                'categoria_id' => $catArmotanques->id,
                'nombre' => 'Tanque de Dos Anillos sin Techo (Altura: 2.30 m)',
                'descripcion' => 'Tanque tipo australiano con 2 anillos superpuestos alcanzando 2.30 metros de altura. Excelente relación costo-volumen por metro cuadrado para almacenamiento de agua cruda o recirculación acuícola.',
                'imagen' => 'tanque-2-anillos.jpg',
                'orden' => 2,
                'activo' => true,
            ]
        );
        $this->sincronizarMedidas($prod2, [
            ['diametro' => 2.24, 'capacidad' => 8600],
            ['diametro' => 2.98, 'capacidad' => 15300],
            ['diametro' => 3.73, 'capacidad' => 23900],
            ['diametro' => 4.47, 'capacidad' => 34500],
            ['diametro' => 5.22, 'capacidad' => 46900],
            ['diametro' => 5.96, 'capacidad' => 61300],
            ['diametro' => 6.71, 'capacidad' => 77600],
            ['diametro' => 7.45, 'capacidad' => 95900],
            ['diametro' => 8.20, 'capacidad' => 116000],
            ['diametro' => 8.94, 'capacidad' => 138000],
            ['diametro' => 9.69, 'capacidad' => 162000],
            ['diametro' => 10.43, 'capacidad' => 187900],
        ]);

        $prod3 = Producto::updateOrCreate(
            ['slug' => 'tanque-de-tres-anillos-sin-techo'],
            [
                'categoria_id' => $catArmotanques->id,
                'nombre' => 'Tanque de Tres Anillos sin Techo (Altura: 3.40 m)',
                'descripcion' => 'Estructura vertical de gran volumen con 3 anillos y 3.40 metros de altura. Diseñado para fincas y proyectos que requieren almacenar cientos de metros cúbicos de agua en áreas compactas.',
                'imagen' => 'tanque-3-anillos.jpg',
                'orden' => 3,
                'activo' => true,
            ]
        );
        $this->sincronizarMedidas($prod3, [
            ['diametro' => 2.24, 'capacidad' => 12900],
            ['diametro' => 2.98, 'capacidad' => 23000],
            ['diametro' => 3.73, 'capacidad' => 35900],
            ['diametro' => 4.47, 'capacidad' => 51700],
            ['diametro' => 5.22, 'capacidad' => 70450],
            ['diametro' => 5.96, 'capacidad' => 92700],
            ['diametro' => 6.71, 'capacidad' => 116500],
            ['diametro' => 7.45, 'capacidad' => 143800],
            ['diametro' => 8.20, 'capacidad' => 174000],
            ['diametro' => 8.94, 'capacidad' => 207000],
        ]);

        $prod4 = Producto::updateOrCreate(
            ['slug' => 'tanque-de-cuatro-anillos-sin-techo'],
            [
                'categoria_id' => $catArmotanques->id,
                'nombre' => 'Tanque de Cuatro Anillos sin Techo (Altura: 4.50 m)',
                'descripcion' => 'Capacidad máxima de almacenamiento con 4 anillos y 4.50 metros de altura. Ingeniería estructural pesada para grandes sistemas de acueducto rural, granjas acuícolas y riego agrícola.',
                'imagen' => 'tanque-4-anillos.jpg',
                'orden' => 4,
                'activo' => true,
            ]
        );
        $this->sincronizarMedidas($prod4, [
            ['diametro' => 2.98, 'capacidad' => 30600],
            ['diametro' => 3.73, 'capacidad' => 47900],
            ['diametro' => 4.47, 'capacidad' => 69000],
            ['diametro' => 5.22, 'capacidad' => 93900],
            ['diametro' => 5.96, 'capacidad' => 122750],
            ['diametro' => 6.71, 'capacidad' => 155350],
            ['diametro' => 7.45, 'capacidad' => 191800],
            ['diametro' => 8.20, 'capacidad' => 232000],
        ]);

        // =====================================================================
        // 2. ESTANQUES EN PLATINA Y GEOMEMBRANA - Visible en Home (#2)
        // =====================================================================
        $catPlatina = Categoria::updateOrCreate(
            ['slug' => 'estanques-en-platina-y-geomembrana'],
            [
                'nombre' => 'Estanques en Platina y Geomembrana',
                'descripcion' => 'Estanques circulares con estructura en platina y ángulo de 1.1/2" x 1/8", recubiertos con geomembrana HDPE calibre 40 (1.0 mm). Solución estándar para piscicultura intensiva.',
                'imagen' => 'estanque-platina.jpeg',
                'orden' => 2,
                'activo' => true,
            ]
        );

        $prodPlatina = Producto::updateOrCreate(
            ['slug' => 'estanque-circular-en-platina-y-geomembrana'],
            [
                'categoria_id' => $catPlatina->id,
                'nombre' => 'Estanque Circular en Platina y Geomembrana HDPE',
                'descripcion' => 'Estanques portátiles y modulares elaborados en platina y ángulo metálico de 1.1/2" x 1/8", con recubrimiento en geomembrana de polietileno de alta densidad (HDPE) calibre 40 (1.0 mm) y sistema de drenaje.',
                'imagen' => 'estanque-platina.jpeg',
                'orden' => 1,
                'activo' => true,
            ]
        );
        $this->sincronizarMedidas($prodPlatina, [
            ['diametro' => 3.00, 'capacidad' => 8482],
            ['diametro' => 4.00, 'capacidad' => 15080],
            ['diametro' => 5.00, 'capacidad' => 23562],
            ['diametro' => 6.00, 'capacidad' => 33929],
            ['diametro' => 7.00, 'capacidad' => 48180],
            ['diametro' => 8.00, 'capacidad' => 60300],
            ['diametro' => 9.00, 'capacidad' => 76350],
            ['diametro' => 10.00, 'capacidad' => 94250],
            ['diametro' => 11.00, 'capacidad' => 114000],
            ['diametro' => 12.00, 'capacidad' => 135700],
            ['diametro' => 13.00, 'capacidad' => 159250],
            ['diametro' => 14.00, 'capacidad' => 184700],
            ['diametro' => 15.00, 'capacidad' => 212050],
            ['diametro' => 16.00, 'capacidad' => 241250],
        ]);

        // =====================================================================
        // 3. EQUIPOS DE AIREACIÓN Y BOMBEO - Visible en Home (#3)
        // =====================================================================
        $catAireacion = Categoria::updateOrCreate(
            ['slug' => 'equipos-de-aireacion-y-bombeo'],
            [
                'nombre' => 'Equipos de Aireación y Bombeo',
                'descripcion' => 'Tecnología de oxigenación y recirculación de agua para cultivos acuícolas intensivos y estanques de alto rendimiento.',
                'imagen' => 'soplador-diafragma.webp',
                'orden' => 3,
                'activo' => true,
            ]
        );

        $subcategoriaKitMedidas = Subcategoria::updateOrCreate(
            [
                'categoria_id' => $catAireacion->id,
                'slug' => 'kit-de-medidas',
            ],
            [
                'nombre' => 'Kit de Medidas',
                'orden' => 1,
                'activo' => true,
            ]
        );

        Producto::updateOrCreate(
            ['slug' => 'kit-api'],
            [
                'categoria_id' => $catAireacion->id,
                'subcategoria_id' => $subcategoriaKitMedidas->id,
                'nombre' => 'Kit API',
                'descripcion' => 'Diseñado para medir de forma rápida y precisa los parámetros clave del agua en acuarios y sistemas de piscicultura, ayudando a mantener condiciones óptimas para la salud y el rendimiento de las especies.',
                'imagen' => 'kit-api.jpg',
                'orden' => 1,
                'activo' => true,
            ]
        );

        Producto::updateOrCreate(
            ['slug' => 'aireador-mini-splash-90w-y-450w'],
            [
                'categoria_id' => $catAireacion->id,
                'nombre' => 'Aireador Mini Splash (90W y 450W)',
                'descripcion' => 'Aireador superficial flotante de bajo consumo energético, ideal para estanques circulares, geomembranas y cultivos de alevinos o engorde.',
                'imagen' => 'aireador-mini-splash.jpg',
                'orden' => 1,
                'activo' => true,
            ]
        );

        Producto::updateOrCreate(
            ['slug' => 'aireador-mega-venturi'],
            [
                'categoria_id' => $catAireacion->id,
                'nombre' => 'Aireador Mega Venturi',
                'descripcion' => 'Sistema inyector de aire sumergible de alto flujo por efecto Venturi. Promueve la oxigenación profunda y la circulación constante de la columna de agua.',
                'imagen' => 'aireador-mega-venturi.webp',
                'orden' => 2,
                'activo' => true,
            ]
        );

        Producto::updateOrCreate(
            ['slug' => 'soplador-de-diafragma'],
            [
                'categoria_id' => $catAireacion->id,
                'nombre' => 'Soplador de Diafragma (Compresor Electromagnético)',
                'descripcion' => 'Bomba de aire electromagnética libre de aceite para difusión continua mediante mangueras microperforadas o piedras difusoras en sistemas acuícolas.',
                'imagen' => 'soplador-diafragma.webp',
                'orden' => 3,
                'activo' => true,
            ]
        );

        Producto::updateOrCreate(
            ['slug' => 'bomba-de-frecuencia-variable'],
            [
                'categoria_id' => $catAireacion->id,
                'nombre' => 'Bomba de Frecuencia Variable ECO',
                'descripcion' => 'Bomba sumergible y de uso externo con control electrónico de caudal para ahorro energético en sistemas de recirculación acuícola (RAS) y filtración.',
                'imagen' => 'bomba-frecuencia-variable.webp',
                'orden' => 4,
                'activo' => true,
            ]
        );

        // =====================================================================
        // 4. GEOMEMBRANAS E IMPERMEABILIZACIÓN - Visible en Home (#4)
        // =====================================================================
        $catGeomembranas = Categoria::updateOrCreate(
            ['slug' => 'geomembranas-e-impermeabilizacion'],
            [
                'nombre' => 'Geomembranas e Impermeabilización',
                'descripcion' => 'Fabricación, termosellado e instalación en sitio de geomembranas HDPE, LDPE y PVC para reservorios, lagos en tierra, tanques de concreto y paisajismo.',
                'imagen' => 'impermeabilizacion-lago-tierra.jpg',
                'orden' => 4,
                'activo' => true,
            ]
        );

        Producto::updateOrCreate(
            ['slug' => 'geomembrana-ldpe-azul'],
            [
                'categoria_id' => $catGeomembranas->id,
                'nombre' => 'Geomembrana LDPE Azul',
                'descripcion' => 'Lámina flexible de polietileno de baja densidad (LDPE) termosellada a la medida, resistente a rayos UV y diseñada para almacenamiento hídrico y acuicultura.',
                'imagen' => 'geomembrana-ldpe-azul.jpg',
                'orden' => 1,
                'activo' => true,
            ]
        );

        Producto::updateOrCreate(
            ['slug' => 'impermeabilizacion-de-lagos-en-tierra'],
            [
                'categoria_id' => $catGeomembranas->id,
                'nombre' => 'Impermeabilización de Lagos y Reservorios en Tierra',
                'descripcion' => 'Revestimiento integral de excavaciones y reservorios agrícolas o piscícolas con geomembrana de alta densidad para eliminar pérdidas por filtración.',
                'imagen' => 'impermeabilizacion-lago-tierra.jpg',
                'orden' => 2,
                'activo' => true,
            ]
        );

        Producto::updateOrCreate(
            ['slug' => 'impermeabilizacion-de-estanques-en-cemento'],
            [
                'categoria_id' => $catGeomembranas->id,
                'nombre' => 'Impermeabilización de Estanques en Concreto',
                'descripcion' => 'Recuperación e impermeabilización mediante termosellado profesional de tanques y piletas en concreto con fisuras o desgaste estructural.',
                'imagen' => 'impermeabilizacion-de-estanques-en-concreto.jpg',
                'orden' => 3,
                'activo' => true,
            ]
        );

        Producto::updateOrCreate(
            ['slug' => 'lagos-ornamentales-y-paisajismo'],
            [
                'categoria_id' => $catGeomembranas->id,
                'nombre' => 'Lagos Ornamentales y Paisajismo',
                'descripcion' => 'Diseño e impermeabilización de lagos recreativos y paisajísticos combinando geomembrana de alta resistencia con acabados naturales en piedra.',
                'imagen' => 'lagos-ornamentales-y-paisajismo.jpg',
                'orden' => 4,
                'activo' => true,
            ]
        );

        // =====================================================================
        // 5. ENERGÍA SOLAR FOTOVOLTAICA - Catálogo y Nosotros (#5)
        // =====================================================================
        $catSolar = Categoria::updateOrCreate(
            ['slug' => 'energia-solar-fotovoltaica'],
            [
                'nombre' => 'Energía Solar Fotovoltaica',
                'descripcion' => 'Diseño e instalación de sistemas solares autónomos e híbridos para reducir costos eléctricos en granjas acuícolas, bombeo y fincas rurales.',
                'imagen' => 'sistemas-solares-fotovoltaicos.jpg',
                'orden' => 5,
                'activo' => true,
            ]
        );

        $subcategoriaLuminaria = Subcategoria::updateOrCreate(
            [
                'categoria_id' => $catSolar->id,
                'slug' => 'luminaria-solar',
            ],
            [
                'nombre' => 'Luminaria Solar',
                'orden' => 3,
                'activo' => true,
            ]
        );

        Producto::updateOrCreate(
            ['slug' => 'luminaria-solar-tipo-reflector'],
            [
                'categoria_id' => $catSolar->id,
                'subcategoria_id' => $subcategoriaLuminaria->id,
                'nombre' => 'Luminaria solar tipo reflector',
                'descripcion' => null,
                'imagen' => 'Luminaria solar tipo reflector.jpeg',
                'orden' => 1,
                'activo' => true,
            ]
        );

        Producto::updateOrCreate(
            ['slug' => 'luminaria-solar-tipo-calle-con-pedestal'],
            [
                'categoria_id' => $catSolar->id,
                'subcategoria_id' => $subcategoriaLuminaria->id,
                'nombre' => 'Luminaria solar tipo calle, con pedestal',
                'descripcion' => null,
                'imagen' => 'Luminaria solar tipo calle, con pedestal.jpeg',
                'orden' => 2,
                'activo' => true,
            ]
        );

        Producto::updateOrCreate(
            ['slug' => 'sistemas-solares-fotovoltaicos'],
            [
                'categoria_id' => $catSolar->id,
                'nombre' => 'Sistemas Solares Fotovoltaicos',
                'descripcion' => 'Montaje de paneles solares con estructura metálica a medida para energizar sistemas de aireación, bombeo hídrico e iluminación rural.',
                'imagen' => 'sistemas-solares-fotovoltaicos.jpg',
                'orden' => 1,
                'activo' => true,
            ]
        );

        Producto::updateOrCreate(
            ['slug' => 'sistema-solar-hibrido'],
            [
                'categoria_id' => $catSolar->id,
                'nombre' => 'Sistema Solar Híbrido con Respaldo en Batería',
                'descripcion' => 'Solución integral con inversor híbrido y banco de baterías de litio para garantizar operación continua día y noche ante fallas de la red eléctrica.',
                'imagen' => 'sistema-solar-hibrido-con-respaldo-en-bateria.jpg',
                'orden' => 2,
                'activo' => true,
            ]
        );
    }

    private function sincronizarMedidas(Producto $producto, array $medidas): void
    {
        $producto->medidas()->delete();

        foreach ($medidas as $index => $m) {
            Medida::create([
                'producto_id' => $producto->id,
                'diametro' => $m['diametro'],
                'capacidad' => $m['capacidad'],
                'unidad_capacidad' => 'L',
                'orden' => $index + 1,
            ]);
        }
    }
}