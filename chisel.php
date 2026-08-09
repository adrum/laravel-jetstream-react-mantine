<?php

require getenv('LARAVEL_INSTALLER_AUTOLOADER') ?: __DIR__.'/vendor/autoload.php';

use Laravel\Chisel\Chisel;
use Laravel\Chisel\Question;
use Laravel\Prompts\Support\Logger;
use Symfony\Component\Process\Process;

use function Laravel\Prompts\task;

function chiselRun(array $command, string $label): void
{
    $process = task(
        label: $label,
        keepSummary: true,
        callback: function (Logger $logger) use ($command) {
            $process = new Process($command);
            $process->run(function ($type, $line) use ($logger) {
                $logger->line($line);
            });

            if ($process->isSuccessful()) {
                $logger->success(implode(' ', $command));

                return $process;
            }

            $logger->error(implode(' ', $command));
            $logger->error('Error output: '.trim($process->getErrorOutput()));
            $logger->error('Chisel: Your project may be in a partially-modified state — review the output above before continuing.');

            return $process;
        },
    );

    if (! $process->isSuccessful()) {
        exit($process->getExitCode());
    }
}

function chiselSkipsNode(): bool
{
    return filter_var(
        $_ENV['LARAVEL_INSTALLER_NO_NODE']
            ?? $_SERVER['LARAVEL_INSTALLER_NO_NODE']
            ?? getenv('LARAVEL_INSTALLER_NO_NODE'),
        FILTER_VALIDATE_BOOL,
    );
}

return Chisel::script(__DIR__)
    ->questions([
        Question::multiselect(
            name: 'auth_features',
            label: 'Which authentication features would you like to enable?',
            options: [
                'registration' => 'Registration',
                'email-verification' => 'Email verification',
                '2fa' => 'Two-factor authentication',
                'terms' => 'Terms of service & privacy policy',
            ],
            default: ['registration', '2fa'],
            hint: 'Use space to select, enter to confirm.',
        ),
        Question::multiselect(
            name: 'jetstream_features',
            label: 'Which Jetstream features would you like to enable?',
            options: [
                'teams' => 'Teams',
                'api' => 'API tokens',
                'profile-photos' => 'Profile photos',
                'account-deletion' => 'Account deletion',
            ],
            default: ['teams', 'account-deletion'],
            hint: 'Use space to select, enter to confirm.',
        ),
    ])
    ->selected(
        'auth_features',
        'registration',
        then: function (Chisel $c) {
            $c->files(
                'config/fortify.php',
                'app/Providers/FortifyServiceProvider.php',
                'routes/web.php',
                'resources/js/Pages/Welcome.tsx',
                'resources/js/Pages/Auth/Login.tsx',
            )->removeSectionMarkers('registration');
        },
        else: function (Chisel $c) {
            $c->files(
                'config/fortify.php',
                'app/Providers/FortifyServiceProvider.php',
                'routes/web.php',
                'resources/js/Pages/Welcome.tsx',
                'resources/js/Pages/Auth/Login.tsx',
            )->removeSection('registration');

            $c->files(
                'app/Actions/Fortify/CreateNewUser.php',
                'resources/js/Pages/Auth/Register.tsx',
                'tests/Feature/RegistrationTest.php',
            )->delete();
        },
    )
    ->selected(
        'auth_features',
        'email-verification',
        then: function (Chisel $c) {
            $c->file('config/fortify.php')
                ->replace('// Features::emailVerification(),', 'Features::emailVerification(),');

            $c->file('app/Models/User.php')
                ->replace('// use Illuminate\Contracts\Auth\MustVerifyEmail;', 'use Illuminate\Contracts\Auth\MustVerifyEmail;')
                ->replace('class User extends Authenticatable', 'class User extends Authenticatable implements MustVerifyEmail');

            $c->files(
                'config/fortify.php',
                'app/Models/User.php',
                'routes/web.php',
                'resources/js/types.ts',
                'resources/js/Pages/Profile/Partials/UpdateProfileInformationForm.tsx',
            )->removeSectionMarkers('email-verification');
        },
        else: function (Chisel $c) {
            $c->files(
                'config/fortify.php',
                'app/Models/User.php',
                'routes/web.php',
                'resources/js/types.ts',
                'resources/js/Pages/Profile/Partials/UpdateProfileInformationForm.tsx',
            )->removeSection('email-verification');

            $c->files(
                'resources/js/Pages/Auth/VerifyEmail.tsx',
                'tests/Feature/EmailVerificationTest.php',
            )->delete();
        },
    )
    ->selected(
        'auth_features',
        '2fa',
        then: function (Chisel $c) {
            $c->files(
                'config/fortify.php',
                'app/Models/User.php',
                'app/Providers/FortifyServiceProvider.php',
                'database/factories/UserFactory.php',
                'resources/js/types.ts',
                'resources/js/Pages/Profile/Show.tsx',
            )->removeSectionMarkers('2fa');
        },
        else: function (Chisel $c) {
            $c->files(
                'config/fortify.php',
                'app/Models/User.php',
                'app/Providers/FortifyServiceProvider.php',
                'database/factories/UserFactory.php',
                'resources/js/types.ts',
                'resources/js/Pages/Profile/Show.tsx',
            )->removeSection('2fa');

            $c->files(
                'resources/js/Pages/Auth/TwoFactorChallenge.tsx',
                'resources/js/Pages/Profile/Partials/TwoFactorAuthenticationForm.tsx',
                'database/migrations/2025_03_21_025423_add_two_factor_columns_to_users_table.php',
                'tests/Feature/TwoFactorAuthenticationSettingsTest.php',
            )->delete();
        },
    )
    ->selected(
        'auth_features',
        'terms',
        then: function (Chisel $c) {
            $c->file('config/jetstream.php')
                ->replace('// Features::termsAndPrivacyPolicy(),', 'Features::termsAndPrivacyPolicy(),');

            $c->files(
                'config/jetstream.php',
                'app/Actions/Fortify/CreateNewUser.php',
                'resources/js/types.ts',
                'resources/js/Pages/Auth/Register.tsx',
            )->removeSectionMarkers('terms');
        },
        else: function (Chisel $c) {
            $c->files(
                'config/jetstream.php',
                'app/Actions/Fortify/CreateNewUser.php',
                'resources/js/types.ts',
                'resources/js/Pages/Auth/Register.tsx',
            )->removeSection('terms');

            $c->files(
                'resources/js/Pages/TermsOfService.tsx',
                'resources/js/Pages/PrivacyPolicy.tsx',
                'resources/markdown/terms.md',
                'resources/markdown/policy.md',
            )->delete();
        },
    )
    ->selected(
        'jetstream_features',
        'teams',
        then: function (Chisel $c) {
            $c->files(
                'config/jetstream.php',
                'app/Models/User.php',
                'app/Providers/JetstreamServiceProvider.php',
                'app/Actions/Fortify/CreateNewUser.php',
                'app/Actions/Jetstream/DeleteUser.php',
                'database/factories/UserFactory.php',
                'database/migrations/0001_01_01_000000_create_users_table.php',
                'resources/js/types.ts',
                'resources/js/Layouts/AppLayout.tsx',
            )->removeSectionMarkers('teams');
        },
        else: function (Chisel $c) {
            $c->file('app/Actions/Fortify/CreateNewUser.php')->replace(
                <<<'PHP'
                        return DB::transaction(function () use ($input) {
                            return tap(User::create([
                                'name' => $input['name'],
                                'email' => $input['email'],
                                'password' => Hash::make($input['password']),
                            ]), function (User $user) {
                                $this->createTeam($user);
                            });
                        });
                PHP,
                <<<'PHP'
                        return User::create([
                            'name' => $input['name'],
                            'email' => $input['email'],
                            'password' => Hash::make($input['password']),
                        ]);
                PHP,
            );

            $c->files(
                'database/seeders/DatabaseSeeder.php',
                'tests/Feature/ApiTokenPermissionsTest.php',
                'tests/Feature/CreateApiTokenTest.php',
                'tests/Feature/DeleteApiTokenTest.php',
                'tests/Feature/EmailVerificationTest.php',
                'tests/Feature/PasswordConfirmationTest.php',
            )->replace('->withPersonalTeam()', '');

            $c->files(
                'config/jetstream.php',
                'app/Models/User.php',
                'app/Providers/JetstreamServiceProvider.php',
                'app/Actions/Fortify/CreateNewUser.php',
                'app/Actions/Jetstream/DeleteUser.php',
                'database/factories/UserFactory.php',
                'database/migrations/0001_01_01_000000_create_users_table.php',
                'resources/js/types.ts',
                'resources/js/Layouts/AppLayout.tsx',
            )->removeSection('teams');

            $c->files(
                'app/Actions/Jetstream/AddTeamMember.php',
                'app/Actions/Jetstream/CreateTeam.php',
                'app/Actions/Jetstream/DeleteTeam.php',
                'app/Actions/Jetstream/InviteTeamMember.php',
                'app/Actions/Jetstream/RemoveTeamMember.php',
                'app/Actions/Jetstream/UpdateTeamName.php',
                'app/Models/Membership.php',
                'app/Models/Team.php',
                'app/Models/TeamInvitation.php',
                'app/Policies/TeamPolicy.php',
                'database/factories/TeamFactory.php',
                'database/migrations/2025_03_21_025431_create_teams_table.php',
                'database/migrations/2025_03_21_025432_create_team_user_table.php',
                'database/migrations/2025_03_21_025433_create_team_invitations_table.php',
                'resources/js/Pages/Teams/Create.tsx',
                'resources/js/Pages/Teams/Show.tsx',
                'resources/js/Pages/Teams/Partials/CreateTeamForm.tsx',
                'resources/js/Pages/Teams/Partials/DeleteTeamForm.tsx',
                'resources/js/Pages/Teams/Partials/TeamMemberManager.tsx',
                'resources/js/Pages/Teams/Partials/UpdateTeamNameForm.tsx',
                'tests/Feature/CreateTeamTest.php',
                'tests/Feature/DeleteTeamTest.php',
                'tests/Feature/InviteTeamMemberTest.php',
                'tests/Feature/LeaveTeamTest.php',
                'tests/Feature/RemoveTeamMemberTest.php',
                'tests/Feature/UpdateTeamMemberRoleTest.php',
                'tests/Feature/UpdateTeamNameTest.php',
            )->delete();
        },
    )
    ->selected(
        'jetstream_features',
        'api',
        then: function (Chisel $c) {
            $c->file('config/jetstream.php')
                ->replace('// Features::api(),', 'Features::api(),');

            $c->files(
                'config/jetstream.php',
                'app/Providers/JetstreamServiceProvider.php',
                'app/Actions/Jetstream/DeleteUser.php',
                'resources/js/types.ts',
                'resources/js/Layouts/AppLayout.tsx',
            )->removeSectionMarkers('api');
        },
        else: function (Chisel $c) {
            $c->files(
                'config/jetstream.php',
                'app/Providers/JetstreamServiceProvider.php',
                'app/Actions/Jetstream/DeleteUser.php',
                'resources/js/types.ts',
                'resources/js/Layouts/AppLayout.tsx',
            )->removeSection('api');

            $c->files(
                'resources/js/Pages/API/Index.tsx',
                'resources/js/Pages/API/Partials/APITokenManager.tsx',
                'tests/Feature/ApiTokenPermissionsTest.php',
                'tests/Feature/CreateApiTokenTest.php',
                'tests/Feature/DeleteApiTokenTest.php',
            )->delete();
        },
    )
    ->selected(
        'jetstream_features',
        'profile-photos',
        then: function (Chisel $c) {
            $c->file('config/jetstream.php')
                ->replace('// Features::profilePhotos(),', 'Features::profilePhotos(),');

            $c->files(
                'config/jetstream.php',
                'app/Models/User.php',
                'app/Actions/Fortify/UpdateUserProfileInformation.php',
                'app/Actions/Jetstream/DeleteUser.php',
                'database/factories/UserFactory.php',
                'database/migrations/0001_01_01_000000_create_users_table.php',
                'resources/js/types.ts',
                'resources/js/Layouts/AppLayout.tsx',
                'resources/js/Pages/Profile/Partials/UpdateProfileInformationForm.tsx',
                'resources/js/Pages/Teams/Partials/CreateTeamForm.tsx',
                'resources/js/Pages/Teams/Partials/TeamMemberManager.tsx',
                'resources/js/Pages/Teams/Partials/UpdateTeamNameForm.tsx',
            )->removeSectionMarkers('profile-photos');
        },
        else: function (Chisel $c) {
            $c->files(
                'config/jetstream.php',
                'app/Models/User.php',
                'app/Actions/Fortify/UpdateUserProfileInformation.php',
                'app/Actions/Jetstream/DeleteUser.php',
                'database/factories/UserFactory.php',
                'database/migrations/0001_01_01_000000_create_users_table.php',
                'resources/js/types.ts',
                'resources/js/Layouts/AppLayout.tsx',
                'resources/js/Pages/Profile/Partials/UpdateProfileInformationForm.tsx',
                'resources/js/Pages/Teams/Partials/CreateTeamForm.tsx',
                'resources/js/Pages/Teams/Partials/TeamMemberManager.tsx',
                'resources/js/Pages/Teams/Partials/UpdateTeamNameForm.tsx',
            )->removeSection('profile-photos');
        },
    )
    ->selected(
        'jetstream_features',
        'account-deletion',
        then: function (Chisel $c) {
            $c->files(
                'config/jetstream.php',
                'app/Providers/JetstreamServiceProvider.php',
                'resources/js/types.ts',
                'resources/js/Pages/Profile/Show.tsx',
            )->removeSectionMarkers('account-deletion');
        },
        else: function (Chisel $c) {
            $c->files(
                'config/jetstream.php',
                'app/Providers/JetstreamServiceProvider.php',
                'resources/js/types.ts',
                'resources/js/Pages/Profile/Show.tsx',
            )->removeSection('account-deletion');

            $c->files(
                'app/Actions/Jetstream/DeleteUser.php',
                'resources/js/Pages/Profile/Partials/DeleteUserForm.tsx',
                'tests/Feature/DeleteAccountTest.php',
            )->delete();
        },
    )
    ->selectedAny(
        'jetstream_features',
        ['teams', 'api'],
        then: function (Chisel $c) {
            $c->file('app/Providers/JetstreamServiceProvider.php')
                ->removeSectionMarkers('teams-or-api');
        },
        else: function (Chisel $c) {
            $c->file('app/Providers/JetstreamServiceProvider.php')
                ->removeSection('teams-or-api');
        },
    )
    ->apply(function (Chisel $c): void {
        chiselRun(['composer', 'lint'], 'Composer Lint');

        if (! chiselSkipsNode()) {
            $c->npm()->run('format');
        }

        $c->file('composer.json')
            ->removeLinesContaining('"@php artisan install:features --ansi"');

        $c->files(
            'app/Console/Commands/InstallFeaturesCommand.php',
            'chisel.php',
        )->delete();
    });
