<?php
/**
 * Router Class
 * Handles URL routing and request dispatching
 */

class Router {
    private $routes;
    
    public function __construct() {
        $this->routes = require BASE_PATH . '/config/routes.php';
    }
    
    /**
     * Route incoming request
     */
    public function route($url) {
        // Normalize URL
        $url = $this->normalizeUrl($url);
        
        // Check if exact route exists
        if (isset($this->routes[$url])) {
            $this->dispatch($this->routes[$url]);
            return;
        }
        
        // Try dynamic project route
        if (preg_match('#^project/([^/]+)/([^/]+)(?:/(.+))?$#', $url, $matches)) {
            $this->loadProject($matches[1], $matches[2], $matches[3] ?? '');
            return;
        }
        
        // 404 Not Found
        $this->show404();
    }
    
    /**
     * Dispatch to controller
     */
    private function dispatch($route) {
        $controller = $route['controller'];
        $method = $route['method'];
        $params = $route['params'] ?? [];
        
        // Build controller path
        $controllerFile = CONTROLLERS_PATH . "/{$controller}Controller.php";
        
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $controllerClass = "{$controller}Controller";
            
            if (class_exists($controllerClass)) {
                $controllerInstance = new $controllerClass();
                
                if (method_exists($controllerInstance, $method)) {
                    call_user_func_array([$controllerInstance, $method], $params);
                } else {
                    $this->show404();
                }
            } else {
                $this->show404();
            }
        } else {
            $this->show404();
        }
    }
    
    /**
     * Load internal project
     */
    private function loadProject($level, $project, $subpage = '') {
        $projectPath = PROJECTS_PATH . "/{$level}/{$project}/";
        
        // Validate path for security
        if (!$this->isValidPath($projectPath)) {
            $this->show404();
            return;
        }
        
        if (!is_dir($projectPath)) {
            $this->show404();
            return;
        }
        
        // Determine file to load
        $file = empty($subpage) ? 'index.php' : $subpage . '.php';
        $fullPath = $projectPath . $file;
        
        if (file_exists($fullPath)) {
            // Define project context
            define('PROJECT_ROOT', $projectPath);
            define('PROJECT_LEVEL', $level);
            define('PROJECT_NAME', $project);
            define('IS_PROJECT', true);
            
            // Include the project file
            require_once $fullPath;
        } else {
            $this->show404();
        }
    }
    
    /**
     * Validate path to prevent directory traversal
     */
    private function isValidPath($path) {
        $realPath = realpath($path);
        $basePath = realpath(PROJECTS_PATH);
        
        if ($realPath === false) {
            return false;
        }
        
        return strpos($realPath, $basePath) === 0;
    }
    
    /**
     * Normalize URL
     */
    private function normalizeUrl($url) {
        $url = trim($url, '/');
        $url = filter_var($url, FILTER_SANITIZE_URL);
        return $url;
    }
    
    /**
     * Show 404 page
     */
    private function show404() {
        http_response_code(404);
        
        $errorPage = VIEWS_PATH . '/errors/404.php';
        if (file_exists($errorPage)) {
            require $errorPage;
        } else {
            echo '<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - الصفحة غير موجودة</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 20px;
        }
        .error-container {
            max-width: 600px;
        }
        h1 {
            font-size: 120px;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        h2 {
            font-size: 32px;
            margin-bottom: 20px;
        }
        p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        a {
            display: inline-block;
            padding: 15px 40px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            transition: transform 0.3s;
        }
        a:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1>404</h1>
        <h2>الصفحة غير موجودة</h2>
        <p>عذراً، الصفحة التي تبحث عنها غير موجودة أو تم نقلها.</p>
        <a href="/">العودة للرئيسية</a>
    </div>
</body>
</html>';
        }
        exit;
    }
}
