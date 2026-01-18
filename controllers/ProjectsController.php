<?php
/**
 * Projects Controller
 * Handles project showcase pages
 */

require_once BASE_PATH . '/core/Controller.php';

class ProjectsController extends Controller {
    
    /**
     * Show project preview/info page
     */
    public function show($level, $projectSlug) {
        // Get all projects
        $allProjects = require BASE_PATH . '/config/projects.php';
        
        // Validate level
        $validLevels = ['beginner', 'intermediate', 'advanced'];
        if (!in_array($level, $validLevels)) {
            redirect('/');
            return;
        }
        
        // Get project info
        if (!isset($allProjects[$level][$projectSlug])) {
            redirect('/');
            return;
        }
        
        $project = $allProjects[$level][$projectSlug];
        $project['level'] = $level;
        $project['slug'] = $projectSlug;
        
        // Load project preview page
        $this->loadView('pages/project-preview', [
            'title' => $project['name'] . ' | ' . SITE_NAME,
            'metaDescription' => $project['description'],
            'project' => $project,
            'level' => $level,
            'projectSlug' => $projectSlug
        ]);
    }
}
