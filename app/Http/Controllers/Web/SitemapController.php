<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Webinar;
use Illuminate\Support\Facades\Cache;

/**
 * Serves /sitemap.xml with the public pages of the main site in Arabic and English,
 * each entry linked to its other-language version via hreflang.
 */
class SitemapController extends Controller
{
    private const LOCALES = ['ar', 'en'];

    public function index()
    {
        $root = 'https://' . preg_replace('/^www\./i', '', request()->getHost());

        $xml = Cache::remember('sitemap_xml_' . md5($root), now()->addHours(6), function () use ($root) {
            return $this->build($root);
        });

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    private function build(string $root): string
    {
        // [path without locale prefix, lastmod (unix ts or null), priority]
        $entries = [
            ['', null, '1.0'],
            ['about', null, '0.9'],
            ['contact', null, '0.8'],
            ['content/content_development', null, '0.8'],
            ['content/edcuational-cunsulting', null, '0.8'],
            ['content/daleel-alistsharat', null, '0.7'],
            ['request-consulting', null, '0.6'],
            ['request-quotation', null, '0.6'],
            ['events', null, '0.6'],
            ['teacher', null, '0.5'],
        ];

        // Listing pages whose indexing is switched in Admin > Settings > SEO:
        // only listed while that switch allows indexing, so the sitemap never
        // contradicts a page's own robots tag.
        $seoControlled = [
            'classes' => ['classes', '0.8'],
            'cet-course/plan' => ['classes', '0.7'],
            'upcoming_courses' => ['upcoming_courses_lists', '0.6'],
            'blog' => ['blog', '0.7'],
        ];
        foreach ($seoControlled as $path => [$seoKey, $priority]) {
            if ($this->indexable($seoKey)) {
                $entries[] = [$path, null, $priority];
            }
        }

        $this->collect(function () {
            return \App\Models\Event::query()
                ->where('status', 1)
                ->whereNotNull('slug')
                ->get(['slug']);
        }, function ($event) use (&$entries) {
            $entries[] = ['event/' . $event->slug, null, '0.6'];
        });

        if ($this->indexable('course_show')) {
            $this->collect(function () {
                return Webinar::query()
                    ->where('status', 'active')
                    ->where('private', false)
                    ->where('branch_id', 1)
                    ->whereNotNull('slug')
                    ->get(['slug', 'updated_at']);
            }, function ($course) use (&$entries) {
                $entries[] = ['course/' . $course->slug, $this->timestamp($course->updated_at), '0.8'];
            });
        }

        if ($this->indexable('blog')) {
            $this->collect(function () {
                return Blog::withoutGlobalScopes()
                    ->where('status', 'publish')
                    ->where('branch_id', 1)
                    ->whereNotNull('slug')
                    ->get(['slug', 'updated_at']);
            }, function ($post) use (&$entries) {
                $entries[] = ['blog/' . $post->slug, $this->timestamp($post->updated_at), '0.6'];
            });
        }

        $this->collect(function () {
            return Page::query()
                ->where('status', 'publish')
                ->where('robot', true)
                ->whereNotNull('link')
                ->get(['link', 'created_at']);
        }, function ($page) use (&$entries) {
            $link = ltrim($page->link, '/');
            if ($link !== '' && !preg_match('#^https?://#i', $link)) {
                $entries[] = ['pages/' . $link, $this->timestamp($page->created_at), '0.5'];
            }
        });

        $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

        $seen = [];
        foreach ($entries as [$path, $lastmod, $priority]) {
            if (isset($seen[$path])) {
                continue;
            }
            $seen[$path] = true;

            $urls = [];
            foreach (self::LOCALES as $locale) {
                $urls[$locale] = $root . '/' . $locale . ($path !== '' ? '/' . $this->encodePath($path) : '');
            }

            foreach ($urls as $loc) {
                $out .= "  <url>\n";
                $out .= '    <loc>' . e($loc) . "</loc>\n";
                foreach ($urls as $altLocale => $altUrl) {
                    $out .= '    <xhtml:link rel="alternate" hreflang="' . $altLocale . '" href="' . e($altUrl) . "\"/>\n";
                }
                $out .= '    <xhtml:link rel="alternate" hreflang="x-default" href="' . e($urls['ar']) . "\"/>\n";
                if ($lastmod) {
                    $out .= '    <lastmod>' . date('Y-m-d', $lastmod) . "</lastmod>\n";
                }
                $out .= '    <priority>' . $priority . "</priority>\n";
                $out .= "  </url>\n";
            }
        }

        $out .= '</urlset>' . "\n";

        return $out;
    }

    /**
     * Runs a query and feeds each row to $add; a failing query (e.g. a missing column)
     * leaves that group out instead of breaking the whole sitemap.
     */
    private function collect(callable $query, callable $add): void
    {
        try {
            foreach ($query() as $row) {
                $add($row);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Whether Admin > Settings > SEO lets this page type be indexed. */
    private function indexable(string $seoKey): bool
    {
        try {
            return stripos(getPageRobot($seoKey), 'noindex') === false;
        } catch (\Throwable $e) {
            return true;
        }
    }

    private function timestamp($value): ?int
    {
        if (empty($value)) {
            return null;
        }

        return is_numeric($value) ? (int)$value : strtotime((string)$value);
    }

    private function encodePath(string $path): string
    {
        return implode('/', array_map('rawurlencode', explode('/', $path)));
    }
}
