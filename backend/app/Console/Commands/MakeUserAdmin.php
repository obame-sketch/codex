<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeUserAdmin extends Command
{
    protected $signature = 'codex:user:make-admin {email}';

    protected $description = 'Promote an existing user to administrator';

    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Aucun utilisateur ne correspond à cette adresse e-mail.');

            return self::FAILURE;
        }

        if ($user->isAdmin()) {
            $this->info('Cet utilisateur est déjà administrateur.');

            return self::SUCCESS;
        }

        if (! $this->confirm('Confirmez-vous la promotion de cet utilisateur en administrateur ?')) {
            $this->comment('Aucune modification effectuée.');

            return self::SUCCESS;
        }

        $user->role = User::ROLE_ADMIN;
        $user->save();

        $this->info('Le rôle administrateur a été attribué.');

        return self::SUCCESS;
    }
}
