<?php
/**
 * Base Controller Class
 * Parent class for all controllers
 */

class Controller {
    
    /**
     * Load a view file
     */
    protected function view($viewPath, $data = []) {
        // Extract data array to variables
        extract($data);
        
        // Build view file path
        $viewFile = VIEWS_PATH . '/' . $viewPath . '.php';
        
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            die("View not found: {$viewPath}");
        }
    }
    
    /**
     * Load view with layout
     */
    protected function loadView($viewPath, $data = []) {
        // Extract data
        extract($data);
        
        // Load header
        require VIEWS_PATH . '/layouts/header.php';
        
        // Load main view
        $viewFile = VIEWS_PATH . '/' . $viewPath . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo "<p>View not found: {$viewPath}</p>";
        }
        
        // Load footer
        require VIEWS_PATH . '/layouts/footer.php';
    }
    
    /**
     * Load model
     */
    protected function model($model) {
        $modelFile = BASE_PATH . '/models/' . $model . '.php';
        
        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        }
        
        return null;
    }
    
    /**
     * Return JSON response
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    /**
     * Check if request is POST
     */
    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
    
    /**
     * Check if request is GET
     */
    protected function isGet() {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }
    
    /**
     * Check if request is Ajax
     */
    protected function isAjax() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * Get POST data
     */
    protected function post($key = null, $default = null) {
        if ($key === null) {
            return $_POST;
        }
        return $_POST[$key] ?? $default;
    }
    
    /**
     * Get GET data
     */
    protected function get($key = null, $default = null) {
        if ($key === null) {
            return $_GET;
        }
        return $_GET[$key] ?? $default;
    }
}
