<?php
/**
 * Pages Controller
 * Handles static pages like about, services, contact
 */

require_once BASE_PATH . '/core/Controller.php';

class PagesController extends Controller {
    
    /**
     * About page
     */
    public function about() {
        $this->loadView('pages/about', [
            'title' => 'من نحن | ' . SITE_NAME,
            'metaDescription' => 'تعرف على منصة تطوير المواقع وخدماتنا الاحترافية'
        ]);
    }
    
    /**
     * Services page
     */
    public function services() {
        $this->loadView('pages/services', [
            'title' => 'الخدمات | ' . SITE_NAME,
            'metaDescription' => 'خدمات تطوير المواقع من المستوى المبتدئ حتى المتقدم'
        ]);
    }
    
    /**
     * Levels overview page
     */
    public function levels() {
        $this->loadView('pages/levels-overview', [
            'title' => 'المستويات التقنية | ' . SITE_NAME,
            'metaDescription' => 'استكشف المستويات التقنية المختلفة من المبتدئ حتى المتقدم'
        ]);
    }
    
    /**
     * Contact page
     */
    public function contact() {
        $this->loadView('pages/contact', [
            'title' => 'تواصل معنا | ' . SITE_NAME,
            'metaDescription' => 'تواصل معنا للحصول على خدمات تطوير المواقع'
        ]);
    }
}
