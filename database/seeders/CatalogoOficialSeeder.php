<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Medida;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogoOficialSeeder extends Seeder
{
    public function run(): void
    {

        Categoria::all()->each->delete();

        // 1. Categoría: Tanques Tipo Australiano
        $catArmotanques = Categoria::updateOrCreate(
            ['slug' => 'tanques-tipo-australiano'],
            [
                'nombre' => 'Tanques Tipo Australiano (Armotanques)',
                'descripcion' => 'Soluciones modulares de ingeniería en lámina de acero galvanizado (calibres 14, 16 y 18) con recubrimiento interior en geomembrana de 0.8 mm. Diseñados bajo normas NSR-10 y AWWA D103-97 para almacenamiento de agua y proyectos acuícolas.',
                'orden' => 1,
                'activo' => true,
            ]
        );

        // 1.1 Producto: 1 Anillo
        $prod1 = Producto::updateOrCreate(
            ['slug' => 'tanque-de-un-anillo-sin-techo'],
            [
                'categoria_id' => $catArmotanques->id,
                'nombre' => 'Tanque de Un Anillo sin Techo (Altura: 1.20 m)',
                'descripcion' => 'Estructura modular en lámina corrugada de acero galvanizado con altura de 1.20 metros. Incluye recubrimiento en geomembrana de alta densidad, tornillería galvanizada y 2 acoples de salida de Ø 2 pulgadas. Diseñado para reserva hídrica y piscicultura.',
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

        // 1.2 Producto: 2 Anillos
        $prod2 = Producto::updateOrCreate(
            ['slug' => 'tanque-de-dos-anillos-sin-techo'],
            [
                'categoria_id' => $catArmotanques->id,
                'nombre' => 'Tanque de Dos Anillos sin Techo (Altura: 2.30 m)',
                'descripcion' => 'Tanque tipo australiano con 2 anillos superpuestos alcanzando 2.30 metros de altura. Excelente relación costo-volumen por metro cuadrado para almacenamiento de agua cruda o recirculación acuícola.',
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

        // 1.3 Producto: 3 Anillos
        $prod3 = Producto::updateOrCreate(
            ['slug' => 'tanque-de-tres-anillos-sin-techo'],
            [
                'categoria_id' => $catArmotanques->id,
                'nombre' => 'Tanque de Tres Anillos sin Techo (Altura: 3.40 m)',
                'descripcion' => 'Estructura vertical de gran volumen con 3 anillos y 3.40 metros de altura. Diseñado para fincas y proyectos que requieren almacenar cientos de metros cúbicos de agua en áreas compactas.',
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

        // 1.4 Producto: 4 Anillos
        $prod4 = Producto::updateOrCreate(
            ['slug' => 'tanque-de-cuatro-anillos-sin-techo'],
            [
                'categoria_id' => $catArmotanques->id,
                'nombre' => 'Tanque de Cuatro Anillos sin Techo (Altura: 4.50 m)',
                'descripcion' => 'Capacidad máxima de almacenamiento con 4 anillos y 4.50 metros de altura. Ingeniería estructural pesada para grandes sistemas de acueducto rural, granjas acuícolas y riego agrícola.',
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

        // 2. Categoría: Estanques en Platina y Geomembrana
        $catPlatina = Categoria::updateOrCreate(
            ['slug' => 'estanques-en-platina-y-geomembrana'],
            [
                'nombre' => 'Estanques en Platina y Geomembrana',
                'descripcion' => 'Estanques circulares con estructura en platina y ángulo de 1.1/2" x 1/8", recubiertos con geomembrana HDPE calibre 40 (1.0 mm de espesor). Solución estándar para piscicultura intensiva (Tilapia, Trucha, Cachama).',
                'orden' => 2,
                'activo' => true,
            ]
        );

        // 2.1 Producto: Estanque Platina
        $prodPlatina = Producto::updateOrCreate(
            ['slug' => 'estanque-circular-en-platina-y-geomembrana'],
            [
                'categoria_id' => $catPlatina->id,
                'nombre' => 'Estanque Circular en Platina y Geomembrana HDPE',
                'descripcion' => 'Estanques portátiles y modulares elaborados en platina y ángulo metálico de 1.1/2" x 1/8", con recubrimiento en geomembrana de polietileno de alta densidad (HDPE) calibre 40 (1.0 mm). Cada estanque incluye su respectivo sistema de drenaje para recambio de agua.',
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