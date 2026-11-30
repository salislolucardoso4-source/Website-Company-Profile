<?php

namespace Database\Seeders;

use App\Models\Notification;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $notifications = [
            [
                'title' => 'Sistem Diperbarui ke Lolucloud Core v2.4',
                'message' => 'Pembaruan keamanan kernel, integrasi multi-bahasa Tetum-Portugis, dan optimasi database caching berhasil dijalankan.',
                'type' => 'success',
                'icon' => 'bi-check-circle-fill',
                'action_url' => '/admin/audit-logs',
                'is_read' => false,
                'created_at' => now()->subHours(2),
            ],
            [
                'title' => 'Inquiry Masuk: Kementerian Transportasi & Komunikasi',
                'message' => 'Permintaan penawaran audit penetrasi keamanan siber dan implementasi Fortinet SD-WAN antar cabang.',
                'type' => 'info',
                'icon' => 'bi-envelope-fill',
                'action_url' => '/admin/messages',
                'is_read' => false,
                'created_at' => now()->subHours(5),
            ],
            [
                'title' => 'Peringatan Kapasitas Cluster Kubernetes Dili-01',
                'message' => 'Utilisasi memori cluster cloud mencapai 78%. Auto-scaling worker node baru diaktifkan secara otomatis.',
                'type' => 'warning',
                'icon' => 'bi-exclamation-triangle-fill',
                'action_url' => '/admin/services',
                'is_read' => false,
                'created_at' => now()->subDay(),
            ],
            [
                'title' => 'Backup Off-Site Selesai dengan Sukses',
                'message' => 'Snapshot database harian terenkripsi AES-256 telah disinkronkan ke datacenter disaster recovery tanpa kendala.',
                'type' => 'success',
                'icon' => 'bi-database-check',
                'action_url' => '/admin/settings',
                'is_read' => true,
                'read_at' => now()->subDays(2),
                'created_at' => now()->subDays(2),
            ],
        ];

        foreach ($notifications as $notif) {
            Notification::create($notif);
        }
    }
}
