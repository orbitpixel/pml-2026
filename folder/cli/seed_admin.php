<?php
declare(strict_types=1);
/**
 * Creates THE admin account (only one is allowed). Reads ADMIN_NAME / ADMIN_EMAIL / ADMIN_PASSWORD from .env.
 *   php cli/seed_admin.php
 */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only'); }
require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\{Env, Validator};
use App\Models\User;

if (User::adminExists()) { fwrite(STDERR, "An admin account already exists. Only one admin is allowed.\n"); exit(1); }

$name = Env::get('ADMIN_NAME', 'Administrator'); $email = strtolower((string) Env::get('ADMIN_EMAIL', '')); $pw = (string) Env::get('ADMIN_PASSWORD', '');
if (!Validator::email($email)) { fwrite(STDERR, "ADMIN_EMAIL in .env is missing or invalid.\n"); exit(1); }
if ($e = Validator::password($pw)) { fwrite(STDERR, "ADMIN_PASSWORD: {$e}\n"); exit(1); }
if (User::findByEmail($email)) { fwrite(STDERR, "That email is already used by a customer account.\n"); exit(1); }

$id = User::create(['role' => 'admin', 'name' => $name, 'email' => $email, 'phone' => null, 'password' => $pw]);
echo "Admin created (id {$id}, {$email}). Remove ADMIN_PASSWORD from .env now and change the password after first login.\n";
