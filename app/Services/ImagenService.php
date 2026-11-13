<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class ImagenService
{
    public function guardar(UploadedFile $archivo, string $slug): string
    {
        $nombre = $slug . '-' . time() . '.' . $archivo->extension();
        $archivo->move(public_path('images'), $nombre);

        return $nombre;
    }

    public function eliminar(?string $nombre): void
    {
        if ($nombre && file_exists(public_path('images/' . $nombre))) {
            unlink(public_path('images/' . $nombre));
        }
    }
}
