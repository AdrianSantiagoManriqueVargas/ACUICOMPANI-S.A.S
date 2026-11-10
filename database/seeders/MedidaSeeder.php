<?php

namespace Database\Seeders;

use App\Models\Medida;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class MedidaSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedMedidas('tanque-1-anillo-sin-techo', [
            [2.24, 4500], [2.98, 8000], [3.73, 12500], [4.47, 18000],
            [5.22, 24500], [5.96, 32000], [6.71, 40600], [7.45, 50000],
            [8.20, 60600], [8.94, 72000], [9.69, 84600], [10.43, 98200],
            [11.92, 128000], [12.67, 144500], [14.90, 200500], [15.65, 221000],
            [16.39, 242600], [17.89, 288700], [19.38, 338900],
        ]);

        $this->seedMedidas('tanque-2-anillos-sin-techo', [
            [2.24, 8600], [2.98, 15300], [3.73, 23900], [4.47, 34500],
            [5.22, 46900], [5.96, 61300], [6.71, 77600], [7.45, 95900],
            [8.20, 116000], [8.94, 138000], [9.69, 162000], [10.43, 187900],
        ]);

        $this->seedMedidas('tanque-3-anillos-sin-techo', [
            [2.24, 12900], [2.98, 23000], [3.73, 35900], [4.47, 51700],
            [5.22, 70450], [5.96, 92700], [6.71, 116500], [7.45, 143800],
            [8.20, 174000], [8.94, 207000],
        ]);

        $this->seedMedidas('tanque-4-anillos-sin-techo', [
            [2.98, 30600], [3.73, 47900], [4.47, 69000], [5.22, 93900],
            [5.96, 122750], [6.71, 155350], [7.45, 191800], [8.20, 232000],
        ]);

        $this->seedMedidas('estanque-en-platina', [
            [3, 8482], [4, 15080], [5, 23562], [6, 33929], [7, 48180],
            [8, 60300], [9, 76350], [10, 94250], [11, 114000], [12, 135700],
            [13, 159250], [14, 184700], [15, 212050], [16, 241250],
        ]);
    }

    private function seedMedidas(string $slugProducto, array $medidas): void
    {
        $producto = Producto::where('slug', $slugProducto)->first();

        foreach ($medidas as $orden => $medida) {
            Medida::create([
                'producto_id' => $producto->id,
                'diametro' => $medida[0],
                'capacidad' => $medida[1],
                'unidad_capacidad' => 'L',
                'orden' => $orden + 1,
            ]);
        }
    }
}