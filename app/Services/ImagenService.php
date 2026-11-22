<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImagenService
{
    /**
     * Guarda el archivo en public/images garantizando la existencia del directorio.
     */
    public function guardar(UploadedFile $archivo, string $slug): string
    {
        $directorio = public_path('images');

        // Garantizar que la carpeta exista con permisos de lectura/escritura en Linux/Hostinger
        if (! is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }

        // Nombre único seguro: slug-timestamp-random.extension
        $extension = $archivo->extension() ?: $archivo->getClientOriginalExtension();
        $nombre = Str::slug($slug) . '-' . time() . '-' . Str::lower(Str::random(6)) . '.' . $extension;

        $archivo->move($directorio, $nombre);

        return $nombre;
    }

    /**
     * Elimina una imagen del servidor de forma segura evitando Path Traversal.
     */
    public function eliminar(?string $nombre): void
    {
        if (blank($nombre)) {
            return;
        }

        // Aislar estrictamente al nombre de archivo
        $archivoSeguro = basename($nombre);
        $rutaCompleta = public_path('images/' . $archivoSeguro);

        if (file_exists($rutaCompleta) && is_file($rutaCompleta)) {
            @unlink($rutaCompleta);
        }
    }
}