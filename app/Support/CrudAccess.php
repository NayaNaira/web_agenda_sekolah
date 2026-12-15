<?php

namespace App\Support;

/**
 * Aturan hak akses panel Super Admin dan Admin.
 *
 * - Super Admin : melihat semua resource; boleh tambah/ubah/hapus/impor/ekspor
 *                 (kecuali resource 'readonly').
 * - Admin       : melihat resource ber-flag 'admin_access'. Boleh tambah/ubah/
 *                 hapus/impor/ekspor hanya pada resource ber-flag 'admin_write'
 *                 (data master, jadwal, dan ketidakhadiran guru).
 * - 'super_only': resource yang hanya terlihat oleh Super Admin.
 * - 'no_export' : resource yang tidak boleh diekspor (impor tetap boleh).
 */
class CrudAccess
{
    public static function canView(array $cfg, $user): bool
    {
        if (! $user) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($cfg['super_only'] ?? false) {
            return false;
        }

        return $user->hasRole('Admin') && ($cfg['admin_access'] ?? false);
    }

    public static function canWrite(array $cfg, $user): bool
    {
        if (! $user || ($cfg['readonly'] ?? false)) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->hasRole('Admin') && ($cfg['admin_write'] ?? false);
    }

    /**
     * Impor mengikuti hak ubah data dan hanya ada pada resource yang punya
     * blok 'import' di config/crud.php.
     */
    public static function canImport(array $cfg, $user): bool
    {
        return isset($cfg['import']) && self::canWrite($cfg, $user);
    }

    /**
     * Ekspor mengikuti hak ubah data. Resource ber-flag 'no_export'
     * (mis. akun pengguna) tidak boleh diekspor.
     */
    public static function canExport(array $cfg, $user): bool
    {
        if (! $user || ($cfg['no_export'] ?? false) || ! self::canView($cfg, $user)) {
            return false;
        }

        return $user->isSuperAdmin() || self::canWrite($cfg, $user);
    }

    /** Resource yang boleh dilihat user yang sedang login (key => cfg). */
    public static function visible($user = null): array
    {
        $user ??= auth()->user();

        return collect(config('crud'))
            ->filter(fn ($cfg) => self::canView($cfg, $user))
            ->all();
    }
}
