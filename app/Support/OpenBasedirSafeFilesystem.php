<?php

namespace App\Support;

use Illuminate\Filesystem\Filesystem;

/**
 * open_basedir açık Windows sunucularda, dosya adı olamayacak bir metin
 * (ör. satır içi Blade şablonu) için file_exists() uyarı üretir ve Laravel
 * bunu hataya çevirir. Uyarı bastırılır; sonuç yine "dosya yok" olur.
 */
class OpenBasedirSafeFilesystem extends Filesystem
{
    public function exists($path)
    {
        return @file_exists($path);
    }
}
