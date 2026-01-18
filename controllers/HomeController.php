<?php
/**
 * Home Controller
 * Handles main platform homepage
 */

require_once BASE_PATH . '/core/Controller.php';

class HomeController extends Controller {
    
    public function index() {
        // Get featured projects
        $allProjects = require BASE_PATH . '/config/projects.php';
        $featuredProjects = $this->getFeaturedProjects($allProjects);
        
        // Load view with layout
        $this->loadView('pages/home', [
            'title' => SITE_NAME,
            'metaDescription' => SITE_DESCRIPTION,
            'featuredProjects' => $featuredProjects
        ]);
    }
    
    /**
     * Get featured projects from different levels
     */
    private function getFeaturedProjects($allProjects) {
        $featured = [];
        
        // Add one from advanced (ecommerce)
        if (isset($allProjects['advanced']['ecommerce-demo'])) {
            $featured[] = array_merge(
                $allProjects['advanced']['ecommerce-demo'],
                [
                    'level' => 'advanced',
                    'slug' => 'ecommerce-demo',
                    'url' => '/project/advanced/ecommerce-demo'
                ]
            );
        }
        
        // Add one from advanced (dashboard)
        if (isset($allProjects['advanced']['admin-dashboard'])) {
            $featured[] = array_merge(
                $allProjects['advanced']['admin-dashboard'],
                [
                    'level' => 'advanced',
                    'slug' => 'admin-dashboard',
                    'url' => '/project/advanced/admin-dashboard'
                ]
            );
        }
        
        // Add one from intermediate
        if (isset($allProjects['intermediate']['corporate-website'])) {
            $featured[] = array_merge(
                $allProjects['intermediate']['corporate-website'],
                [
                    'level' => 'intermediate',
                    'slug' => 'corporate-website',
                    'url' => '/project/intermediate/corporate-website'
                ]
            );
        }
        
        return $featured;
    }
}
