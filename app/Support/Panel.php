<?php

namespace App\Support;

/**
 * Pembantu untuk panel Super Admin dan Admin.
 *
 * Kedua peran memakai halaman yang sama, tetapi berada di prefix berbeda:
 *   - Super Admin : /super-admin  (nama route: super-admin.*)
 *   - Admin       : /admin        (nama route: admin.*)
 *
 * Gunakan Panel::route('crud.index', $resource) di view/controller agar tautan
 * selalu mengarah ke prefix yang sedang dipakai pengguna.
 */
class Panel
{
    /** Prefix panel yang sedang aktif: 'super-admin' atau 'admin'. */
    public static function prefix(): string
    {
        $nama = request()->route()?->getName() ?? '';

        if (str_starts_with($nama, 'super-admin.')) {
            return 'super-admin';
        }

        if (str_starts_with($nama, 'admin.')) {
            return 'admin';
        }

        return auth()->user()?->isSuperAdmin() ? 'super-admin' : 'admin';
    }

    /** Label peran untuk ditampilkan di sidebar dan header. */
    public static function label(): string
    {
        return self::prefix() === 'super-admin' ? 'Super Admin' : 'Admin';
    }

    /** URL route panel, mis. Panel::route('crud.index', 'guru'). */
    public static function route(string $name, mixed $parameters = []): string
    {
        return route(self::prefix() . '.' . $name, $parameters);
    }

    /** Nama route dashboard tujuan setelah login, sesuai peran pengguna. */
    public static function home($user): string
    {
        return match (true) {
            $user->hasRole('Super Admin') => 'super-admin.dashboard',
            $user->hasRole('Admin') => 'admin.dashboard',
            $user->hasRole('Guru Pengajar') => 'guru.dashboard',
            $user->hasRole('Kepala Sekolah') => 'kepala-sekolah.dashboard',
            $user->hasRole('Perwakilan Kelas') => 'kelas.dashboard',
            default => 'login',
        };
    }

    /**
     * Menu sidebar sesuai peran (urutan mengikuti desain).
     *
     * Tiap item: label, icon, url, keys (resource yang membuat item aktif),
     * route (nama route non-resource yang membuat item aktif).
     * Item resource otomatis disembunyikan bila peran tidak boleh melihatnya.
     *
     * @return array{utama: array<int, array>, lainnya: array<int, array>}
     */
    public static function menu(): array
    {
        $visible = CrudAccess::visible();
        $item = function (string $label, string $icon, string $key, array $keys = []) use ($visible) {
            if (! isset($visible[$key])) {
                return null;
            }

            return [
                'label' => $label,
                'icon' => $icon,
                'url' => self::route('crud.index', $key),
                'keys' => $keys ?: [$key],
                'route' => null,
            ];
        };
        $halaman = fn (string $label, string $icon, string $name) => [
            'label' => $label,
            'icon' => $icon,
            'url' => self::route($name),
            'keys' => [],
            'route' => $name,
        ];

        $dashboard = $halaman('Dashboard', 'dashboard', 'dashboard');

        if (self::prefix() === 'super-admin') {
            $utama = [
                $dashboard,
                $item('Akun pengguna', 'pengguna', 'pengguna'),
                $item('Data guru', 'guru', 'guru'),
                $item('Data siswa', 'siswa', 'siswa'),
                $item('Data kelas', 'kelas', 'kelas'),
                $item('Mata pelajaran', 'mata_pelajaran', 'mata_pelajaran'),
                $item('Jadwal pelajaran', 'jadwal_pelajaran', 'jadwal_pelajaran'),
                $item('Semua agenda', 'agenda', 'agenda'),
                $halaman('Impor Excel', 'impor', 'impor'),
                $halaman('Laporan', 'laporan', 'laporan'),
                $item('Tahun & semester', 'tahun_ajaran', 'tahun_ajaran'),
            ];

            $sudah = ['pengguna', 'guru', 'siswa', 'kelas', 'mata_pelajaran', 'jadwal_pelajaran', 'agenda', 'tahun_ajaran'];
            $icons = [
                'staf' => 'staf', 'kurikulum' => 'kurikulum', 'penugasan_perwakilan_kelas' => 'penugasan_perwakilan_kelas',
                'ketidakhadiran_guru' => 'ketidakhadiran_guru', 'presensi_siswa' => 'presensi_siswa',
                'kehadiran_guru' => 'kehadiran_guru', 'login_logs' => 'login_logs', 'riwayat_impor_ekspor' => 'riwayat_impor_ekspor',
            ];
            $lainnya = [];
            foreach ($visible as $key => $cfg) {
                if (! in_array($key, $sudah, true)) {
                    $lainnya[] = $item($cfg['title'], $icons[$key] ?? 'default', $key);
                }
            }
        } else {
            $utama = [
                $dashboard,
                $item('Data Master', 'pengguna', 'guru', ['guru', 'siswa', 'kelas', 'mata_pelajaran']),
                $item('Pemantauan guru', 'ketidakhadiran_guru', 'ketidakhadiran_guru', ['ketidakhadiran_guru', 'kehadiran_guru']),
                $item('Penyesuaian Jadwal', 'jadwal_pelajaran', 'jadwal_pelajaran'),
                $item('Pemantauan Agenda', 'agenda', 'agenda', ['agenda', 'presensi_siswa']),
                $halaman('Pusat Laporan', 'laporan', 'laporan'),
            ];
            $lainnya = [];
        }

        return [
            'utama' => array_values(array_filter($utama)),
            'lainnya' => array_values(array_filter($lainnya)),
        ];
    }

    /** Tab Data Master untuk Admin (key resource => judul). */
    public static function tabDataMaster(): array
    {
        return [
            'guru' => 'Data Guru',
            'siswa' => 'Data Siswa',
            'kelas' => 'Data Kelas',
            'mata_pelajaran' => 'Data Mata Pelajaran',
        ];
    }
}
