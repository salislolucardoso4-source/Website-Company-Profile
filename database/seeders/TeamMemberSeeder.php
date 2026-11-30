<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            [
                'name' => 'Eng. José Manuel da Silva',
                'department' => 'Executive Leadership',
                'role_en' => 'Chief Executive Officer & Principal Cloud Architect',
                'role_tet' => 'Xefe Ezekutivu & Arkitekto Cloud Prinsipál',
                'role_pt' => 'Diretor Executivo & Arquiteto Principal de Nuvem',
                'role_id' => 'Direktur Utama & Arsitek Cloud Utama',
                'bio_en' => 'Over 15 years leading digital transformation and mission-critical cloud deployments across Southeast Asia and the Pacific. AWS Solutions Architect Professional and TOGAF certified.',
                'bio_tet' => 'Esperiénsia tinan 15 liu lidera transformasaun dijitál no infraestrutura cloud iha Sudeste Aziátiku no Pasífiku. Sertifikadu AWS Solutions Architect Professional no TOGAF.',
                'bio_pt' => 'Mais de 15 anos a liderar a transformação digital e implementações críticas em nuvem no Sudeste Asiático e Pacífico. Certificado AWS Solutions Architect e TOGAF.',
                'bio_id' => 'Lebih dari 15 tahun memimpin transformasi digital enterprise di Asia Tenggara dan Pasifik. Tersertifikasi AWS Solutions Architect Professional dan TOGAF.',
                'photo_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=500&q=80',
                'email' => 'jose.silva@lolucloud.com',
                'linkedin_url' => 'https://linkedin.com',
                'github_url' => 'https://github.com',
                'twitter_url' => 'https://x.com',
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'name' => 'Eng. Maria Madalena Freitas, CISSP',
                'department' => 'Cybersecurity & SOC',
                'role_en' => 'Chief Information Security Officer (CISO) & Red Team Lead',
                'role_tet' => 'Diretora Seguransa Informasaun (CISO) & Xefe Red Team',
                'role_pt' => 'Diretora de Segurança da Informação (CISO) & Líder de Red Team',
                'role_id' => 'Direktur Keamanan Informasi (CISO) & Ketua Red Team',
                'bio_en' => 'Specialist in offensive cybersecurity, banking vulnerability assessments, threat intelligence, and ISO 27001 ISMS certification audits.',
                'bio_tet' => 'Espesialista iha seguransa ofensiva, avaliasaun vulnerabilidade bankária, intelijénsia ameasa, no auditoria ISO 27001.',
                'bio_pt' => 'Especialista em segurança cibernética ofensiva, avaliação de vulnerabilidades bancárias, inteligência contra ameaças e auditorias ISO 27001.',
                'bio_id' => 'Pakar keamanan siber ofensif, uji penetrasi sistem perbankan, intelijen ancaman siber, dan audit kepatuhan ISO 27001 ISMS.',
                'photo_url' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&q=80',
                'email' => 'maria.freitas@lolucloud.com',
                'linkedin_url' => 'https://linkedin.com',
                'github_url' => null,
                'twitter_url' => 'https://x.com',
                'sort_order' => 2,
                'is_published' => true,
            ],
            [
                'name' => 'Dr. Paulo Guterres, Ph.D.',
                'department' => 'Software Engineering',
                'role_en' => 'Head of Software Engineering & Distributed Systems',
                'role_tet' => 'Xefe Software Engineering & Distributed Systems',
                'role_pt' => 'Chefe de Engenharia de Software & Sistemas Distribuídos',
                'role_id' => 'Kepala Rekayasa Perangkat Lunak & Sistem Terdistribusi',
                'bio_en' => 'Expert in high-throughput microservices, government portal development, API ecosystems, and resilient multi-tenant SaaS architecture.',
                'bio_tet' => 'Espesialista iha microservices ho throughput aas, dezenvolvimentu portál governu, ekosistema API, no arkitetura SaaS multi-tenant.',
                'bio_pt' => 'Especialista em microsserviços de alto desempenho, portais governamentais, ecossistemas de API e arquiteturas SaaS multilocatárias resilientes.',
                'bio_id' => 'Pakar arsitektur microservices performa tinggi, portal layanan pemerintah, ekosistem API, dan SaaS multi-tenant.',
                'photo_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80',
                'email' => 'paulo.guterres@lolucloud.com',
                'linkedin_url' => 'https://linkedin.com',
                'github_url' => 'https://github.com',
                'twitter_url' => null,
                'sort_order' => 3,
                'is_published' => true,
            ],
            [
                'name' => 'Eng. Teresa Ximenes, CCNP',
                'department' => 'Cloud & Infrastructure',
                'role_en' => 'Lead Cloud & Network Infrastructure Engineer',
                'role_tet' => 'Engenheira Prinsipál Cloud & Infraestrutura Rede',
                'role_pt' => 'Engenheira Principal de Infraestrutura Cloud & Redes',
                'role_id' => 'Lead Engineer Infrastruktur Cloud & Jaringan Enterprise',
                'bio_en' => 'Oversees mission-critical Fortinet SD-WAN, Cisco enterprise routing, and Kubernetes cloud clusters with guaranteed 99.99% uptime SLA.',
                'bio_tet' => 'Jere rede Fortinet SD-WAN, Cisco enterprise, no cluster Kubernetes ho garantia disponibilidade 99.99% SLA.',
                'bio_pt' => 'Supervisiona infraestruturas de missão crítica Fortinet SD-WAN, Cisco e clusters Kubernetes com SLA de 99,99% garantido.',
                'bio_id' => 'Mengelola implementasi Fortinet SD-WAN, routing Cisco, dan cluster Kubernetes cloud dengan ketersediaan 99.99% SLA.',
                'photo_url' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=500&q=80',
                'email' => 'teresa.ximenes@lolucloud.com',
                'linkedin_url' => 'https://linkedin.com',
                'github_url' => null,
                'twitter_url' => 'https://x.com',
                'sort_order' => 4,
                'is_published' => true,
            ],
            [
                'name' => 'António Mendonça, MBA',
                'department' => 'Consulting & Advisory',
                'role_en' => 'Senior Enterprise Governance & Digital Strategy Consultant',
                'role_tet' => 'Konsultór Sénior Governansa Emprezariál & Estratéjia Dijitál',
                'role_pt' => 'Consultor Sénior de Governação Empresarial & Estratégia Digital',
                'role_id' => 'Konsultan Senior Tata Kelola TI & Transformasi Digital',
                'bio_en' => 'Advising ministries, national authorities, and financial institutions on COBIT 2019, ITIL 4, and enterprise cloud migration governance.',
                'bio_tet' => 'Akonseka ministériu no instituisaun finanseira sira kona-ba COBIT 2019, ITIL 4, no governansa migrasaun ba cloud.',
                'bio_pt' => 'Assessoria estratégica a ministérios e instituições financeiras em conformidade COBIT 2019, ITIL 4 e governação cloud.',
                'bio_id' => 'Memberikan konsultasi strategis kepada kementerian dan lembaga keuangan terkait COBIT 2019, ITIL 4, dan tata kelola cloud enterprise.',
                'photo_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=500&q=80',
                'email' => 'antonio.mendonca@lolucloud.com',
                'linkedin_url' => 'https://linkedin.com',
                'github_url' => null,
                'twitter_url' => null,
                'sort_order' => 5,
                'is_published' => true,
            ],
        ];

        foreach ($members as $memberData) {
            TeamMember::updateOrCreate(
                ['name' => $memberData['name']],
                $memberData
            );
        }
    }
}
