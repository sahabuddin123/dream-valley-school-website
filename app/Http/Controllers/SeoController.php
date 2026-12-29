<?php

namespace App\Http\Controllers;

use App\Models\CareerJob;
use App\Models\ClassRoutine;
use App\Models\Event;
use App\Models\Founder;
use App\Models\Gallery;
use App\Models\Notice;
use App\Models\Page;
use App\Models\Teacher;
use App\Services\MetaConversionsApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    /**
     * Dynamic XML Sitemap (/sitemap.xml)
     */
    public function sitemap()
    {
        $xml = Cache::remember('seo.sitemap.xml', 3600, function () {
            $settings = getSiteSettings();
            $base = rtrim($settings['seo_canonical_base'] ?? config('app.url', 'https://dreamvalleyschool.com'), '/');
            $now = now()->toAtomString();

            $urls = [];
            $add = function (string $path, ?string $lastmod = null, string $changefreq = 'weekly', string $priority = '0.7') use (&$urls, $base, $now) {
                $loc = $path === '/' ? $base . '/' : $base . '/' . ltrim($path, '/');
                $urls[$loc] = [
                    'loc' => $loc,
                    'lastmod' => $lastmod ?: $now,
                    'changefreq' => $changefreq,
                    'priority' => $priority,
                ];
            };

            // Core static public pages
            $add('/', $now, 'daily', '1.0');
            foreach ([
                ['/about', 'monthly', '0.8'],
                ['/history', 'monthly', '0.8'],
                ['/teachers', 'weekly', '0.8'],
                ['/staff', 'monthly', '0.7'],
                ['/students', 'monthly', '0.7'],
                ['/governing-body', 'monthly', '0.8'],
                ['/message-chairman', 'monthly', '0.8'],
                ['/message-principle', 'monthly', '0.8'],
                ['/class-routine', 'weekly', '0.8'],
                ['/result-school', 'monthly', '0.7'],
                ['/result-ssc', 'monthly', '0.7'],
                ['/calendar-school', 'monthly', '0.7'],
                ['/admission', 'weekly', '0.9'],
                ['/notice', 'daily', '0.9'],
                ['/events', 'weekly', '0.8'],
                ['/gallery', 'weekly', '0.8'],
                ['/career', 'weekly', '0.7'],
                ['/contact', 'monthly', '0.8'],
            ] as [$path, $freq, $prio]) {
                $add($path, $now, $freq, $prio);
            }

            // Dynamic published records
            foreach (Notice::whereNotNull('published_at')->orderByDesc('published_at')->get(['id', 'updated_at', 'published_at']) as $n) {
                $add('/notice-details/' . $n->id, optional($n->updated_at ?? $n->published_at)->toAtomString(), 'monthly', '0.7');
            }
            foreach (Event::where('isActive', 1)->orderByDesc('eventDate')->get(['id', 'updated_at']) as $e) {
                $add('/event-details/' . $e->id, optional($e->updated_at)->toAtomString(), 'monthly', '0.7');
            }
            foreach (Founder::where('isActive', 1)->orderBy('position')->get(['id', 'updated_at']) as $f) {
                $add('/message-founder/' . $f->id, optional($f->updated_at)->toAtomString(), 'monthly', '0.7');
            }
            foreach (Teacher::where('isActive', 1)->orderBy('position')->get(['id', 'updated_at']) as $t) {
                $add('/teacher/' . $t->id, optional($t->updated_at)->toAtomString(), 'monthly', '0.6');
            }
            foreach (Gallery::where('is_active', 1)->get(['id', 'updated_at']) as $g) {
                $add('/gallery-details/' . $g->id, optional($g->updated_at)->toAtomString(), 'monthly', '0.6');
            }
            foreach (CareerJob::where('is_active', 1)->get(['id', 'updated_at']) as $j) {
                $add('/career/' . $j->id, optional($j->updated_at)->toAtomString(), 'weekly', '0.7');
            }
            foreach (ClassRoutine::where('is_active', 1)->get(['id', 'updated_at']) as $r) {
                $add('/class-routine/' . $r->id, optional($r->updated_at)->toAtomString(), 'monthly', '0.6');
            }
            foreach (Page::where('is_active', 1)->whereNotNull('slug')->get(['slug', 'updated_at']) as $p) {
                $add('/page/' . $p->slug, optional($p->updated_at)->toAtomString(), 'monthly', '0.7');
            }

            $lines = [
                '<?xml version="1.0" encoding="UTF-8"?>',
                '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
            ];
            foreach ($urls as $u) {
                $lines[] = '  <url>';
                $lines[] = '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . '</loc>';
                $lines[] = '    <lastmod>' . htmlspecialchars($u['lastmod'], ENT_XML1, 'UTF-8') . '</lastmod>';
                $lines[] = '    <changefreq>' . $u['changefreq'] . '</changefreq>';
                $lines[] = '    <priority>' . $u['priority'] . '</priority>';
                $lines[] = '  </url>';
            }
            $lines[] = '</urlset>';

            return implode("\n", $lines) . "\n";
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * AI Search / GEO / AEO llms.txt endpoint (/llms.txt)
     */
    public function llms()
    {
        $settings = getSiteSettings();
        if (empty($settings['llms_txt_enabled'])) {
            abort(404);
        }

        $content = Cache::remember('seo.llms.txt', 3600, function () use ($settings) {
            $base = rtrim($settings['seo_canonical_base'] ?? 'https://dreamvalleyschool.com', '/');
            $lines = [];
            $lines[] = '# Dream Valley School (ড্রিম ভ্যালি স্কুল)';
            $lines[] = '';
            $lines[] = '> ' . trim(strip_tags((string) ($settings['llms_txt_summary'] ?? $settings['meta_description'] ?? '')));
            $lines[] = '';
            $lines[] = '## Official Identity & Location';
            $lines[] = '- **Official Name (English):** ' . ($settings['app_name_en'] ?: 'Dream Valley School');
            $lines[] = '- **Official Name (Bengali):** ' . ($settings['app_name_bn'] ?: 'ড্রিম ভ্যালি স্কুল');
            $lines[] = '- **Website:** ' . $base . '/';
            $lines[] = '- **Location:** ' . ($settings['geo_placename'] ?: 'Charbata, Subarnachar, Noakhali, Bangladesh');
            $lines[] = '- **Address (Bengali):** ' . ($settings['school_address'] ?: 'চরবাটা, সুবর্ণচর, নোয়াখালী');
            if (! empty($settings['geo_latitude']) && ! empty($settings['geo_longitude'])) {
                $lines[] = '- **Coordinates:** ' . $settings['geo_latitude'] . ', ' . $settings['geo_longitude'];
            }
            if (! empty($settings['school_founded'])) {
                $lines[] = '- **Founded:** ' . $settings['school_founded'];
            }
            if (! empty($settings['school_phone'])) {
                $lines[] = '- **Phone:** ' . $settings['school_phone'];
            }
            if (! empty($settings['school_mail'])) {
                $lines[] = '- **Email:** ' . $settings['school_mail'];
            }
            if (! empty($settings['school_opening_hours'])) {
                $lines[] = '- **Opening Hours:** ' . $settings['school_opening_hours'];
            }
            $lines[] = '';
            $lines[] = '## Key Pages';
            $lines[] = "- [Home]({$base}/)";
            $lines[] = "- [About & History]({$base}/about)";
            $lines[] = "- [Online Admission]({$base}/admission)";
            $lines[] = "- [Notice Board]({$base}/notice)";
            $lines[] = "- [Teachers Directory]({$base}/teachers)";
            $lines[] = "- [Governing Body & Leadership]({$base}/governing-body)";
            $lines[] = "- [Events]({$base}/events)";
            $lines[] = "- [Photo Gallery]({$base}/gallery)";
            $lines[] = "- [Class Routine]({$base}/class-routine)";
            $lines[] = "- [Academic Calendar]({$base}/calendar-school)";
            $lines[] = "- [Careers]({$base}/career)";
            $lines[] = "- [Contact Us]({$base}/contact)";
            $lines[] = "- [XML Sitemap]({$base}/sitemap.xml)";
            $lines[] = '';

            // Leadership
            $founders = Founder::where('isActive', 1)->orderBy('position')->get(['id', 'name', 'name_bn', 'designation']);
            if ($founders->isNotEmpty()) {
                $lines[] = '## Leadership & Founders';
                foreach ($founders as $f) {
                    $desig = trim(strip_tags((string) $f->designation));
                    $bn = $f->name_bn ? " ({$f->name_bn})" : '';
                    $lines[] = "- [{$f->name}{$bn}]({$base}/message-founder/{$f->id})" . ($desig ? " — {$desig}" : '');
                }
                $lines[] = '';
            }

            // Recent Notices
            $notices = Notice::whereNotNull('published_at')->orderByDesc('published_at')->take(10)->get(['id', 'title', 'published_at']);
            if ($notices->isNotEmpty()) {
                $lines[] = '## Recent Official Notices';
                foreach ($notices as $n) {
                    $dt = $n->published_at ? date('Y-m-d', strtotime((string) $n->published_at)) : '';
                    $lines[] = "- [{$n->title}]({$base}/notice-details/{$n->id})" . ($dt ? " ({$dt})" : '');
                }
                $lines[] = '';
            }

            // Recent Events
            $events = Event::where('isActive', 1)->orderByDesc('eventDate')->take(8)->get(['id', 'title', 'eventDate']);
            if ($events->isNotEmpty()) {
                $lines[] = '## Events & Activities';
                foreach ($events as $e) {
                    $dt = $e->eventDate ? date('Y-m-d', strtotime((string) $e->eventDate)) : '';
                    $lines[] = "- [{$e->title}]({$base}/event-details/{$e->id})" . ($dt ? " ({$dt})" : '');
                }
                $lines[] = '';
            }

            // AEO FAQs
            $faqs = getAeoFaqs();
            if (! empty($faqs)) {
                $lines[] = '## Frequently Asked Questions (AEO)';
                foreach ($faqs as $faq) {
                    $lines[] = '### ' . $faq['q'];
                    $lines[] = $faq['a'];
                    $lines[] = '';
                }
            }

            return implode("\n", $lines) . "\n";
        });

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * Async PageView deduplication beacon for Meta Conversions API (POST /api/meta/capi-pageview)
     */
    public function capiPageView(Request $request, MetaConversionsApiService $capi)
    {
        if (! $capi->isEnabled()) {
            return response()->json(['ok' => false, 'disabled' => true], 200);
        }

        $validated = $request->validate([
            'event_id' => 'required|string|max:100|regex:/^[a-zA-Z0-9_\-]+$/',
            'event_source_url' => 'nullable|url|max:1000',
        ]);

        $res = $capi->sendEvent(
            'PageView',
            $request,
            [],
            [],
            $validated['event_id'],
            $validated['event_source_url'] ?? $request->headers->get('referer')
        );

        return response()->json(['ok' => (bool) ($res['sent'] ?? false)]);
    }
}
