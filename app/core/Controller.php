<?php
namespace App\Core;

/**
 * Base Controller
 * Semua controller harus extend class ini
 */
class Controller
{
    /**
     * Load view file dengan data
     *
     * @param string $view   Path view relatif (misal: 'customer/beranda/index')
     * @param array  $data   Data yang dikirim ke view
     */
    protected function view(string $view, array $data = []): void
    {
        // Ekstrak data agar bisa diakses sebagai variabel di view
        extract($data);

        $viewFile = VIEW_PATH . '/' . $view . '.php';

        if (!file_exists($viewFile)) {
            if (APP_ENV === 'local') {
                die("View tidak ditemukan: {$viewFile}");
            } else {
                http_response_code(500);
                die('Terjadi kesalahan pada server.');
            }
        }

        require $viewFile;
    }

    /**
     * Redirect ke URL lain
     */
    protected function redirect(string $path): void
    {
        header('Location: ' . APP_URL . '/' . ltrim($path, '/'));
        exit;
    }

    /**
     * Kirim response JSON
     */
    protected function json(mixed $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Load model
     */
    protected function model(string $modelName): object
    {
        $modelFile = MODEL_PATH . '/' . $modelName . '.php';

        if (!file_exists($modelFile)) {
            die("Model tidak ditemukan: {$modelName}");
        }

        require_once $modelFile;
        $className = 'App\\Models\\' . $modelName;
        return new $className();
    }
}
