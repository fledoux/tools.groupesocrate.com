<?php

use App\Models\Group;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\Console\Command\Command;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('groupes:attribuer {email} {groupe}', function (string $email, string $groupe): int {
    $group = Group::query()->where('slug', $groupe)->first();

    if ($group === null) {
        $this->error('Groupe introuvable.');

        return Command::FAILURE;
    }

    $assigned = DB::transaction(function () use ($email, $group): bool {
        $user = User::query()
            ->where('email', Str::lower(trim($email)))
            ->whereNotNull('google_subject')
            ->lockForUpdate()
            ->first();

        if ($user === null) {
            return false;
        }

        $user->groups()->syncWithoutDetaching([$group->getKey()]);

        return true;
    });

    if (! $assigned) {
        $this->error('Compte Google introuvable. Connecte-toi une première fois à l’application.');

        return Command::FAILURE;
    }

    $this->info("Groupe {$group->name} attribué.");

    return Command::SUCCESS;
})->purpose('Ajouter un compte Google à un groupe existant');
