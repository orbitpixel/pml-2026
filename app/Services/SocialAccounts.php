<?php
declare(strict_types=1);
namespace App\Services;

use App\Core\Database as DB;
use App\Models\User;
use DomainException;

final class SocialAccounts
{
    public static function find(string $provider, string $subject): ?array
    {
        return DB::one('SELECT u.* FROM social_identities s JOIN users u ON u.id=s.user_id WHERE s.provider=? AND s.subject=?',[$provider,$subject]);
    }

    public static function allowed(array $user): bool
    {
        return $user['role'] === 'user' && $user['status'] === 'active' && !User::isLocked($user);
    }

    /** Only a brand-new email can create an account; never silently link a pre-existing user. */
    public static function create(string $provider, array $identity, string $name, string $phone): array
    {
        return DB::transaction(function () use ($provider,$identity,$name,$phone) {
            if (self::find($provider,$identity['subject']) || User::findByEmail($identity['email'])) {
                throw new DomainException('Account already exists.');
            }
            $id=User::create(['name'=>$name,'email'=>$identity['email'],'phone'=>$phone,'password'=>bin2hex(random_bytes(32)),'role'=>'user']);
            DB::run('INSERT INTO social_identities (provider,subject,user_id) VALUES (?,?,?)',[$provider,$identity['subject'],$id]);
            return User::find($id) ?? throw new DomainException('Account creation failed.');
        });
    }
}
