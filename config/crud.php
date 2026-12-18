<?php

use App\Models\Agenda;
use App\Models\Guru;
use App\Models\KehadiranGuru;
use App\Models\Kelas;
use App\Models\Kurikulum;
use App\Models\JadwalPelajaran;
use App\Models\KetidakhadiranGuru;
use App\Models\LoginLog;
use App\Models\MataPelajaran;
use App\Models\PenugasanPerwakilanKelas;
use App\Models\Pengguna;
use App\Models\Peran;
use App\Models\PresensiSiswa;
use App\Models\RiwayatImporEkspor;
use App\Models\Siswa;
use App\Models\Staf;
use App\Models\TahunAjaran;

/*
|--------------------------------------------------------------------------
| Definisi CRUD panel admin (Super Admin & Admin)
|--------------------------------------------------------------------------
| Setiap entri otomatis mendapat halaman daftar, tambah, ubah, dan hapus.
| Tipe field: text, email, password, number, date, time, textarea,
|             select, checkbox, checkboxes, file.
*/

$hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

return [

    // ---------------------------------------------------------- AKUN & AKSES
    'pengguna' => [
        'title' => 'Pengguna',
        'group' => 'Akun & Akses',
        'model' => Pengguna::class,
        // Akun pengguna hanya boleh diimpor, tidak diekspor.
        'no_export' => true,
        // Akun berperan ini dibuat lewat seeder (database/seeders), bukan lewat
        // form tambah maupun impor. Peran tersebut juga tidak bisa dipilih di form.
        'protected_roles' => ['Super Admin', 'Admin', 'Kepala Sekolah'],
        'import' => [
            'key' => ['email'],
            // Tiap akun baru di-hash (bcrypt), jadi jumlah baris dibatasi lebih kecil.
            'max_rows' => 300,
            'columns' => [
                ['header' => 'Nama Lengkap', 'field' => 'nama_lengkap'],
                ['header' => 'Email', 'field' => 'email', 'required' => true, 'hint' => 'Dipakai untuk login. Unik; jika email sudah ada, akun tersebut diperbarui.'],
                ['header' => 'NIP', 'field' => 'nip', 'required' => false, 'hint' => 'Opsional. Unik.'],
                ['header' => 'Password', 'field' => 'password', 'required' => false, 'hint' => 'Wajib untuk akun baru (minimal 8 karakter). Kosongkan jika tidak ingin mengganti password akun lama.'],
                ['header' => 'Peran', 'field' => 'peran', 'type' => 'roles', 'required' => true, 'hint' => 'Contoh: Guru Pengajar atau Perwakilan Kelas. Beberapa peran dipisah koma. Peran Super Admin, Admin, dan Kepala Sekolah tidak dapat diimpor (dibuat lewat seeder).'],
                ['header' => 'Aktif', 'field' => 'status_aktif', 'type' => 'bool', 'hint' => 'Ya atau Tidak.'],
            ],
        ],
        'with' => ['peran'],
        'search' => ['nama_lengkap', 'email', 'nip'],
        'order' => [['nama_lengkap', 'asc']],
        'columns' => [
            ['key' => 'nama_lengkap', 'label' => 'Nama Lengkap'],
            ['key' => 'email', 'label' => 'Email'],
            ['key' => 'nip', 'label' => 'NIP'],
            ['key' => 'peran.*.nama_peran', 'label' => 'Peran', 'type' => 'list'],
            ['key' => 'status_aktif', 'label' => 'Status', 'type' => 'bool'],
        ],
        'fields' => [
            'nama_lengkap' => ['label' => 'Nama Lengkap', 'type' => 'text', 'rules' => 'required|string|max:120'],
            'email' => ['label' => 'Email (untuk login)', 'type' => 'email', 'rules' => 'required|email|max:150', 'unique' => true],
            'nip' => ['label' => 'NIP', 'type' => 'text', 'rules' => 'nullable|string|max:40', 'unique' => true, 'hint' => 'Opsional.'],
            'password' => [
                'label' => 'Password', 'type' => 'password', 'rules' => 'string|min:8|max:255',
                'required_on_create' => true, 'hint' => 'Minimal 8 karakter. Kosongkan saat ubah data jika tidak ingin mengganti password.',
            ],
            'peran' => [
                'label' => 'Peran', 'type' => 'checkboxes', 'virtual' => true,
                'relation' => 'peran', 'relation_key' => 'id_peran',
                'rules' => 'nullable|array', 'item_rules' => 'integer|exists:peran,id_peran',
                'options' => ['model' => Peran::class, 'label' => 'nama_peran', 'exclude' => ['Super Admin', 'Admin', 'Kepala Sekolah']],
                'hint' => 'Akun Super Admin, Admin, dan Kepala Sekolah dibuat lewat seeder, tidak dapat ditambahkan di sini.',
            ],
            'status_aktif' => ['label' => 'Akun aktif', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
        ],
    ],

    // ----------------------------------------------------------- DATA MASTER
    'guru' => [
        'title' => 'Guru',
        'admin_access' => true,
        'admin_write' => true,
        'group' => 'Data Master',
        'model' => Guru::class,
        'import' => [
            'key' => ['nip'],
            'columns' => [
                ['header' => 'NIP', 'field' => 'nip', 'hint' => 'Opsional. Jika NIP sudah ada, data guru tersebut diperbarui.'],
                ['header' => 'Nama Guru', 'field' => 'nama_guru'],
                ['header' => 'Aktif', 'field' => 'status_aktif', 'type' => 'bool', 'hint' => 'Ya atau Tidak.'],
            ],
        ],
        'with' => ['pengguna'],
        'search' => ['nama_guru', 'nip', 'pengguna.email'],
        'order' => [['nama_guru', 'asc']],
        'columns' => [
            ['key' => 'nip', 'label' => 'NIP'],
            ['key' => 'nama_guru', 'label' => 'Nama Guru'],
            ['key' => 'pengguna.email', 'label' => 'Akun'],
            ['key' => 'status_aktif', 'label' => 'Status', 'type' => 'bool'],
        ],
        'fields' => [
            'nip' => ['label' => 'NIP', 'type' => 'text', 'rules' => 'nullable|string|max:40', 'unique' => true],
            'nama_guru' => ['label' => 'Nama Guru', 'type' => 'text', 'rules' => 'required|string|max:120'],
            'id_pengguna' => [
                'label' => 'Akun Pengguna', 'type' => 'select', 'rules' => 'nullable|exists:pengguna,id_pengguna',
                'unique' => true, 'options' => ['model' => Pengguna::class, 'label' => ['nama_lengkap', 'email']],
                'hint' => 'Opsional. Satu akun hanya boleh terhubung ke satu guru.',
            ],
            'status_aktif' => ['label' => 'Aktif', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
        ],
    ],

    'staf' => [
        'title' => 'Staf',
        'group' => 'Data Master',
        'model' => Staf::class,
        'import' => [
            'key' => ['nomor_identitas'],
            'columns' => [
                ['header' => 'Nomor Identitas', 'field' => 'nomor_identitas', 'hint' => 'Opsional. Jika sudah ada, data staf tersebut diperbarui.'],
                ['header' => 'Nama Staf', 'field' => 'nama_staf'],
                ['header' => 'Jabatan', 'field' => 'jabatan'],
                ['header' => 'Aktif', 'field' => 'status_aktif', 'type' => 'bool', 'hint' => 'Ya atau Tidak.'],
            ],
        ],
        'with' => ['pengguna'],
        'search' => ['nama_staf', 'nomor_identitas', 'jabatan'],
        'order' => [['nama_staf', 'asc']],
        'columns' => [
            ['key' => 'nomor_identitas', 'label' => 'No. Identitas'],
            ['key' => 'nama_staf', 'label' => 'Nama Staf'],
            ['key' => 'jabatan', 'label' => 'Jabatan'],
            ['key' => 'pengguna.email', 'label' => 'Akun'],
            ['key' => 'status_aktif', 'label' => 'Status', 'type' => 'bool'],
        ],
        'fields' => [
            'nomor_identitas' => ['label' => 'Nomor Identitas', 'type' => 'text', 'rules' => 'nullable|string|max:40', 'unique' => true],
            'nama_staf' => ['label' => 'Nama Staf', 'type' => 'text', 'rules' => 'required|string|max:120'],
            'jabatan' => ['label' => 'Jabatan', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
            'id_pengguna' => [
                'label' => 'Akun Pengguna', 'type' => 'select', 'rules' => 'nullable|exists:pengguna,id_pengguna',
                'unique' => true, 'options' => ['model' => Pengguna::class, 'label' => ['nama_lengkap', 'email']],
            ],
            'status_aktif' => ['label' => 'Aktif', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
        ],
    ],

    'kurikulum' => [
        'title' => 'Kurikulum',
        'group' => 'Data Master',
        'model' => Kurikulum::class,
        'import' => [
            'key' => ['kode_kurikulum'],
            'columns' => [
                ['header' => 'Kode Kurikulum', 'field' => 'kode_kurikulum', 'hint' => 'Unik. Jika sudah ada, data diperbarui.'],
                ['header' => 'Nama Kurikulum', 'field' => 'nama_kurikulum'],
                ['header' => 'Keterangan', 'field' => 'keterangan'],
                ['header' => 'Aktif', 'field' => 'status_aktif', 'type' => 'bool', 'hint' => 'Ya atau Tidak.'],
            ],
        ],
        'search' => ['kode_kurikulum', 'nama_kurikulum'],
        'order' => [['nama_kurikulum', 'asc']],
        'columns' => [
            ['key' => 'kode_kurikulum', 'label' => 'Kode'],
            ['key' => 'nama_kurikulum', 'label' => 'Nama Kurikulum'],
            ['key' => 'status_aktif', 'label' => 'Status', 'type' => 'bool'],
        ],
        'fields' => [
            'kode_kurikulum' => ['label' => 'Kode Kurikulum', 'type' => 'text', 'rules' => 'required|string|max:30', 'unique' => true],
            'nama_kurikulum' => ['label' => 'Nama Kurikulum', 'type' => 'text', 'rules' => 'required|string|max:120'],
            'keterangan' => ['label' => 'Keterangan', 'type' => 'textarea', 'rules' => 'nullable|string'],
            'status_aktif' => ['label' => 'Aktif', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
        ],
    ],

    'tahun_ajaran' => [
        'title' => 'Tahun Ajaran',
        'group' => 'Data Master',
        'model' => TahunAjaran::class,
        'import' => [
            'key' => ['nama_tahun_ajaran', 'semester'],
            'columns' => [
                ['header' => 'Tahun Ajaran', 'field' => 'nama_tahun_ajaran', 'hint' => 'Contoh: 2026/2027.'],
                ['header' => 'Semester', 'field' => 'semester', 'case' => 'title', 'hint' => 'Ganjil atau Genap.'],
                ['header' => 'Tanggal Mulai', 'field' => 'tanggal_mulai', 'type' => 'date'],
                ['header' => 'Tanggal Selesai', 'field' => 'tanggal_selesai', 'type' => 'date'],
                ['header' => 'Aktif', 'field' => 'status_aktif', 'type' => 'bool', 'hint' => 'Ya atau Tidak. Kosong = Tidak.'],
            ],
        ],
        'search' => ['nama_tahun_ajaran'],
        'order' => [['tanggal_mulai', 'desc']],
        'columns' => [
            ['key' => 'nama_tahun_ajaran', 'label' => 'Tahun Ajaran'],
            ['key' => 'semester', 'label' => 'Semester'],
            ['key' => 'tanggal_mulai', 'label' => 'Mulai', 'type' => 'date'],
            ['key' => 'tanggal_selesai', 'label' => 'Selesai', 'type' => 'date'],
            ['key' => 'status_aktif', 'label' => 'Status', 'type' => 'bool'],
        ],
        'fields' => [
            'nama_tahun_ajaran' => ['label' => 'Tahun Ajaran', 'type' => 'text', 'rules' => 'required|string|max:20', 'hint' => 'Contoh: 2026/2027'],
            'semester' => ['label' => 'Semester', 'type' => 'select', 'rules' => 'required|in:Ganjil,Genap', 'options' => ['Ganjil', 'Genap']],
            'tanggal_mulai' => ['label' => 'Tanggal Mulai', 'type' => 'date', 'rules' => 'required|date'],
            'tanggal_selesai' => ['label' => 'Tanggal Selesai', 'type' => 'date', 'rules' => 'required|date|after_or_equal:tanggal_mulai'],
            'status_aktif' => ['label' => 'Tahun ajaran aktif', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => false],
        ],
    ],

    'kelas' => [
        'title' => 'Kelas',
        'admin_access' => true,
        'admin_write' => true,
        'group' => 'Data Master',
        'model' => Kelas::class,
        'import' => [
            'key' => ['kode_kelas'],
            'columns' => [
                ['header' => 'Kode Kelas', 'field' => 'kode_kelas', 'hint' => 'Unik. Jika sudah ada, data diperbarui.'],
                ['header' => 'Nama Kelas', 'field' => 'nama_kelas'],
                ['header' => 'Tingkat', 'field' => 'tingkat', 'hint' => 'Contoh: X, XI, XII.'],
                ['header' => 'Aktif', 'field' => 'status_aktif', 'type' => 'bool', 'hint' => 'Ya atau Tidak.'],
            ],
        ],
        'search' => ['kode_kelas', 'nama_kelas', 'tingkat'],
        'order' => [['tingkat', 'asc'], ['nama_kelas', 'asc']],
        'columns' => [
            ['key' => 'kode_kelas', 'label' => 'Kode'],
            ['key' => 'nama_kelas', 'label' => 'Nama Kelas'],
            ['key' => 'tingkat', 'label' => 'Tingkat'],
            ['key' => 'status_aktif', 'label' => 'Status', 'type' => 'bool'],
        ],
        'fields' => [
            'kode_kelas' => ['label' => 'Kode Kelas', 'type' => 'text', 'rules' => 'required|string|max:30', 'unique' => true],
            'nama_kelas' => ['label' => 'Nama Kelas', 'type' => 'text', 'rules' => 'required|string|max:80'],
            'tingkat' => ['label' => 'Tingkat', 'type' => 'text', 'rules' => 'required|string|max:20', 'hint' => 'Contoh: X, XI, XII'],
            'status_aktif' => ['label' => 'Aktif', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
        ],
    ],

    'siswa' => [
        'title' => 'Siswa',
        'admin_access' => true,
        'admin_write' => true,
        'group' => 'Data Master',
        'model' => Siswa::class,
        'import' => [
            'key' => ['nis'],
            'columns' => [
                ['header' => 'NIS', 'field' => 'nis', 'hint' => 'Unik. Jika sudah ada, data siswa diperbarui.'],
                ['header' => 'NISN', 'field' => 'nisn', 'required' => false, 'hint' => 'Opsional. 10 digit, unik.'],
                ['header' => 'Nama Siswa', 'field' => 'nama_siswa'],
                ['header' => 'Kode Kelas', 'field' => 'id_kelas', 'lookup' => ['model' => Kelas::class, 'by' => 'kode_kelas'], 'hint' => 'Harus sudah ada di data Kelas.'],
                ['header' => 'Aktif', 'field' => 'status_aktif', 'type' => 'bool', 'hint' => 'Ya atau Tidak.'],
            ],
        ],
        'with' => ['kelas'],
        'search' => ['nis', 'nisn', 'nama_siswa', 'kelas.nama_kelas'],
        'order' => [['nama_siswa', 'asc']],
        'columns' => [
            ['key' => 'nis', 'label' => 'NIS'],
            ['key' => 'nisn', 'label' => 'NISN'],
            ['key' => 'nama_siswa', 'label' => 'Nama Siswa'],
            ['key' => 'kelas.nama_kelas', 'label' => 'Kelas'],
            ['key' => 'status_aktif', 'label' => 'Status', 'type' => 'bool'],
        ],
        'fields' => [
            'nis' => ['label' => 'NIS', 'type' => 'text', 'rules' => 'required|string|max:40', 'unique' => true],
            'nisn' => ['label' => 'NISN', 'type' => 'text', 'rules' => 'nullable|digits:10', 'unique' => true, 'hint' => 'Opsional. 10 digit angka.'],
            'nama_siswa' => ['label' => 'Nama Siswa', 'type' => 'text', 'rules' => 'required|string|max:120'],
            'id_kelas' => ['label' => 'Kelas', 'type' => 'select', 'rules' => 'required|exists:kelas,id_kelas', 'options' => ['model' => Kelas::class, 'label' => 'nama_kelas']],
            'id_pengguna' => [
                'label' => 'Akun Pengguna', 'type' => 'select', 'rules' => 'nullable|exists:pengguna,id_pengguna',
                'unique' => true, 'options' => ['model' => Pengguna::class, 'label' => ['nama_lengkap', 'email']],
            ],
            'status_aktif' => ['label' => 'Aktif', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
        ],
    ],

    'penugasan_perwakilan_kelas' => [
        'title' => 'Perwakilan Kelas',
        'group' => 'Data Master',
        'model' => PenugasanPerwakilanKelas::class,
        'with' => ['kelas', 'siswa'],
        'search' => ['kelas.nama_kelas', 'siswa.nama_siswa'],
        'order' => [['berlaku_mulai', 'desc']],
        'columns' => [
            ['key' => 'kelas.nama_kelas', 'label' => 'Kelas'],
            ['key' => 'siswa.nama_siswa', 'label' => 'Siswa'],
            ['key' => 'berlaku_mulai', 'label' => 'Berlaku Mulai', 'type' => 'date'],
            ['key' => 'berlaku_sampai', 'label' => 'Berlaku Sampai', 'type' => 'date'],
        ],
        'fields' => [
            'id_kelas' => ['label' => 'Kelas', 'type' => 'select', 'rules' => 'required|exists:kelas,id_kelas', 'options' => ['model' => Kelas::class, 'label' => 'nama_kelas']],
            'id_siswa' => ['label' => 'Siswa', 'type' => 'select', 'rules' => 'required|exists:siswa,id_siswa', 'options' => ['model' => Siswa::class, 'label' => ['nis', 'nama_siswa']], 'hint' => 'Siswa harus terdaftar pada kelas yang dipilih.'],
            'berlaku_mulai' => ['label' => 'Berlaku Mulai', 'type' => 'date', 'rules' => 'required|date'],
            'berlaku_sampai' => ['label' => 'Berlaku Sampai', 'type' => 'date', 'rules' => 'nullable|date|after_or_equal:berlaku_mulai', 'hint' => 'Kosongkan jika masih berlaku.'],
        ],
    ],

    'mata_pelajaran' => [
        'title' => 'Mata Pelajaran',
        'admin_access' => true,
        'admin_write' => true,
        'group' => 'Data Master',
        'model' => MataPelajaran::class,
        'import' => [
            'key' => ['kode_mapel'],
            'columns' => [
                ['header' => 'Kode Mapel', 'field' => 'kode_mapel', 'hint' => 'Unik. Jika sudah ada, data diperbarui.'],
                ['header' => 'Nama Mata Pelajaran', 'field' => 'nama_mapel'],
                ['header' => 'Kode Kurikulum', 'field' => 'id_kurikulum', 'lookup' => ['model' => Kurikulum::class, 'by' => 'kode_kurikulum'], 'hint' => 'Opsional. Harus sudah ada di data Kurikulum.'],
                ['header' => 'Aktif', 'field' => 'status_aktif', 'type' => 'bool', 'hint' => 'Ya atau Tidak.'],
            ],
        ],
        'with' => ['kurikulum'],
        'search' => ['kode_mapel', 'nama_mapel'],
        'order' => [['nama_mapel', 'asc']],
        'columns' => [
            ['key' => 'kode_mapel', 'label' => 'Kode'],
            ['key' => 'nama_mapel', 'label' => 'Mata Pelajaran'],
            ['key' => 'kurikulum.nama_kurikulum', 'label' => 'Kurikulum'],
            ['key' => 'status_aktif', 'label' => 'Status', 'type' => 'bool'],
        ],
        'fields' => [
            'kode_mapel' => ['label' => 'Kode Mapel', 'type' => 'text', 'rules' => 'required|string|max:30', 'unique' => true],
            'nama_mapel' => ['label' => 'Nama Mata Pelajaran', 'type' => 'text', 'rules' => 'required|string|max:120'],
            'id_kurikulum' => ['label' => 'Kurikulum', 'type' => 'select', 'rules' => 'nullable|exists:kurikulum,id_kurikulum', 'options' => ['model' => Kurikulum::class, 'label' => 'nama_kurikulum']],
            'status_aktif' => ['label' => 'Aktif', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
        ],
    ],

    // ---------------------------------------------------------------- JADWAL
    'jadwal_pelajaran' => [
        'title' => 'Jadwal Pelajaran',
        'admin_write' => true,
        'admin_access' => true,
        'group' => 'Jadwal & Kehadiran Guru',
        'model' => JadwalPelajaran::class,
        'import' => [
            'columns' => [
                ['header' => 'Tahun Ajaran', 'field' => 'id_tahun_ajaran', 'lookup' => ['model' => TahunAjaran::class, 'by' => ['nama_tahun_ajaran', 'semester']], 'hint' => 'Contoh: 2026/2027 Ganjil. Harus sudah ada di data Tahun Ajaran.'],
                ['header' => 'Kode Kelas', 'field' => 'id_kelas', 'lookup' => ['model' => Kelas::class, 'by' => 'kode_kelas']],
                ['header' => 'Kode Mapel', 'field' => 'id_mapel', 'lookup' => ['model' => MataPelajaran::class, 'by' => 'kode_mapel']],
                ['header' => 'NIP Guru', 'field' => 'id_guru', 'lookup' => ['model' => Guru::class, 'by' => 'nip'], 'hint' => 'Guru dicocokkan lewat NIP, jadi guru harus punya NIP.'],
                ['header' => 'Hari', 'field' => 'hari', 'case' => 'title', 'hint' => 'Senin sampai Sabtu.'],
                ['header' => 'JP Mulai', 'field' => 'jam_ke_mulai', 'hint' => 'Angka 1-20.'],
                ['header' => 'JP Selesai', 'field' => 'jam_ke_selesai', 'hint' => 'Angka 1-20, tidak boleh lebih kecil dari JP Mulai.'],
                ['header' => 'Waktu Mulai', 'field' => 'waktu_mulai', 'type' => 'time', 'hint' => 'Opsional. Format JJ:MM, contoh 07:30.'],
                ['header' => 'Waktu Selesai', 'field' => 'waktu_selesai', 'type' => 'time', 'hint' => 'Opsional. Format JJ:MM.'],
                ['header' => 'Berlaku Mulai', 'field' => 'berlaku_mulai', 'type' => 'date'],
                ['header' => 'Berlaku Sampai', 'field' => 'berlaku_sampai', 'type' => 'date', 'hint' => 'Opsional. Kosong = belum ada batas akhir.'],
                ['header' => 'Aktif', 'field' => 'status_aktif', 'type' => 'bool', 'hint' => 'Ya atau Tidak.'],
            ],
        ],
        'with' => ['tahunAjaran', 'kelas', 'mapel', 'guru'],
        'search' => ['kelas.nama_kelas', 'mapel.nama_mapel', 'guru.nama_guru'],
        'order' => [['id_kelas', 'asc'], ['hari', 'asc'], ['jam_ke_mulai', 'asc']],
        'columns' => [
            ['key' => 'kelas.nama_kelas', 'label' => 'Kelas'],
            ['key' => 'hari', 'label' => 'Hari'],
            ['key' => 'jam_ke_mulai', 'label' => 'JP Mulai'],
            ['key' => 'jam_ke_selesai', 'label' => 'JP Selesai'],
            ['key' => 'mapel.nama_mapel', 'label' => 'Mata Pelajaran'],
            ['key' => 'guru.nama_guru', 'label' => 'Guru'],
            ['key' => 'berlaku_mulai', 'label' => 'Berlaku Mulai', 'type' => 'date'],
            ['key' => 'status_aktif', 'label' => 'Status', 'type' => 'bool'],
        ],
        'fields' => [
            'id_tahun_ajaran' => ['label' => 'Tahun Ajaran', 'type' => 'select', 'rules' => 'required|exists:tahun_ajaran,id_tahun_ajaran', 'options' => ['model' => TahunAjaran::class, 'label' => ['nama_tahun_ajaran', 'semester']]],
            'id_kelas' => ['label' => 'Kelas', 'type' => 'select', 'rules' => 'required|exists:kelas,id_kelas', 'options' => ['model' => Kelas::class, 'label' => 'nama_kelas']],
            'id_mapel' => ['label' => 'Mata Pelajaran', 'type' => 'select', 'rules' => 'required|exists:mata_pelajaran,id_mapel', 'options' => ['model' => MataPelajaran::class, 'label' => 'nama_mapel']],
            'id_guru' => ['label' => 'Guru Pengajar', 'type' => 'select', 'rules' => 'required|exists:guru,id_guru', 'options' => ['model' => Guru::class, 'label' => 'nama_guru'],
                'hint' => 'Untuk pergantian guru jangka panjang, buat jadwal baru dengan periode berlaku baru dan nonaktifkan yang lama.'],
            'hari' => ['label' => 'Hari', 'type' => 'select', 'rules' => 'required|in:' . implode(',', $hari), 'options' => $hari],
            'jam_ke_mulai' => ['label' => 'Jam Ke- (Mulai)', 'type' => 'number', 'rules' => 'required|integer|min:1|max:20'],
            'jam_ke_selesai' => ['label' => 'Jam Ke- (Selesai)', 'type' => 'number', 'rules' => 'required|integer|min:1|max:20|gte:jam_ke_mulai'],
            'waktu_mulai' => ['label' => 'Waktu Mulai', 'type' => 'time', 'rules' => 'nullable|date_format:H:i'],
            'waktu_selesai' => ['label' => 'Waktu Selesai', 'type' => 'time', 'rules' => 'nullable|date_format:H:i|after:waktu_mulai'],
            'berlaku_mulai' => ['label' => 'Berlaku Mulai', 'type' => 'date', 'rules' => 'required|date'],
            'berlaku_sampai' => ['label' => 'Berlaku Sampai', 'type' => 'date', 'rules' => 'nullable|date|after_or_equal:berlaku_mulai', 'hint' => 'Kosongkan jika belum ada batas akhir.'],
            'status_aktif' => ['label' => 'Jadwal aktif', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
        ],
    ],

    'ketidakhadiran_guru' => [
        'title' => 'Ketidakhadiran Guru',
        'admin_write' => true,
        'admin_access' => true,
        'group' => 'Jadwal & Kehadiran Guru',
        'model' => KetidakhadiranGuru::class,
        'with' => ['guru'],
        'search' => ['guru.nama_guru', 'jenis', 'keterangan'],
        'order' => [['tanggal_mulai', 'desc']],
        'auto_create' => ['dicatat_oleh' => 'auth'],
        'columns' => [
            ['key' => 'guru.nama_guru', 'label' => 'Guru'],
            ['key' => 'jenis', 'label' => 'Jenis'],
            ['key' => 'tanggal_mulai', 'label' => 'Mulai', 'type' => 'date'],
            ['key' => 'tanggal_selesai', 'label' => 'Selesai', 'type' => 'date'],
            ['key' => 'keterangan', 'label' => 'Keterangan'],
        ],
        'fields' => [
            'id_guru' => ['label' => 'Guru', 'type' => 'select', 'rules' => 'required|exists:guru,id_guru', 'options' => ['model' => Guru::class, 'label' => 'nama_guru']],
            'jenis' => ['label' => 'Jenis', 'type' => 'select', 'rules' => 'required|in:Izin,Sakit,Dinas/Tugas', 'options' => ['Izin', 'Sakit', 'Dinas/Tugas']],
            'tanggal_mulai' => ['label' => 'Tanggal Mulai', 'type' => 'date', 'rules' => 'required|date'],
            'tanggal_selesai' => ['label' => 'Tanggal Selesai', 'type' => 'date', 'rules' => 'required|date|after_or_equal:tanggal_mulai'],
            'waktu_mulai' => ['label' => 'Waktu Mulai', 'type' => 'time', 'rules' => 'nullable|date_format:H:i', 'hint' => 'Isi waktu jika izin hanya sebagian hari.'],
            'waktu_selesai' => ['label' => 'Waktu Selesai', 'type' => 'time', 'rules' => 'nullable|date_format:H:i'],
            'keterangan' => ['label' => 'Keterangan', 'type' => 'textarea', 'rules' => 'nullable|string'],
            'bukti_berkas' => ['label' => 'Bukti (PDF/JPG/PNG)', 'type' => 'file', 'dir' => 'bukti-ketidakhadiran', 'rules' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'],
        ],
    ],

    // ------------------------------------------------------------- PEMANTAUAN
    // Agenda sehari-hari diisi oleh Guru Pengajar. Super Admin boleh menambah,
    // mengubah, menghapus, dan mengimpor agenda; Admin hanya dapat melihat
    // (tidak ada 'admin_write').
    'agenda' => [
        'title' => 'Agenda Mengajar',
        'group' => 'Pemantauan',
        'readonly' => false,
        'admin_access' => true,
        'model' => Agenda::class,
        'import' => [
            'key' => ['id_jadwal', 'tanggal'],
            'resolver' => \App\Support\AgendaRules::class,
            'key_label' => 'Tanggal + Kode Kelas + Kode Mapel',
            'columns' => [
                ['header' => 'Tanggal', 'field' => 'tanggal', 'type' => 'date', 'required' => true, 'hint' => 'Harus jatuh pada hari yang sama dengan jadwalnya dan tidak boleh tanggal yang belum terjadi.'],
                ['header' => 'Kode Kelas', 'field' => 'kode_kelas', 'virtual' => true, 'required' => true, 'hint' => 'Harus sudah ada di data Kelas.'],
                ['header' => 'Kode Mapel', 'field' => 'kode_mapel', 'virtual' => true, 'required' => true, 'hint' => 'Harus sudah ada di data Mata Pelajaran.'],
                ['header' => 'JP Mulai', 'field' => 'jp_mulai', 'virtual' => true, 'required' => false, 'hint' => 'Opsional. Isi bila kelas dan mapel yang sama punya lebih dari satu jadwal pada hari itu.'],
                ['header' => 'NIP Guru Pengisi', 'field' => 'id_guru_pengisi', 'required' => true, 'lookup' => ['model' => Guru::class, 'by' => 'nip'], 'hint' => 'Guru dicocokkan lewat NIP. Boleh guru pengganti.'],
                ['header' => 'Jenis Materi', 'field' => 'jenis_materi', 'case' => 'title', 'hint' => 'Teori, Praktik, atau Lainnya. Kosong = Teori.'],
                ['header' => 'Materi', 'field' => 'materi', 'required' => true],
                ['header' => 'Catatan', 'field' => 'catatan', 'hint' => 'Opsional.'],
                ['header' => 'Status', 'field' => 'status', 'case' => 'title', 'hint' => 'Sudah Diisi, Perlu Perbaikan, atau Draf. Kosong = Sudah Diisi (data baru) atau tidak diubah (data lama).'],
                ['header' => 'Catatan Perbaikan', 'field' => 'catatan_perbaikan', 'hint' => 'Opsional.'],
            ],
        ],
        'with' => ['jadwal.kelas', 'jadwal.mapel', 'guruPengisi'],
        'search' => ['materi', 'guruPengisi.nama_guru', 'status'],
        'order' => [['tanggal', 'desc'], ['id_agenda', 'desc']],
        'columns' => [
            ['key' => 'tanggal', 'label' => 'Tanggal', 'type' => 'date'],
            ['key' => 'jadwal.kelas.nama_kelas', 'label' => 'Kelas'],
            ['key' => 'jadwal.mapel.nama_mapel', 'label' => 'Mata Pelajaran'],
            ['key' => 'guruPengisi.nama_guru', 'label' => 'Guru Pengisi'],
            ['key' => 'jenis_materi', 'label' => 'Jenis'],
            ['key' => 'materi', 'label' => 'Materi'],
            ['key' => 'status', 'label' => 'Status'],
        ],
        'fields' => [
            'id_jadwal' => ['label' => 'Jadwal Pelajaran', 'type' => 'select', 'rules' => 'required|exists:jadwal_pelajaran,id_jadwal',
                'options' => ['model' => JadwalPelajaran::class, 'with' => ['kelas', 'mapel'], 'label' => ['kelas.nama_kelas', 'mapel.nama_mapel', 'hari', 'jam_ke_mulai']],
                'hint' => 'Urutan: kelas - mata pelajaran - hari - jam ke- (mulai).'],
            'tanggal' => ['label' => 'Tanggal', 'type' => 'date', 'rules' => 'required|date|before_or_equal:today',
                'hint' => 'Harus jatuh pada hari yang sama dengan jadwal. Satu jadwal hanya punya satu agenda per tanggal.'],
            'id_guru_pengisi' => ['label' => 'Guru Pengisi', 'type' => 'select', 'rules' => 'required|exists:guru,id_guru',
                'options' => ['model' => Guru::class, 'label' => 'nama_guru'], 'hint' => 'Guru pemilik jadwal atau guru pengganti.'],
            'jenis_materi' => ['label' => 'Jenis Materi', 'type' => 'select', 'rules' => 'required|in:Teori,Praktik,Lainnya', 'options' => ['Teori', 'Praktik', 'Lainnya'], 'default' => 'Teori'],
            'materi' => ['label' => 'Materi', 'type' => 'textarea', 'rules' => 'required|string|max:5000'],
            'catatan' => ['label' => 'Catatan', 'type' => 'textarea', 'rules' => 'nullable|string|max:5000'],
            'status' => ['label' => 'Status', 'type' => 'select', 'rules' => 'required|in:Sudah Diisi,Perlu Perbaikan,Draf', 'options' => ['Sudah Diisi', 'Perlu Perbaikan', 'Draf'], 'default' => 'Sudah Diisi'],
            'catatan_perbaikan' => ['label' => 'Catatan Perbaikan', 'type' => 'textarea', 'rules' => 'nullable|string|max:5000'],
        ],
    ],

    'presensi_siswa' => [
        'title' => 'Kehadiran Siswa',
        'group' => 'Pemantauan',
        'readonly' => true,
        'admin_access' => true,
        'model' => PresensiSiswa::class,
        'with' => ['agenda.jadwal.kelas', 'siswa'],
        'search' => ['siswa.nama_siswa', 'siswa.nis', 'status'],
        'order' => [['id_presensi', 'desc']],
        'columns' => [
            ['key' => 'agenda.tanggal', 'label' => 'Tanggal', 'type' => 'date'],
            ['key' => 'agenda.jadwal.kelas.nama_kelas', 'label' => 'Kelas'],
            ['key' => 'siswa.nis', 'label' => 'NIS'],
            ['key' => 'siswa.nama_siswa', 'label' => 'Nama Siswa'],
            ['key' => 'status', 'label' => 'Status'],
            ['key' => 'keterangan', 'label' => 'Keterangan'],
        ],
        'fields' => [],
    ],

    'kehadiran_guru' => [
        'title' => 'Kehadiran Guru',
        'group' => 'Pemantauan',
        'readonly' => true,
        'admin_access' => true,
        'model' => KehadiranGuru::class,
        'with' => ['jadwal.kelas', 'guruTerjadwal', 'guruAktual'],
        'search' => ['guruTerjadwal.nama_guru', 'status', 'keterangan'],
        'order' => [['tanggal', 'desc'], ['id_kehadiran', 'desc']],
        'columns' => [
            ['key' => 'tanggal', 'label' => 'Tanggal', 'type' => 'date'],
            ['key' => 'jadwal.kelas.nama_kelas', 'label' => 'Kelas'],
            ['key' => 'guruTerjadwal.nama_guru', 'label' => 'Guru Terjadwal'],
            ['key' => 'guruAktual.nama_guru', 'label' => 'Guru Pengganti'],
            ['key' => 'status', 'label' => 'Status'],
            ['key' => 'keterangan', 'label' => 'Keterangan'],
        ],
        'fields' => [],
    ],

    // ------------------------------------------------ KEAMANAN (SUPER ADMIN)
    'login_logs' => [
        'title' => 'Riwayat Login',
        'group' => 'Keamanan',
        'readonly' => true,
        'super_only' => true,
        'model' => LoginLog::class,
        'with' => [],
        'search' => ['email', 'event', 'guard', 'ip_address'],
        'order' => [['id', 'desc']],
        'columns' => [
            ['key' => 'created_at', 'label' => 'Waktu', 'type' => 'datetime'],
            ['key' => 'email', 'label' => 'Email'],
            ['key' => 'event', 'label' => 'Kejadian'],
            ['key' => 'guard', 'label' => 'Jalur'],
            ['key' => 'ip_address', 'label' => 'Alamat IP'],
            ['key' => 'user_agent', 'label' => 'Perangkat'],
        ],
        'fields' => [],
    ],

    'riwayat_impor_ekspor' => [
        'title' => 'Riwayat Impor/Ekspor',
        'group' => 'Keamanan',
        'readonly' => true,
        'super_only' => true,
        'model' => RiwayatImporEkspor::class,
        'with' => ['pengguna'],
        'search' => ['nama_modul', 'nama_berkas', 'jenis_aksi', 'status'],
        'order' => [['id_riwayat', 'desc']],
        'columns' => [
            ['key' => 'created_at', 'label' => 'Waktu', 'type' => 'datetime'],
            ['key' => 'pengguna.nama_lengkap', 'label' => 'Oleh'],
            ['key' => 'jenis_aksi', 'label' => 'Aksi'],
            ['key' => 'nama_modul', 'label' => 'Modul'],
            ['key' => 'nama_berkas', 'label' => 'Berkas'],
            ['key' => 'jumlah_data', 'label' => 'Jumlah Data'],
            ['key' => 'status', 'label' => 'Status'],
            ['key' => 'keterangan', 'label' => 'Keterangan'],
        ],
        'fields' => [],
    ],
];