<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class UpdateUserPassword extends Command
{
    protected $signature = 'user:password {--hash= : The current bcrypt hash to find user} {--new= : New plain password}';

    protected $description = 'Update password for user matching the given hash to the new password';

    public function handle(): int
    {
        $hash = $this->option('hash') ?? '$2y$12$ruHkZawu/8c/j169tIv8SOqK9t.DxueR1Huql4L1IyP9DkNnUTlwu';
        $newPassword = $this->option('new') ?? 'Mehad@19922010';

        $user = User::where('password', $hash)->first();

        if (!$user) {
            $this->error('No user found with that password hash.');
            return 1;
        }

        $user->password = $newPassword;
        $user->save();

        $this->info('Password updated for user: ' . $user->email . ' (id: ' . $user->id . ')');
        return 0;
    }
}
