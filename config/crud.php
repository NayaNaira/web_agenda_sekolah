<?php

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Kurikulum;
use App\Models\JadwalPelajaran;
use App\Models\KetidakhadiranGuru;
use App\Models\MataPelajaran;
use App\Models\PenugasanPerwakilanKelas;
use App\Models\Pengguna;
use App\Models\Peran;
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
        'with' => ['peran'],
        'search' => ['nama_lengkap', 'username', 'email'],
        'order' => [['nama_lengkap', 'asc']],
        'columns' => [
            ['key' => 'nama_lengkap', 'label' => 'Nama Lengkap'],
            ['key' => 'username', 'label' => 'Username'],
            ['key' => 'email', 'label' => 'Email'],
            ['key' => 'peran.*.nama_peran', 'label' => 'Peran', 'type' => 'list'],
            ['key' => 'status_aktif', 'label' => 'Status', 'type' => 'bool'],
        ],
        'fields' => [
            'nama_lengkap' => ['label' => 'Nama Lengkap', 'type' => 'text', 'rules' => 'required|string|max:120'],
            'username' => ['label' => 'Username', 'type' => 'text', 'rules' => 'required|alpha_dash|max:50', 'unique' => true],
            'email' => ['label' => 'Email', 'type' => 'email', 'rules' => 'nullable|email|max:150', 'unique' => true],
            'password' => [
                'label' => 'Password', 'type' => 'password', 'rules' => 'string|min:8|max:255',
                'required_on_create' => true, 'hint' => 'Minimal 8 karakter. Kosongkan saat ubah data jika tidak ingin mengganti password.',
            ],
            'peran' => [
                'label' => 'Peran', 'type' => 'checkboxes', 'virtual' => true,
                'relation' => 'peran', 'relation_key' => 'id_peran',
                'rules' => 'nullable|array', 'item_rules' => 'integer|exists:peran,id_peran',
                'options' => ['model' => Peran::class, 'label' => 'nama_peran', 'restrict_admin' => ['Super Admin']],
                'hint' => 'Admin tidak dapat memberikan peran Super Admin.',
            ],
            'status_aktif' => ['label' => 'Akun aktif', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
        ],
    ],

    // ----------------------------------------------------------- DATA MASTER
    'guru' => [
        'title' => 'Guru',
        'group' => 'Data Master',
        'model' => Guru::class,
        'with' => ['pengguna'],
        'search' => ['nama_guru', 'nip', 'pengguna.username'],
        'order' => [['nama_guru', 'asc']],
        'columns' => [
            ['key' => 'nip', 'label' => 'NIP'],
            ['key' => 'nama_guru', 'label' => 'Nama Guru'],
            ['key' => 'pengguna.username', 'label' => 'Akun'],
            ['key' => 'status_aktif', 'label' => 'Status', 'type' => 'bool'],
        ],
        'fields' => [
            'nip' => ['label' => 'NIP', 'type' => 'text', 'rules' => 'nullable|string|max:40', 'unique' => true],
            'nama_guru' => ['label' => 'Nama Guru', 'type' => 'text', 'rules' => 'required|string|max:120'],
            'id_pengguna' => [
                'label' => 'Akun Pengguna', 'type' => 'select', 'rules' => 'nullable|exists:pengguna,id_pengguna',
                'unique' => true, 'options' => ['model' => Pengguna::class, 'label' => ['nama_lengkap', 'username']],
                'hint' => 'Opsional. Satu akun hanya boleh terhubung ke satu guru.',
            ],
            'status_aktif' => ['label' => 'Aktif', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
        ],
    ],

    'staf' => [
        'title' => 'Staf',
        'group' => 'Data Master',
        'model' => Staf::class,
        'with' => ['pengguna'],
        'search' => ['nama_staf', 'nomor_identitas', 'jabatan'],
        'order' => [['nama_staf', 'asc']],
        'columns' => [
            ['key' => 'nomor_identitas', 'label' => 'No. Identitas'],
            ['key' => 'nama_staf', 'label' => 'Nama Staf'],
            ['key' => 'jabatan', 'label' => 'Jabatan'],
            ['key' => 'pengguna.username', 'label' => 'Akun'],
            ['key' => 'status_aktif', 'label' => 'Status', 'type' => 'bool'],
        ],
        'fields' => [
            'nomor_identitas' => ['label' => 'Nomor Identitas', 'type' => 'text', 'rules' => 'nullable|string|max:40', 'unique' => true],
            'nama_staf' => ['label' => 'Nama Staf', 'type' => 'text', 'rules' => 'required|string|max:120'],
            'jabatan' => ['label' => 'Jabatan', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
            'id_pengguna' => [
                'label' => 'Akun Pengguna', 'type' => 'select', 'rules' => 'nullable|exists:pengguna,id_pengguna',
                'unique' => true, 'options' => ['model' => Pengguna::class, 'label' => ['nama_lengkap', 'username']],
            ],
            'status_aktif' => ['label' => 'Aktif', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
        ],
    ],

    'kurikulum' => [
        'title' => 'Kurikulum',
        'group' => 'Data Master',
        'model' => Kurikulum::class,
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
        'group' => 'Data Master',
        'model' => Kelas::class,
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
        'group' => 'Data Master',
        'model' => Siswa::class,
        'with' => ['kelas'],
        'search' => ['nis', 'nama_siswa', 'kelas.nama_kelas'],
        'order' => [['nama_siswa', 'asc']],
        'columns' => [
            ['key' => 'nis', 'label' => 'NIS'],
            ['key' => 'nama_siswa', 'label' => 'Nama Siswa'],
            ['key' => 'kelas.nama_kelas', 'label' => 'Kelas'],
            ['key' => 'status_aktif', 'label' => 'Status', 'type' => 'bool'],
        ],
        'fields' => [
            'nis' => ['label' => 'NIS', 'type' => 'text', 'rules' => 'required|string|max:40', 'unique' => true],
            'nama_siswa' => ['label' => 'Nama Siswa', 'type' => 'text', 'rules' => 'required|string|max:120'],
            'id_kelas' => ['label' => 'Kelas', 'type' => 'select', 'rules' => 'required|exists:kelas,id_kelas', 'options' => ['model' => Kelas::class, 'label' => 'nama_kelas']],
            'id_pengguna' => [
                'label' => 'Akun Pengguna', 'type' => 'select', 'rules' => 'nullable|exists:pengguna,id_pengguna',
                'unique' => true, 'options' => ['model' => Pengguna::class, 'label' => ['nama_lengkap', 'username']],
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
        'group' => 'Data Master',
        'model' => MataPelajaran::class,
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
        'group' => 'Jadwal & Kehadiran Guru',
        'model' => JadwalPelajaran::class,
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
];
