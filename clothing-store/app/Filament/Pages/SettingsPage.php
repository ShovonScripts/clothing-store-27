<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Enums\NavigationGroup;
use App\Models\Setting;
use App\Services\MailConfigService;
use App\Services\SettingsService;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class SettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.settings-page';

    protected static ?string $navigationLabel = 'Settings';

    protected static string|\UnitEnum|null $navigationGroup = NavigationGroup::Settings;

    protected static ?string $title = 'Settings';

    protected static ?int $navigationSort = 1;

    public ?array $data = [];

    public function mount(SettingsService $settingsService): void
    {
        $state = $settingsService->getAll();
        $state['mail_password'] = '';
        $this->form->fill($state);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('send_test_email')
                ->label(__('Send Test Email'))
                ->icon('heroicon-o-paper-airplane')
                ->color('gray')
                ->visible(fn (): bool => auth()->user()?->can('manage_settings') ?? false)
                ->form([
                    TextInput::make('recipient')
                        ->label(__('Recipient Email'))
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
                            ->title(__('Test email sent'))
                            ->body(__('Successfully sent test email to :email.', ['email' => $data['recipient']]))
                            ->success()
                            ->send();
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title(__('Failed to send test email'))
                            ->body($e->getMessage())
                            ->danger()
                            ->persistent()
                            ->send();
                    }
                }),
        ];
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('view_settings') ?? false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->disabled(fn (): bool => ! auth()->user()?->can('manage_settings'))
            ->schema([
                Tabs::make('settings_tabs')
                    ->tabs([
                        Tab::make(__('Store'))
                            ->icon('heroicon-o-building-storefront')
                            ->schema([
                                Section::make(__('Store Information'))
                                    ->schema([
                                        TextInput::make('store_name')
                                            ->label(__('Store Name'))
                                            ->required()
                                            ->maxLength(255),
                                        TextInput::make('store_phone')
                                            ->label(__('Store Phone'))
                                            ->tel()
                                            ->maxLength(20),
                                        TextInput::make('store_email')
                                            ->label(__('Store Email'))
                                            ->email()
                                            ->maxLength(255),
                                        TextInput::make('store_website')
                                            ->label(__('Website URL'))
                                            ->url()
                                            ->maxLength(255),
                                        TextInput::make('whatsapp_number')
                                            ->label(__('WhatsApp Number'))
                                            ->tel()
                                            ->maxLength(20)
                                            ->helperText(__('Format: 8801XXXXXXXXX')),
                                        TextInput::make('facebook_url')
                                            ->label(__('Facebook URL'))
                                            ->url()
                                            ->maxLength(255),
                                        TextInput::make('instagram_url')
                                            ->label(__('Instagram URL'))
                                            ->url()
                                            ->maxLength(255),
                                        TextInput::make('tiktok_url')
                                            ->label(__('TikTok URL'))
                                            ->url()
                                            ->maxLength(255),
                                        TextInput::make('messenger_url')
                                            ->label(__('Messenger URL'))
                                            ->url()
                                            ->maxLength(255),
                                        Textarea::make('store_address')
                                            ->label(__('Store Address'))
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Section::make(__('Branding'))
                                    ->description(__('Upload the images customers see in your storefront and browser tab.'))
                                    ->schema([
                                        FileUpload::make('store_logo')
                                            ->label(__('Store Logo'))
                                            ->image()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(2048)
                                            ->disk('public')
                                            ->directory('branding')
                                            ->visibility('public')
                                            ->imagePreviewHeight('100')
                                            ->helperText(__('PNG, JPG, or WebP. Transparent PNG works best. Maximum 2 MB.')),
                                        FileUpload::make('store_favicon')
                                            ->label(__('Favicon'))
                                            ->image()
                                            ->acceptedFileTypes(['image/png'])
                                            ->maxSize(512)
                                            ->disk('public')
                                            ->directory('branding')
                                            ->visibility('public')
                                            ->imagePreviewHeight('64')
                                            ->helperText(__('Square PNG, ideally 32 × 32 or 48 × 48 pixels. Maximum 512 KB.')),
                                        Textarea::make('store_description')
                                            ->label(__('Store Description'))
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->helperText(__('Used as the default search and link preview description.'))
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Section::make(__('Announcement Bar'))
                                    ->schema([
                                        Toggle::make('announcement_enabled')
                                            ->label(__('Enabled')),
                                        TextInput::make('announcement_text')
                                            ->label(__('Announcement Text'))
                                            ->maxLength(500)
                                            ->placeholder(__('Enter announcement message')),
                                    ])->columns(2),
                            ]),

                        Tab::make(__('Payments'))
                            ->icon('heroicon-o-credit-card')
                            ->schema([
                                Section::make(__('bKash Settings'))
                                    ->schema([
                                        TextInput::make('bkash_number')
                                            ->label(__('bKash Number'))
                                            ->tel()
                                            ->maxLength(20)
                                            ->helperText(__('Personal bKash number to receive payments. bKash checkout is available only when this is a valid number.')),
                                        Textarea::make('bkash_instructions_bn')
                                            ->label(__('bKash Instructions (Bengali)'))
                                            ->rows(4)
                                            ->columnSpanFull(),
                                        Textarea::make('bkash_instructions_en')
                                            ->label(__('bKash Instructions (English)'))
                                            ->rows(4)
                                            ->columnSpanFull(),
                                        TextInput::make('bkash_verify_hours')
                                            ->label(__('Verification Hours'))
                                            ->required()
                                            ->numeric()
                                            ->minValue(1)
                                            ->default(24)
                                            ->helperText(__('Hours after which unverified bKash orders auto-expire')),
                                    ])->columns(2),

                                Section::make(__('Payment Methods'))
                                    ->schema([
                                        Toggle::make('cod_enabled')
                                            ->label(__('Enable Cash on Delivery'))
                                            ->default(true),
                                        Toggle::make('bkash_enabled')
                                            ->label(__('Enable bKash Send Money'))
                                            ->default(true),
                                    ])->columns(2),
                            ]),

                        Tab::make(__('Delivery'))
                            ->icon('heroicon-o-truck')
                            ->schema([
                                Section::make(__('Delivery Charges'))
                                    ->schema([
                                        TextInput::make('delivery_inside_dhaka')
                                            ->label(__('Inside Dhaka (৳)'))
                                            ->required()
                                            ->numeric()
                                            ->minValue(0)
                                            ->default(70),
                                        TextInput::make('delivery_outside_dhaka')
                                            ->label(__('Outside Dhaka (৳)'))
                                            ->required()
                                            ->numeric()
                                            ->minValue(0)
                                            ->default(130),
                                        TextInput::make('free_delivery_over')
                                            ->label(__('Free Delivery Over (৳)'))
                                            ->numeric()
                                            ->minValue(0)
                                            ->default(0)
                                            ->helperText(__('0 to disable')),
                                    ])->columns(3),

                                Section::make(__('Order Limits'))
                                    ->schema([
                                        TextInput::make('max_pending_orders_per_phone_per_day')
                                            ->label(__('Max Pending Orders/Phone/Day'))
                                            ->required()
                                            ->numeric()
                                            ->minValue(1)
                                            ->default(3),
                                        TextInput::make('min_order_amount')
                                            ->label(__('Minimum Order Amount (৳)'))
                                            ->numeric()
                                            ->minValue(0)
                                            ->default(0),
                                    ])->columns(2),

                                Section::make(__('Inventory'))
                                    ->schema([
                                        TextInput::make('low_stock_threshold')
                                            ->label(__('Low Stock Threshold'))
                                            ->required()
                                            ->numeric()
                                            ->minValue(1)
                                            ->default(5),
                                    ])->columns(1),

                                Section::make(__('Maintenance'))
                                    ->schema([
                                        Toggle::make('maintenance_orders_paused')
                                            ->label(__('Pause Order Intake'))
                                            ->helperText(__('When enabled, customers cannot place new orders')),
                                    ])->columns(1),
                            ]),

                        Tab::make(__('Invoice'))
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Section::make(__('Invoice Layout & Numbering'))
                                    ->description(__('Customize your PDF & printable customer invoices.'))
                                    ->schema([
                                        TextInput::make('invoice_prefix')
                                            ->label(__('Invoice Number Prefix'))
                                            ->default('INV-')
                                            ->maxLength(20)
                                            ->helperText(__('Example: INV- produces INV-2612060001')),
                                        Select::make('invoice_paper_size')
                                            ->label(__('PDF Paper Size'))
                                            ->options([
                                                'A4' => 'A4 (210 × 297 mm)',
                                                'A5' => 'A5 (148 × 210 mm)',
                                            ])
                                            ->default('A4'),
                                        Toggle::make('invoice_show_logo')
                                            ->label(__('Show Store Logo on Invoice'))
                                            ->default(true),
                                        Toggle::make('invoice_show_payment_details')
                                            ->label(__('Show Payment / bKash Details on Invoice'))
                                            ->default(true),
                                    ])->columns(2),

                                Section::make(__('Invoice Email Automation & Notes'))
                                    ->schema([
                                        Select::make('invoice_auto_email_on')
                                            ->label(__('Automatically Email PDF Invoice'))
                                            ->options([
                                                'placed' => __('When order is placed'),
                                                'confirmed' => __('When order is approved / payment verified'),
                                                'both' => __('Both on placement and confirmation'),
                                                'manual' => __('Manual only (send from order page)'),
                                            ])
                                            ->default('placed')
                                            ->helperText(__('Requires customer email at checkout and working SMTP/mail configuration.')),
                                        Textarea::make('invoice_footer_note')
                                            ->label(__('Invoice Footer Note'))
                                            ->rows(2)
                                            ->maxLength(500)
                                            ->placeholder(__('Thank you for shopping with us!'))
                                            ->columnSpanFull(),
                                        Textarea::make('invoice_terms')
                                            ->label(__('Terms & Return Policy'))
                                            ->rows(3)
                                            ->maxLength(1000)
                                            ->placeholder(__('Items may be exchanged within 7 days of delivery if unworn and with original tags intact.'))
                                            ->columnSpanFull(),
                                    ])->columns(1),
                            ]),

                        Tab::make(__('Email & SMTP'))
                            ->icon('heroicon-o-envelope')
                            ->schema([
                                Section::make(__('SMTP Configuration'))
                                    ->description(__('Configure your SMTP server so customers automatically receive PDF invoices by email.'))
                                    ->schema([
                                        Toggle::make('mail_enabled')
                                            ->label(__('Enable Customer Email Notifications'))
                                            ->default(true)
                                            ->columnSpanFull(),
                                        Select::make('mail_driver')
                                            ->label(__('Mail Driver'))
                                            ->options([
                                                'smtp' => __('SMTP Server (Production)'),
                                                'sendmail' => __('Sendmail'),
                                                'log' => __('Log Only (Local Testing)'),
                                            ])
                                            ->placeholder(__('Use .env default (:driver)', ['driver' => config('mail.default', 'log')]))
                                            ->helperText(__('Choose SMTP Server to override .env settings from here.')),
                                        Select::make('mail_encryption')
                                            ->label(__('Encryption'))
                                            ->options([
                                                'tls' => __('TLS / STARTTLS (Port 587 — Recommended)'),
                                                'ssl' => __('SSL (Port 465)'),
                                                'none' => __('None (Port 25 / 2525)'),
                                            ])
                                            ->default('tls'),
                                        TextInput::make('mail_host')
                                            ->label(__('SMTP Host'))
                                            ->placeholder('smtp.gmail.com')
                                            ->maxLength(255),
                                        TextInput::make('mail_port')
                                            ->label(__('SMTP Port'))
                                            ->numeric()
                                            ->default(587)
                                            ->minValue(1)
                                            ->maxValue(65535),
                                        TextInput::make('mail_username')
                                            ->label(__('SMTP Username'))
                                            ->placeholder('your-email@gmail.com')
                                            ->maxLength(255),
                                        TextInput::make('mail_password')
                                            ->label(__('SMTP Password / App Password'))
                                            ->password()
                                            ->revealable()
                                            ->dehydrated(fn (?string $state): bool => filled($state))
                                            ->placeholder(fn (SettingsService $settingsService): string => filled($settingsService->mailPassword())
                                                ? __('•••••••• (saved — leave blank to keep)')
                                                : __('Enter SMTP password or Gmail App Password'))
                                            ->helperText(__('Stored encrypted. For Gmail, generate a 16-character App Password.'))
                                            ->maxLength(255),
                                    ])->columns(2),

                                Section::make(__('Sender Identity'))
                                    ->schema([
                                        TextInput::make('mail_from_address')
                                            ->label(__('From Email Address'))
                                            ->email()
                                            ->placeholder('orders@yourdomain.com')
                                            ->maxLength(255),
                                        TextInput::make('mail_from_name')
                                            ->label(__('From Name'))
                                            ->placeholder(fn (SettingsService $settingsService): string => $settingsService->storeName())
                                            ->maxLength(255),
                                        TextInput::make('mail_reply_to')
                                            ->label(__('Reply-To Email (optional)'))
                                            ->email()
                                            ->placeholder('support@yourdomain.com')
                                            ->maxLength(255),
                                    ])->columns(2),
                            ]),
                    ]),
            ]);
    }

    public function save(SettingsService $settingsService): void
    {
        Gate::authorize('manage_settings');

        $data = $this->form->getState();

        $typeMap = [
            'invoice_show_logo' => 'bool',
            'invoice_show_payment_details' => 'bool',
            'mail_enabled' => 'bool',
            'mail_port' => 'int',
            'mail_password' => 'encrypted',
        ];

        $groupMap = [
            'store_logo' => 'branding',
            'store_favicon' => 'branding',
            'invoice_prefix' => 'invoice',
            'invoice_paper_size' => 'invoice',
            'invoice_show_logo' => 'invoice',
            'invoice_show_payment_details' => 'invoice',
            'invoice_auto_email_on' => 'invoice',
            'invoice_footer_note' => 'invoice',
            'invoice_terms' => 'invoice',
            'mail_enabled' => 'mail',
            'mail_driver' => 'mail',
            'mail_host' => 'mail',
            'mail_port' => 'mail',
            'mail_encryption' => 'mail',
            'mail_username' => 'mail',
            'mail_password' => 'mail',
            'mail_from_address' => 'mail',
            'mail_from_name' => 'mail',
            'mail_reply_to' => 'mail',
        ];

        foreach ($data as $key => $value) {
            if ($key === 'settings_tabs') {
                continue;
            }

            if ($key === 'mail_password' && ! filled($value)) {
                continue;
            }

            $setting = Setting::where('key', $key)->first();
            $type = $setting?->type ?? ($typeMap[$key] ?? 'string');
            $group = $setting?->group ?? ($groupMap[$key] ?? 'store');
            $oldFilePath = in_array($key, ['store_logo', 'store_favicon'], true)
                ? $settingsService->get($key)
                : null;

            $settingsService->set($key, $value, $type, $group);

            if (filled($oldFilePath) && $oldFilePath !== $value) {
                Storage::disk('public')->delete($oldFilePath);
            }
        }

        $settingsService->clearCache();

        $refreshed = $settingsService->getAll();
        $refreshed['mail_password'] = '';
        $this->form->fill($refreshed);

        Notification::make()
            ->title(__('Settings saved successfully'))
            ->success()
            ->send();
    }
}
