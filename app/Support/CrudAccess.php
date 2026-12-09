<?php

namespace App\Support;

/**
 * Aturan hak akses panel /admin.
 *
 * - Super Admin : melihat semua resource; boleh tambah/ubah/hapus
 *                 (kecuali resource 'readonly').
 * - Admin       : hanya melihat resource ber-flag 'admin_access'; tidak
 *                 pernah boleh tambah/ubah/hapus.
 * - 'super_only': resource yang hanya terlihat oleh Super Admin.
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
        return $user
            && $user->isSuperAdmin()
            && ! ($cfg['readonly'] ?? false);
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
