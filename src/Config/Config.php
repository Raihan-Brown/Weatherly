<?php

namespace App\Config;

class Config {
    
    /**
     * Muat variabel dari file .env ke environment PHP.
     *
     * @param string $path Path ke direktori yang berisi file .env
     */
    public static function load(string $path): void {
        $envFile = $path . '/.env';
        
        if (!file_exists($envFile)) {
            // Kita butuh .env
            die('File .env tidak ditemukan. Harap salin .env.example menjadi .env dan isi konfigurasinya.');
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            // Lewati baris komentar
            if (strpos(trim($line), '#') === 0) {
                continue;
            }

            // Pecah nama dan nilai
            if (strpos($line, '=') !== false) {
                list($name, $value) = explode('=', $line, 2);
                $name = trim($name);
                $value = trim($value);

                // Hapus tanda kutip jika ada (mis. "nilai" atau 'nilai')
                $value = trim($value, "'\"");

                putenv(sprintf('%s=%s', $name, $value));
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }
}