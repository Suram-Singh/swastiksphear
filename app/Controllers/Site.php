<?php

namespace App\Controllers;

use Config\SiteData;

class Site extends BaseController
{
    /**
     * Renders the home page using SiteData configuration.
     */
    public function index(): string
    {
        $data = [
            'title' => SiteData::$siteName . ' - Best Speech & Hearing Clinic in Jaipur',
            'description' => 'Dr. Akash Kumar Verma is the best speech therapist and audiologist in Jaipur. Swastik Clinic provides advanced audiology, speech therapy, BERA, OAE, and digital hearing aids.',
            'contact' => SiteData::$contact,
            'socials' => SiteData::$socials,
            'sliders' => SiteData::$sliders,
            'about' => SiteData::$about,
            'testimonials' => SiteData::$testimonials,
            'services' => SiteData::$services,
            'menu' => SiteData::$menu,
            'active_slug' => '/'
        ];

        return view('index', $data);
    }

    /**
     * Renders a dynamic subpage.
     */
    public function page($slug = ''): \CodeIgniter\HTTP\ResponseInterface|string
    {
        // Normalize slug by stripping file extensions
        $slug = strtolower(trim($slug));
        $slug = str_replace(['.html', '.php', '.htm'], '', $slug);

        if (empty($slug)) {
            return redirect()->to(base_url());
        }

        // Check if page exists in SiteData config
        if (!isset(SiteData::$pages[$slug])) {
            // Check if it's a known redirect or common page, otherwise throw 404
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Page $slug not found.");
        }

        $pageConfig = SiteData::$pages[$slug];

        // Load static page content directly from SiteData configuration
        $content = $pageConfig['content'] ?? '';
        
        // Dynamically replace {base_url} placeholder with base_url()
        $content = str_replace('{base_url}', base_url(), $content);

        if (empty($content)) {
            $content = "<div class='alert alert-warning text-center my-5'>
                <h3>Content Temporarily Unavailable</h3>
                <p>We are currently updating this section. Please check back soon or contact us directly at " . SiteData::$contact['phone'] . ".</p>
            </div>";
        }

        $data = [
            'title' => $pageConfig['title'] ?? SiteData::$siteName,
            'description' => $pageConfig['description'] ?? '',
            'contact' => SiteData::$contact,
            'socials' => SiteData::$socials,
            'menu' => SiteData::$menu,
            'content' => $content,
            'page_title' => str_replace(['- Swastik Speech & Hearing Clinic', 'Swastik Speech & Hearing Clinic'], '', $pageConfig['title'] ?? $slug),
            'active_slug' => $slug,
            'related' => $this->getRelatedLinks($slug)
        ];

        if ($slug === 'contact-us') {
            return view('contact', $data);
        }

        if ($slug === 'services') {
            $data['services'] = SiteData::$services;
            return view('services', $data);
        }

        if ($slug === 'testimonials') {
            $data['testimonials'] = SiteData::$testimonials;
            return view('testimonials', $data);
        }

        if ($slug === 'why-choose-us') {
            return view('why_choose_us', $data);
        }

        if ($slug === 'vision-and-mission') {
            return view('vision_and_mission', $data);
        }

        return view('about', $data); // Using the about.html template adapted for layout
    }

    /**
     * Finds related subpage links inside the active menu section.
     */
    private function getRelatedLinks($currentSlug): array
    {
        foreach (SiteData::$menu as $item) {
            if (!empty($item['children'])) {
                $isChild = false;
                foreach ($item['children'] as $child) {
                    if ($child['slug'] === $currentSlug) {
                        $isChild = true;
                        break;
                    }
                }

                if ($isChild) {
                    return [
                        'category' => $item['title'],
                        'links' => $item['children']
                    ];
                }
            }
        }

        // Default fallback menu
        return [
            'category' => 'Clinic Info',
            'links' => [
                ['title' => 'About Consultant', 'slug' => 'about-consultant'],
                ['title' => 'Why Choose Us', 'slug' => 'why-choose-us'],
                ['title' => 'Vision & Mission', 'slug' => 'vision-and-mission'],
                ['title' => 'Clinic Gallery', 'slug' => 'gallery'],
                ['title' => 'All Services', 'slug' => 'services']
            ]
        ];
    }

    /**
     * Generates a dynamic XML sitemap.
     */
    public function sitemap(): \CodeIgniter\HTTP\Response
    {
        $urls = [
            [
                'loc' => base_url(),
                'changefreq' => 'daily',
                'priority' => '1.0'
            ]
        ];

        foreach (array_keys(SiteData::$pages) as $slug) {
            $priority = '0.8';
            if (in_array($slug, ['services', 'testimonials', 'contact-us', 'about-consultant'])) {
                $priority = '0.9';
            }
            $urls[] = [
                'loc' => base_url($slug),
                'changefreq' => 'weekly',
                'priority' => $priority
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $url) {
            $xml .= '<url>';
            $xml .= '<loc>' . esc($url['loc']) . '</loc>';
            $xml .= '<changefreq>' . esc($url['changefreq']) . '</changefreq>';
            $xml .= '<priority>' . esc($url['priority']) . '</priority>';
            $xml .= '</url>';
        }
        $xml .= '</urlset>';

        return $this->response
            ->setHeader('Content-Type', 'text/xml; charset=UTF-8')
            ->setBody($xml);
    }
}
