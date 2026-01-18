<?php
/**
 * Levels Controller
 * Handles skill level pages (beginner, intermediate, advanced)
 */

require_once BASE_PATH . '/core/Controller.php';

class LevelsController extends Controller {
    
    /**
     * Show beginner level projects
     */
    public function beginner() {
        $this->showLevel('beginner', 'المستوى المبتدئ');
    }
    
    /**
     * Show intermediate level projects
     */
    public function intermediate() {
        $this->showLevel('intermediate', 'المستوى المتوسط');
    }
    
    /**
     * Show advanced level projects
     */
    public function advanced() {
        $this->showLevel('advanced', 'المستوى المتقدم');
    }
    
    /**
     * Show projects for a specific level
     */
    private function showLevel($level, $levelTitle) {
        // Get all projects
        $allProjects = require BASE_PATH . '/config/projects.php';
        
        // Get projects for this level
        $projects = [];
        if (isset($allProjects[$level])) {
            foreach ($allProjects[$level] as $slug => $project) {
                $projects[] = array_merge($project, [
                    'level' => $level,
                    'slug' => $slug,
                    'url' => "/project/{$level}/{$slug}"
                ]);
            }
        }
        
        // Load view
        $this->loadView('pages/level', [
            'title' => $levelTitle . ' | ' . SITE_NAME,
            'metaDescription' => 'مشاريع ' . $levelTitle,
            'level' => $level,
            'levelTitle' => $levelTitle,
            'projects' => $projects
        ]);
    }
}
