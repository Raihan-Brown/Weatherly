<?php

namespace App;

class Router {
    private array $routes = [];

    /**
     * Menambahkan route GET.
     * @param string $path Path URL
     * @param array $callback Array Class dan Method [ClassName::class, 'method']
     */
    public function get(string $path, array $callback): void { 
        $this->routes['GET'][$path] = $callback;
    }

    /**
     * Menambahkan route POST.
     * @param string $path Path URL
     * @param array $callback Array Class dan Method [ClassName::class, 'method']
     */
    public function post(string $path, array $callback): void {
        $this->routes['POST'][$path] = $callback;
    }

    /**
     * Menjalankan router berdasarkan request URL.
     */
    public function run(): void {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // --- LOGIKA BASE PATH (SAMA SEPERTI KODE LAMA) ---
        $basePath = str_replace($_SERVER['DOCUMENT_ROOT'], '', str_replace('\\', '/', realpath(__DIR__ . '/../public')));
        if (strpos($requestUri, $basePath) === 0) {
            $requestUri = substr($requestUri, strlen($basePath));
        }

        // Pastikan URI selalu dimulai dengan '/'
        if (empty($requestUri)) {
            $requestUri = '/';
        }

        // Cek apakah ada callback untuk route yang diminta
        if (isset($this->routes[$requestMethod][$requestUri])) {
            $callback = $this->routes[$requestMethod][$requestUri];
            
            // --- LOGIKA PEMANGGILAN CONTROLLER BARU ---
            if (is_array($callback) && count($callback) === 2) {
                // $callback = ['App\Controllers\AuthController', 'showLoginForm']
                $controllerClass = $callback[0];
                $method = $callback[1];
                
                if (class_exists($controllerClass) && method_exists($controllerClass, $method)) {
                    // 1. Buat instance (objek) dari Controller
                    $controllerInstance = new $controllerClass();
                    
                    // 2. Panggil metode yang diminta melalui instance objek
                    $controllerInstance->$method();
                    
                    return; // Hentikan eksekusi
                }
            } 
            
            // Jika callback adalah fungsi anonim (belum kita pakai, tapi jaga-jaga)
            // if (is_callable($callback)) {
            //     call_user_func($callback);
            //     return;
            // }

            // Jika callback tidak valid setelah diperiksa
            http_response_code(500);
            die("Error: Route callback tidak valid.");

        } else {
            // Jika tidak ada route, tampilkan 404
            http_response_code(404);
            require_once __DIR__ . '/Views/404.php'; 
        }
    }
}