<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MenuItem::truncate();

        // 1. Home (Main Menu)
        MenuItem::create([
            'parent_id'  => null,
            'title_en'   => 'Home',
            'title_tet'  => 'Varanda',
            'title_pt'   => 'Início',
            'title_id'   => 'Beranda',
            'url'        => '/',
            'target'     => '_self',
            'icon'       => 'bi bi-house-door',
            'sort_order' => 1,
            'is_active'  => true,
            'location'   => 'header',
        ]);

        // 2. About Startup (Main Menu)
        MenuItem::create([
            'parent_id'  => null,
            'title_en'   => 'About Startup',
            'title_tet'  => 'Kona-ba Ami',
            'title_pt'   => 'Sobre Nós',
            'title_id'   => 'Tentang Kami',
            'url'        => '/about',
            'target'     => '_self',
            'icon'       => 'bi bi-info-circle',
            'sort_order' => 2,
            'is_active'  => true,
            'location'   => 'header',
        ]);

        // 3. Services (Main Menu with Dropdown Submenu)
        $servicesMenu = MenuItem::create([
            'parent_id'  => null,
            'title_en'   => 'Services',
            'title_tet'  => 'Servisu Sira',
            'title_pt'   => 'Serviços',
            'title_id'   => 'Layanan',
            'url'        => '/services',
            'target'     => '_self',
            'icon'       => 'bi bi-cpu',
            'sort_order' => 3,
            'is_active'  => true,
            'location'   => 'header',
        ]);

        // Submenus under Services
        MenuItem::create([
            'parent_id'  => $servicesMenu->id,
            'title_en'   => 'All Services Overview',
            'title_tet'  => 'Servisu Hotu-hotu',
            'title_pt'   => 'Todos os Serviços',
            'title_id'   => 'Semua Layanan',
            'url'        => '/services',
            'target'     => '_self',
            'icon'       => 'bi bi-grid',
            'sort_order' => 1,
            'is_active'  => true,
            'location'   => 'header',
        ]);

        MenuItem::create([
            'parent_id'  => $servicesMenu->id,
            'title_en'   => 'Kubernetes Cloud & Hosting',
            'title_tet'  => 'Kubernetes Cloud & Hospedajen',
            'title_pt'   => 'Cloud Kubernetes e Hosting',
            'title_id'   => 'Kubernetes Cloud & Hosting',
            'url'        => '/services/cloud-infrastructure-managed-hosting',
            'target'     => '_self',
            'icon'       => 'bi bi-cloud-check',
            'sort_order' => 2,
            'is_active'  => true,
            'location'   => 'header',
        ]);

        MenuItem::create([
            'parent_id'  => $servicesMenu->id,
            'title_en'   => 'Offensive Penetration Testing',
            'title_tet'  => 'Teste Penatrasaun Seguransa',
            'title_pt'   => 'Testes de Intrusão & VAPT',
            'title_id'   => 'Offensive Penetration Testing',
            'url'        => '/services/cybersecurity-penetration-testing',
            'target'     => '_self',
            'icon'       => 'bi bi-shield-check',
            'sort_order' => 3,
            'is_active'  => true,
            'location'   => 'header',
        ]);

        MenuItem::create([
            'parent_id'  => $servicesMenu->id,
            'title_en'   => 'Enterprise Software Engineering',
            'title_tet'  => 'Dezenvolvimentu Software',
            'title_pt'   => 'Desenvolvimento de Software',
            'title_id'   => 'Pengembangan Software Enterprise',
            'url'        => '/services/enterprise-software-development',
            'target'     => '_self',
            'icon'       => 'bi bi-code-slash',
            'sort_order' => 4,
            'is_active'  => true,
            'location'   => 'header',
        ]);

        MenuItem::create([
            'parent_id'  => $servicesMenu->id,
            'title_en'   => 'Fortinet & Cisco SD-WAN',
            'title_tet'  => 'Rede Fortinet & Cisco SD-WAN',
            'title_pt'   => 'Engenharia de Redes SD-WAN',
            'title_id'   => 'Fortinet & Cisco SD-WAN',
            'url'        => '/services/enterprise-sdwan-network-engineering',
            'target'     => '_self',
            'icon'       => 'bi bi-hdd-network',
            'sort_order' => 5,
            'is_active'  => true,
            'location'   => 'header',
        ]);

        MenuItem::create([
            'parent_id'  => $servicesMenu->id,
            'title_en'   => '24/7 Managed SOC Defense',
            'title_tet'  => 'Monitorizasaun SOC 24/7',
            'title_pt'   => 'Defesa Contínua SOC 24/7',
            'title_id'   => '24/7 Managed SOC Defense',
            'url'        => '/services/managed-soc-continuous-vulnerability-management',
            'target'     => '_self',
            'icon'       => 'bi bi-activity',
            'sort_order' => 6,
            'is_active'  => true,
            'location'   => 'header',
        ]);

        // 4. Case Studies (Main Menu)
        MenuItem::create([
            'parent_id'  => null,
            'title_en'   => 'Case Studies',
            'title_tet'  => 'Estudu Kazu',
            'title_pt'   => 'Casos de Sucesso',
            'title_id'   => 'Studi Kasus',
            'url'        => '/portfolio',
            'target'     => '_self',
            'icon'       => 'bi bi-folder-check',
            'sort_order' => 4,
            'is_active'  => true,
            'location'   => 'header',
        ]);

        // 5. Team (Main Menu)
        MenuItem::create([
            'parent_id'  => null,
            'title_en'   => 'Team & Leadership',
            'title_tet'  => 'Ekipa & Lideransa',
            'title_pt'   => 'Equipa & Liderança',
            'title_id'   => 'Tim & Pimpinan',
            'url'        => '/team',
            'target'     => '_self',
            'icon'       => 'bi bi-people',
            'sort_order' => 5,
            'is_active'  => true,
            'location'   => 'header',
        ]);

        // 6. Company (Main Menu with Dropdown Submenu)
        $companyMenu = MenuItem::create([
            'parent_id'  => null,
            'title_en'   => 'Company',
            'title_tet'  => 'Kompañia',
            'title_pt'   => 'Empresa',
            'title_id'   => 'Perusahaan',
            'url'        => '#',
            'target'     => '_self',
            'icon'       => 'bi bi-buildings',
            'sort_order' => 6,
            'is_active'  => true,
            'location'   => 'header',
        ]);

        MenuItem::create([
            'parent_id'  => $companyMenu->id,
            'title_en'   => 'Clients & Partners',
            'title_tet'  => 'Kliente & Parseiru',
            'title_pt'   => 'Clientes & Parceiros',
            'title_id'   => 'Klien & Mitra',
            'url'        => '/#clients',
            'target'     => '_self',
            'icon'       => 'bi bi-patch-check',
            'sort_order' => 1,
            'is_active'  => true,
            'location'   => 'header',
        ]);

        MenuItem::create([
            'parent_id'  => $companyMenu->id,
            'title_en'   => 'Client Testimonials',
            'title_tet'  => 'Testemuña Kliente',
            'title_pt'   => 'Depoimentos de Clientes',
            'title_id'   => 'Testimoni Klien',
            'url'        => '/#testimonials',
            'target'     => '_self',
            'icon'       => 'bi bi-chat-quote',
            'sort_order' => 2,
            'is_active'  => true,
            'location'   => 'header',
        ]);

        // 7. Contact (Main Menu)
        MenuItem::create([
            'parent_id'  => null,
            'title_en'   => 'Contact & Quotes',
            'title_tet'  => 'Kontaktu & Pedidu',
            'title_pt'   => 'Contato & Orçamento',
            'title_id'   => 'Kontak & Konsultasi',
            'url'        => '/contact',
            'target'     => '_self',
            'icon'       => 'bi bi-envelope',
            'sort_order' => 7,
            'is_active'  => true,
            'location'   => 'header',
        ]);
    }
}
