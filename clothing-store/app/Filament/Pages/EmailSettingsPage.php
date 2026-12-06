<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Enums\NavigationGroup;
use App\Services\MailConfigService;
use App\Services\SettingsService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Gate;

class EmailSettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.email-settings-page';

    protected static ?string $navigationLabel = 'Email & SMTP';

    protected static string|\UnitEnum|null $navigationGroup = NavigationGroup::Settings;

    protected static ?string $title = 'Email & SMTP Setup';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'email-settings';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-envelope';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->can('view_settings') ?? false;
    }

    public function mount(SettingsService $settingsService): void
    {
        $host = (string) $settingsService->get('mail_host', '');
        $driver = (string) $settingsService->get('mail_driver', '');
        $port = $settingsService->get('mail_port');
        $encryption = (string) $settingsService->get('mail_encryption', '');

        $preset = match (true) {
            $driver === 'log' => 'log',
            $host === 'smtp.gmail.com' => 'gmail',
            $host === 'smtp-relay.brevo.com' => 'brevo',
            str_contains($host, 'mailtrap.io') => 'mailtrap',
            $host !== '' => 'custom',
            default => 'gmail',
        };

        $this->form->fill([
            'mail_enabled' => $settingsService->mailEnabled(),
            'provider_preset' => $preset,
            'mail_driver' => $driver !== '' ? $driver : 'smtp',
            'mail_host' => $host !== '' ? $host : 'smtp.gmail.com',
            'mail_port' => filled($port) && (int) $port > 0 ? (int) $port : 587,
            'mail_encryption' => $encryption !== '' ? $encryption : 'tls',
            'mail_username' => (string) $settingsService->get('mail_username', ''),
            'mail_password' => '',
            'mail_from_address' => (string) $settingsService->get('mail_from_address', ''),
            'mail_from_name' => (string) $settingsService->get('mail_from_name', ''),
            'mail_reply_to' => (string) $settingsService->get('mail_reply_to', ''),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('send_test_email')
                ->label(__('Send Test Email'))
                ->icon('heroicon-o-paper-airplane')
                ->color('primary')
                ->visible(fn (): bool => auth()->user()?->can('manage_settings') ?? false)
                ->form([
                    TextInput::make('recipient')
                        ->label(__('Send Test Email To'))
                        ->email()
                        ->required()
                        ->default(fn () => auth()->user()?->email ?? settings('store_email', '')),
                ])
                ->action(function (array $data, MailConfigService $mailConfigService): void {
                    Gate::authorize('manage_settings');

                    $formState = $this->data ?? [];
                    $overrides = array_filter([
                        'mail_driver' => $formState['mail_driver'] ?? null,
                        'mail_host' => $formState['mail_host'] ?? null,
                        'mail_port' => $formState['mail_port'] ?? null,
                        'mail_encryption' => $formState['mail_encryption'] ?? null,
                        'mail_username' => $formState['mail_username'] ?? null,
                        'mail_password' => $formState['mail_password'] ?? null,
                        'mail_from_address' => $formState['mail_from_address'] ?? null,
                        'mail_from_name' => $formState['mail_from_name'] ?? null,
                        'mail_reply_to' => $formState['mail_reply_to'] ?? null,
                    ], fn ($v) => $v !== null && $v !== '');

                    try {
                        $mailConfigService->sendTestEmail($data['recipient'], $overrides);

                        Notification::make()
                            ->title(__('Test email sent!'))
                            ->body(__('Check the inbox of :email.', ['email' => $data['recipient']]))
                            ->success()
                            ->send();
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title(__('SMTP Connection Failed'))
                            ->body($e->getMessage())
                            ->danger()
                            ->persistent()
                            ->send();
                    }
                }),
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->disabled(fn (): bool => ! auth()->user()?->can('manage_settings'))
            ->schema([
                Section::make(__('1. Quick Provider Setup'))
                    ->description(__('Pick your email provider to auto-fill server settings, then enter your email and password below.'))
                    ->schema([
                        Toggle::make('mail_enabled')
                            ->label(__('Enable Automatic Customer Invoice Emails'))
                            ->helperText(__('When enabled, customers who provide an email receive a PDF invoice automatically.'))
                            ->default(true)
                            ->columnSpanFull(),

                        Select::make('provider_preset')
                            ->label(__('Email Provider Preset'))
                            ->options([
                                'gmail' => __('Gmail / Google Workspace (Recommended for quick start)'),
                                'cpanel' => __('cPanel / Hostinger / Business Domain Email'),
                                'brevo' => __('Brevo (Sendinblue)'),
                                'mailtrap' => __('Mailtrap (Testing)'),
                                'custom' => __('Custom SMTP Server'),
                                'log' => __('Log Only (Save emails to log file, do not send)'),
                            ])
                            ->live()
                            ->dehydrated(false)
                            ->afterStateUpdated(function (?string $state, Set $set): void {
                                match ($state) {
                                    'gmail' => (function () use ($set): void {
                                        $set('mail_driver', 'smtp');
                                        $set('mail_host', 'smtp.gmail.com');
                                        $set('mail_port', 587);
                                        $set('mail_encryption', 'tls');
                                    })(),
                                    'cpanel' => (function () use ($set): void {
                                        $set('mail_driver', 'smtp');
                                        $set('mail_host', 'mail.yourdomain.com');
                                        $set('mail_port', 465);
                                        $set('mail_encryption', 'ssl');
                                    })(),
                                    'brevo' => (function () use ($set): void {
                                        $set('mail_driver', 'smtp');
                                        $set('mail_host', 'smtp-relay.brevo.com');
                                        $set('mail_port', 587);
                                        $set('mail_encryption', 'tls');
                                    })(),
                                    'mailtrap' => (function () use ($set): void {
                                        $set('mail_driver', 'smtp');
                                        $set('mail_host', 'sandbox.smtp.mailtrap.io');
                                        $set('mail_port', 2525);
                                        $set('mail_encryption', 'tls');
                                    })(),
                                    'log' => $set('mail_driver', 'log'),
                                    default => $set('mail_driver', 'smtp'),
                                };
                            })
                            ->columnSpanFull(),
                    ]),

                Section::make(__('2. Email Account & Sender Identity'))
                    ->schema([
                        TextInput::make('mail_username')
                            ->label(__('SMTP Email / Username'))
                            ->placeholder('your-store@gmail.com')
                            ->visible(fn (Get $get): bool => ($get('mail_driver') ?? 'smtp') === 'smtp')
                            ->maxLength(255),
                        TextInput::make('mail_password')
                            ->label(__('Password / Gmail App Password'))
                            ->password()
                            ->revealable()
                            ->visible(fn (Get $get): bool => ($get('mail_driver') ?? 'smtp') === 'smtp')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->placeholder(fn (SettingsService $settingsService): string => filled($settingsService->mailPassword())
                                ? __('•••••••• (saved — leave blank to keep)')
                                : __('Paste 16-char App Password or SMTP password'))
                            ->helperText(__('Stored encrypted. For Gmail, enable 2-Step Verification and create an App Password.'))
                            ->maxLength(255),
                        TextInput::make('mail_from_address')
                            ->label(__('From Email Address'))
                            ->email()
                            ->placeholder('orders@yourdomain.com')
                            ->helperText(__('Usually the same as your SMTP Email above.'))
                            ->maxLength(255),
                        TextInput::make('mail_from_name')
                            ->label(__('From Name'))
                            ->placeholder(fn (SettingsService $settingsService): string => $settingsService->storeName())
                            ->helperText(__('Leave blank to automatically use your Store Name.'))
                            ->maxLength(255),
                        TextInput::make('mail_reply_to')
                            ->label(__('Reply-To Email (Optional)'))
                            ->email()
                            ->placeholder('support@yourdomain.com')
                            ->maxLength(255),
                    ])->columns(2),

                Section::make(__('3. Server Details (Auto-filled by Preset)'))
                    ->collapsed()
                    ->schema([
                        Select::make('mail_driver')
                            ->label(__('Mail Driver'))
                            ->options([
                                'smtp' => __('SMTP Server'),
                                'sendmail' => __('Sendmail'),
                                'log' => __('Log Only'),
                            ])
                            ->default('smtp')
                            ->live(),
                        Select::make('mail_encryption')
                            ->label(__('Encryption'))
                            ->options([
                                'tls' => __('TLS / STARTTLS (Port 587)'),
                                'ssl' => __('SSL (Port 465)'),
                                'none' => __('None (Port 25 / 2525)'),
                            ])
                            ->default('tls')
                            ->visible(fn (Get $get): bool => ($get('mail_driver') ?? 'smtp') === 'smtp'),
                        TextInput::make('mail_host')
                            ->label(__('SMTP Host'))
                            ->placeholder('smtp.gmail.com')
                            ->visible(fn (Get $get): bool => ($get('mail_driver') ?? 'smtp') === 'smtp')
                            ->maxLength(255),
                        TextInput::make('mail_port')
                            ->label(__('SMTP Port'))
                            ->numeric()
                            ->default(587)
                            ->minValue(1)
                            ->maxValue(65535)
                            ->visible(fn (Get $get): bool => ($get('mail_driver') ?? 'smtp') === 'smtp'),
                    ])->columns(2),
            ]);
    }

    public function save(SettingsService $settingsService): void
    {
        Gate::authorize('manage_settings');

        $data = $this->form->getState();

        $typeMap = [
            'mail_enabled' => 'bool',
            'mail_port' => 'int',
            'mail_password' => 'encrypted',
        ];

        foreach ($data as $key => $value) {
            if ($key === 'provider_preset') {
                continue;
            }

            if ($key === 'mail_password' && ! filled($value)) {
                continue;
            }

            $settingsService->set($key, $value, $typeMap[$key] ?? 'string', 'mail');
        }

        $settingsService->clearCache();
        $this->data['mail_password'] = '';

        Notification::make()
            ->title(__('Email & SMTP settings saved'))
            ->success()
            ->send();
    }
}
