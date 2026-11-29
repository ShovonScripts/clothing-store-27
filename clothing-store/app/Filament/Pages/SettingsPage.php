<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Enums\NavigationGroup;
use App\Models\Setting;
use App\Services\SettingsService;
use Filament\Forms\Components\FileUpload;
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

    protected static string | \UnitEnum | null $navigationGroup = NavigationGroup::Settings;

    protected static ?string $title = 'Settings';

    protected static ?int $navigationSort = 1;

    public ?array $data = [];

    public function mount(SettingsService $settingsService): void
    {
        $this->form->fill($settingsService->getAll());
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
                    ]),
            ]);
    }

    public function save(SettingsService $settingsService): void
    {
        Gate::authorize('manage_settings');

        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            if ($key === 'settings_tabs') {
                continue;
            }

            $setting = Setting::where('key', $key)->first();
            $type = $setting?->type ?? 'string';
            $group = $setting?->group ?? (in_array($key, ['store_logo', 'store_favicon'], true) ? 'branding' : 'store');
            $oldFilePath = in_array($key, ['store_logo', 'store_favicon'], true)
                ? $settingsService->get($key)
                : null;

            $settingsService->set($key, $value, $type, $group);

            if (filled($oldFilePath) && $oldFilePath !== $value) {
                Storage::disk('public')->delete($oldFilePath);
            }
        }

        $settingsService->clearCache();

        Notification::make()
            ->title(__('Settings saved successfully'))
            ->success()
            ->send();
    }

}
