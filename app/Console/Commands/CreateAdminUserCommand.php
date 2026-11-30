<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class CreateAdminUserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create
                            {--name= : Full name of the administrator}
                            {--email= : Unique email address for the administrator}
                            {--password= : Password (prompts securely when omitted)}
                            {--role=super_admin : Role to assign (super_admin or admin)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new FlowIQ administrator account securely';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->components->info('FlowIQ — Create Administrator Account');

        $name = trim((string) ($this->option('name') ?: $this->ask('Administrator full name')));
        $email = Str::lower(trim((string) ($this->option('email') ?: $this->ask('Administrator email address'))));
        $role = trim((string) ($this->option('role') ?: 'super_admin'));

        $providedPassword = $this->option('password');
        if (is_string($providedPassword) && $providedPassword !== '') {
            $password = $providedPassword;
            $passwordConfirmation = $providedPassword;
        } else {
            $password = (string) $this->secret('Password (minimum 10 characters, mixed case & numbers)');
            $passwordConfirmation = (string) $this->secret('Confirm password');
        }

        $validator = Validator::make(
            [
                'name' => $name,
                'email' => $email,
                'role' => $role,
                'password' => $password,
                'password_confirmation' => $passwordConfirmation,
            ],
            [
                'name' => ['required', 'string', 'min:2', 'max:120'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
                'role' => ['required', 'string', 'in:super_admin,admin'],
                'password' => [
                    'required',
                    'string',
                    'confirmed',
                    Password::min(10)->letters()->mixedCase()->numbers(),
                ],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->components->error($error);
            }

            return self::FAILURE;
        }

        $admin = new User();
        $admin->forceFill([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'email_verified_at' => now(),
            'is_admin' => true,
            'role' => $role,
            'is_active' => true,
        ])->save();

        $this->components->info('Administrator created successfully.');

        $this->table(
            ['ID', 'Name', 'Email', 'Role', 'Login URL'],
            [[
                $admin->id,
                $admin->name,
                $admin->email,
                $admin->roleLabel(),
                rtrim((string) config('app.url', 'http://localhost'), '/') . '/admin/login',
            ]]
        );

        return self::SUCCESS;
    }
}
