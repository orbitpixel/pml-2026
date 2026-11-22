<?php
declare(strict_types=1);
namespace App\Models;

use App\Core\Database as DB;

final class User
{
    public static function find(int $id): ?array { return DB::one('SELECT * FROM users WHERE id = ?', [$id]); }
    public static function findByEmail(string $email): ?array { return DB::one('SELECT * FROM users WHERE email = ?', [$email]); }
    public static function create(array $d): int
    {
        return DB::insert(
            "INSERT INTO users (role, name, email, phone, password_hash) VALUES (?, ?, ?, ?, ?)",
            [$d['role'] ?? 'user', $d['name'], $d['email'], $d['phone'] ?? null, password_hash($d['password'], PASSWORD_DEFAULT)]
        );
    }

    public static function adminExists(): bool { return (int) DB::value("SELECT COUNT(*) FROM users WHERE role = 'admin'") > 0; }

    public static function updateProfile(int $id, array $d): void
    {
        DB::run('UPDATE users SET name=?, phone=?, address=?, city=?, state_code=?, country="India", postal_code=?, gst_no=? WHERE id=?',
            [$d['name'], $d['phone'] ?: null, $d['address'] ?: null, $d['city'] ?: null, $d['state_code'] ?: null,
             $d['postal_code'] ?: null, $d['gst_no'] ?: null, $id]);
    }

    public static function updateBilling(int $id, string $stateCode, ?string $gst): void
    {
        DB::run('UPDATE users SET state_code=?, gst_no=? WHERE id=?', [$stateCode, $gst ?: null, $id]);
    }

    public static function setPassword(int $id, string $password): void
    {
        DB::run('UPDATE users SET password_hash=?, failed_attempts=0, locked_until=NULL WHERE id=?', [password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public static function setStatus(int $id, string $status): void { DB::run("UPDATE users SET status=? WHERE id=? AND role='user'", [$status, $id]); }

    /** Increment failures; lock for 15 minutes on the 5th. Returns true if now locked. */
    public static function recordFailedLogin(int $id): bool
    {
        DB::run('UPDATE users SET failed_attempts = failed_attempts + 1 WHERE id = ?', [$id]);
        $n = (int) DB::value('SELECT failed_attempts FROM users WHERE id = ?', [$id]);
        if ($n >= 5) {
            DB::run('UPDATE users SET locked_until = ?, failed_attempts = 0 WHERE id = ?', [date('Y-m-d H:i:s', time() + 900), $id]);
            return true;
        }
        return false;
    }

    public static function clearFailedLogins(int $id): void { DB::run('UPDATE users SET failed_attempts=0, locked_until=NULL WHERE id=?', [$id]); }

    public static function isLocked(array $u): bool { return !empty($u['locked_until']) && strtotime($u['locked_until']) > time(); }

    public static function states(): array { return DB::all('SELECT state_code, name, is_ut_no_legislature FROM states ORDER BY name'); }
    public static function state(?string $code): ?array { return $code ? DB::one('SELECT * FROM states WHERE state_code = ?', [$code]) : null; }

    public static function adminSearch(string $q, int $limit, int $offset): array
    {
        [$where, $p] = self::searchClause($q);
        return DB::all("SELECT id,name,email,phone,status,created_at FROM users WHERE role='user' $where ORDER BY id DESC LIMIT ? OFFSET ?", [...$p, $limit, $offset]);
    }
    public static function adminCount(string $q): int
    {
        [$where, $p] = self::searchClause($q);
        return (int) DB::value("SELECT COUNT(*) FROM users WHERE role='user' $where", $p);
    }
    private static function searchClause(string $q): array
    {
        if ($q === '') { return ['', []]; }
        $like = '%' . addcslashes($q, '%_\\') . '%';
        return ['AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)', [$like, $like, $like]];
    }
}
