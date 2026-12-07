<?php
namespace App\Core;

/**
 * Router Sederhana
 * Mapping URL pattern ke Controller@method
 */
class Router
{
    private array $routes = [];

    /**
     * Daftarkan route GET
     */
    public function get(string $pattern, string $action): void
    {
        $this->addRoute('GET', $pattern, $action);
    }

    /**
     * Daftarkan route POST
     */
    public function post(string $pattern, string $action): void
    {
        $this->addRoute('POST', $pattern, $action);
    }

    /**
     * Tambahkan route ke daftar
     */
    private function addRoute(string $method, string $pattern, string $action): void
    {
        // Konversi pattern {param} ke regex named group
        $regex = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';

        $this->routes[] = [
            'method'  => $method,
            'pattern' => $regex,
            'action'  => $action,
        ];
    }

    /**
     * Dispatch URL ke controller yang sesuai
     */
    public function dispatch(string $url, string $method): void
    {
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['pattern'], $url, $matches)) {
                // Ambil hanya named parameters
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                // Parse action: Controller@method
                [$controllerName, $methodName] = explode('@', $route['action']);

                // Bangun full class name
                $controllerClass = 'App\\Controllers\\' . $controllerName;
                $parts           = explode('\\', $controllerName);
                $classFile       = array_pop($parts);
                $subDir          = strtolower(implode('/', $parts));
                $controllerFile  = CONTROLLER_PATH . '/' . ($subDir !== '' ? $subDir . '/' : '') . $classFile . '.php';

                if (!file_exists($controllerFile)) {
                    $this->abort(404, "Controller tidak ditemukan: {$controllerName}");
                    return;
                }

                require_once $controllerFile;

                if (!class_exists($controllerClass)) {
                    $this->abort(500, "Class tidak ditemukan: {$controllerClass}");
                    return;
                }

                $controller = new $controllerClass();

                if (!method_exists($controller, $methodName)) {
                    $this->abort(404, "Method tidak ditemukan: {$methodName}");
                    return;
                }

                // Panggil method dengan parameter
                call_user_func_array([$controller, $methodName], array_values($params));
                return;
            }
        }

        // Tidak ada route yang cocok
        $this->abort(404);
    }

    /**
     * Tampilkan halaman error
     */
    private function abort(int $code, string $message = ''): void
    {
        http_response_code($code);

        if ($code === 404) {
            echo '<!DOCTYPE html><html><head><title>404 - Halaman Tidak Ditemukan</title>';
            echo '<script src="https://cdn.tailwindcss.com"></script></head>';
            echo '<body class="bg-gray-100 flex items-center justify-center min-h-screen">';
            echo '<div class="text-center"><h1 class="text-6xl font-bold text-gray-300">404</h1>';
            echo '<p class="text-xl text-gray-600 mt-4">Halaman tidak ditemukan</p>';
            echo '<a href="' . APP_URL . '" class="mt-6 inline-block bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">Kembali ke Beranda</a>';
            echo '</div></body></html>';
        } else {
            if (APP_ENV === 'local' && $message) {
                echo "<h1>Error {$code}</h1><p>{$message}</p>";
            } else {
                echo "<h1>Error {$code}</h1><p>Terjadi kesalahan.</p>";
            }
        }
        exit;
    }
}
