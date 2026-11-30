<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Service;
use App\Models\Setting;
use App\Services\AuditLogService;
use App\Services\GoogleTranslationService;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function __construct(
        protected AuditLogService $auditLog,
        protected GoogleTranslationService $translationService
    ) {}

    /**
     * Display the Footer Management CRUD console.
     */
    public function index(Request $request)
    {
        // Seed default Column 2 (Core Capabilities) links if none exist yet
        if (MenuItem::where('location', 'footer_col2')->count() === 0) {
            $defaultCol2 = [
                ['title_en' => 'Kubernetes Cloud & Hosting', 'url' => '/services/cloud-infrastructure-managed-hosting', 'sort_order' => 1],
                ['title_en' => 'Offensive Penetration Testing', 'url' => '/services/cybersecurity-penetration-testing', 'sort_order' => 2],
                ['title_en' => 'Custom ERP & SaaS Engineering', 'url' => '/services/enterprise-software-development', 'sort_order' => 3],
                ['title_en' => 'Fortinet & Cisco SD-WAN', 'url' => '/services/enterprise-sdwan-network-engineering', 'sort_order' => 4],
                ['title_en' => 'IT Governance (COBIT & ISO)', 'url' => '/services/it-governance-digital-transformation-consulting', 'sort_order' => 5],
                ['title_en' => '24/7 Managed SOC Defense', 'url' => '/services/managed-soc-continuous-vulnerability-management', 'sort_order' => 6],
            ];
            foreach ($defaultCol2 as $item) {
                MenuItem::create([
                    'title_en'   => $item['title_en'],
                    'title_tet'  => $item['title_en'],
                    'title_pt'   => $item['title_en'],
                    'title_id'   => $item['title_en'],
                    'url'        => $item['url'],
                    'target'     => '_self',
                    'sort_order' => $item['sort_order'],
                    'is_active'  => true,
                    'location'   => 'footer_col2',
                ]);
            }
        }

        // Seed default Column 3 (Company) links if none exist yet
        if (MenuItem::where('location', 'footer_col3')->count() === 0) {
            $defaultCol3 = [
                ['title_en' => 'Home', 'url' => '/', 'sort_order' => 1],
                ['title_en' => 'About Startup', 'url' => '/about', 'sort_order' => 2],
                ['title_en' => 'All Services', 'url' => '/services', 'sort_order' => 3],
                ['title_en' => 'Case Studies', 'url' => '/portfolio', 'sort_order' => 4],
                ['title_en' => 'Team & Leadership', 'url' => '/team', 'sort_order' => 5],
                ['title_en' => 'Contact & Quotes', 'url' => '/contact', 'sort_order' => 6],
                ['title_en' => 'Admin Portal', 'url' => '/admin/login', 'sort_order' => 7],
            ];
            foreach ($defaultCol3 as $item) {
                MenuItem::create([
                    'title_en'   => $item['title_en'],
                    'title_tet'  => $item['title_en'],
                    'title_pt'   => $item['title_en'],
                    'title_id'   => $item['title_en'],
                    'url'        => $item['url'],
                    'target'     => $item['url'] === '/admin/login' ? '_blank' : '_self',
                    'sort_order' => $item['sort_order'],
                    'is_active'  => true,
                    'location'   => 'footer_col3',
                ]);
            }
        }

        $col2Links = MenuItem::where('location', 'footer_col2')->orderBy('sort_order', 'asc')->get();
        $col3Links = MenuItem::where('location', 'footer_col3')->orderBy('sort_order', 'asc')->get();

        // Footer Settings
        $settings = [
            // Col 1: Brand Profile
            'footer_col1_title'       => Setting::get('footer_col1_title', 'LOLUCLOUD TECH'),
            'footer_col1_desc'        => Setting::get('footer_col1_desc', 'Premier enterprise technology powerhouse providing mission-critical Software Development, Cybersecurity & Penetration Testing, and Hyper-Scalable Managed Cloud Hosting across Southeast Asia and the Pacific.'),
            'footer_col1_badge1'      => Setting::get('footer_col1_badge1', 'CS Networking Specialist'),
            'footer_col1_badge1_url'  => Setting::get('footer_col1_badge1_url', ''),
            'footer_col1_badge2'      => Setting::get('footer_col1_badge2', 'Salis IT Consulting'),
            'footer_col1_badge2_url'  => Setting::get('footer_col1_badge2_url', ''),

            // Col 2: Capabilities Header
            'footer_col2_title'       => Setting::get('footer_col2_title', 'CORE CAPABILITIES'),

            // Col 3: Company Header
            'footer_col3_title'       => Setting::get('footer_col3_title', 'COMPANY'),

            // Col 4: Contact & Office
            'footer_col4_title'       => Setting::get('footer_col4_title', 'HEADQUARTERS & CONTACT'),
            'company_address'         => Setting::get('company_address', '1321 Mane Mesac, Manleuana, Dili, Timor-Leste'),
            'company_email'           => Setting::get('company_email', 'info@lolucloud.tl'),
            'company_phone'           => Setting::get('company_phone', '+670 7502 5979'),
            'company_phone2'          => Setting::get('company_phone2', '+670 8784 3386'),
            'company_website'         => Setting::get('company_website', 'lolucloud.tl'),
            'company_website_url'     => Setting::get('company_website_url', 'https://lolucloud.tl/'),

            // Social links
            'social_facebook'         => Setting::get('social_facebook', 'https://facebook.com/lolucloud'),
            'social_instagram'        => Setting::get('social_instagram', 'https://instagram.com/lolucloud'),
            'social_youtube'          => Setting::get('social_youtube', 'https://youtube.com/@lolucloud'),
            'social_linkedin'         => Setting::get('social_linkedin', ''),

            // Bottom bar
            'footer_copyright'        => Setting::get('footer_copyright', '© ' . date('Y') . ' Lolucloud Technologies Alliance. All rights reserved.'),
            'footer_sla_text'         => Setting::get('footer_sla_text', 'ISO 27001 Ready • Tier-3 Cloud Architecture • 99.99% SLA Uptime'),
        ];

        return view('admin.footer.index', compact('settings', 'col2Links', 'col3Links'));
    }

    /**
     * Update Footer text, branding, and contact settings.
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'footer_col1_title'       => ['required', 'string', 'max:150'],
            'footer_col1_desc'        => ['required', 'string', 'max:1000'],
            'footer_col1_badge1'      => ['nullable', 'string', 'max:100'],
            'footer_col1_badge1_url'  => ['nullable', 'string', 'max:255'],
            'footer_col1_badge2'      => ['nullable', 'string', 'max:100'],
            'footer_col1_badge2_url'  => ['nullable', 'string', 'max:255'],
            'footer_col2_title'       => ['required', 'string', 'max:150'],
            'footer_col3_title'       => ['required', 'string', 'max:150'],
            'footer_col4_title'       => ['required', 'string', 'max:150'],
            'company_address'         => ['required', 'string', 'max:300'],
            'company_email'           => ['required', 'string', 'max:150'],
            'company_phone'           => ['required', 'string', 'max:100'],
            'company_phone2'          => ['nullable', 'string', 'max:100'],
            'company_website'         => ['nullable', 'string', 'max:100'],
            'company_website_url'     => ['nullable', 'string', 'max:255'],
            'social_facebook'         => ['nullable', 'string', 'max:255'],
            'social_instagram'        => ['nullable', 'string', 'max:255'],
            'social_youtube'          => ['nullable', 'string', 'max:255'],
            'social_linkedin'         => ['nullable', 'string', 'max:255'],
            'footer_copyright'        => ['required', 'string', 'max:300'],
            'footer_sla_text'         => ['nullable', 'string', 'max:300'],
        ]);

        foreach ($validated as $key => $val) {
            Setting::set($key, $val ?? '', 'footer');
        }

        $this->auditLog->log('update', 'footer', 'Updated footer content, branding & contact settings', Setting::class);

        return redirect()->route('admin.footer.index')->with('success', 'Footer content and configuration updated successfully!');
    }

    /**
     * Store a new link in a footer column.
     */
    public function storeLink(Request $request)
    {
        $validated = $request->validate([
            'title_en'   => ['required', 'string', 'max:150'],
            'title_id'   => ['nullable', 'string', 'max:150'],
            'url'        => ['required', 'string', 'max:255'],
            'location'   => ['required', 'in:footer_col2,footer_col3'],
            'target'     => ['nullable', 'in:_self,_blank'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $validated['target'] = $validated['target'] ?? '_self';
        $validated['sort_order'] = $validated['sort_order'] ?? (MenuItem::where('location', $validated['location'])->max('sort_order') + 1);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['title_id'] = $request->input('title_id') ?: $validated['title_en'];
        $validated['title_tet'] = $validated['title_en'];
        $validated['title_pt'] = $validated['title_en'];

        $item = MenuItem::create($validated);

        $this->auditLog->log('create', 'footer', "Added new footer link: '{$item->title_en}' to {$item->location}", MenuItem::class, $item->id);

        return redirect()->route('admin.footer.index')->with('success', "Link '{$item->title_en}' added successfully!");
    }

    /**
     * Update an existing link in a footer column.
     */
    public function updateLink(Request $request, int $id)
    {
        $item = MenuItem::findOrFail($id);

        $validated = $request->validate([
            'title_en'   => ['required', 'string', 'max:150'],
            'title_id'   => ['nullable', 'string', 'max:150'],
            'url'        => ['required', 'string', 'max:255'],
            'target'     => ['nullable', 'in:_self,_blank'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $item->title_en = $validated['title_en'];
        $item->title_id = $request->input('title_id') ?: $validated['title_en'];
        $item->url = $validated['url'];
        $item->target = $validated['target'] ?? '_self';
        $item->sort_order = $validated['sort_order'] ?? $item->sort_order;
        $item->is_active = $request->boolean('is_active', true);
        $item->save();

        $this->auditLog->log('update', 'footer', "Updated footer link: '{$item->title_en}'", MenuItem::class, $item->id);

        return redirect()->route('admin.footer.index')->with('success', "Link '{$item->title_en}' updated successfully!");
    }

    /**
     * Delete a link from a footer column.
     */
    public function destroyLink(int $id)
    {
        $item = MenuItem::findOrFail($id);
        $title = $item->title_en;
        $item->delete();

        $this->auditLog->log('delete', 'footer', "Deleted footer link: '{$title}'", MenuItem::class, $id);

        return redirect()->route('admin.footer.index')->with('success', "Link '{$title}' removed successfully!");
    }

    /**
     * Auto-sync Column 2 links from active services.
     */
    public function syncServices()
    {
        // Remove existing col2 links
        MenuItem::where('location', 'footer_col2')->delete();

        $services = Service::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        $order = 1;

        foreach ($services as $srv) {
            MenuItem::create([
                'title_en'   => $srv->trans('title'),
                'title_id'   => $srv->title_id ?: $srv->trans('title'),
                'title_tet'  => $srv->title_tet ?: $srv->trans('title'),
                'title_pt'   => $srv->title_pt ?: $srv->trans('title'),
                'url'        => '/services/' . $srv->slug,
                'target'     => '_self',
                'sort_order' => $order++,
                'is_active'  => true,
                'location'   => 'footer_col2',
            ]);
        }

        $this->auditLog->log('update', 'footer', "Auto-synced {$services->count()} active services to Footer Column 2", MenuItem::class);

        return redirect()->route('admin.footer.index')->with('success', "Synchronized {$services->count()} active services to Column 2!");
    }
}
