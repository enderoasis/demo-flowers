<?php

namespace App\Filament\Tenant\Pages;

use App\Services\Media\CloudinaryMediaService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;

/**
 * @property-read Schema $form
 */
class ManageSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Настройки';

    protected static ?string $title = 'Настройки магазина';

    protected static ?int $navigationSort = 10;

    protected string $view = 'filament.tenant.pages.manage-settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return tenant() !== null;
    }

    public function mount(): void
    {
        $tenant = tenant();
        abort_unless($tenant, 404);

        $data = $tenant->data ?? [];
        $branding = $data['branding'] ?? [];
        $hero = $data['hero'] ?? [];

        $this->form->fill([
            'shop_name' => $tenant->name,
            'city' => $tenant->city,
            'phone' => $tenant->phone,
            'hero_title' => $hero['title'] ?? null,
            'hero_subtitle' => $hero['subtitle'] ?? null,
            'logo_url' => $branding['logo_url'] ?? null,
            'logo_file' => null,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('shop_name')->label('Название магазина')->required()->maxLength(120),
                TextInput::make('city')->label('Город')->required()->maxLength(120),
                TextInput::make('phone')->label('Телефон')->required()->maxLength(60),
                TextInput::make('hero_title')->label('Заголовок Hero')->maxLength(140),
                TextInput::make('hero_subtitle')->label('Подзаголовок Hero')->maxLength(240),
                TextInput::make('logo_url')
                    ->label('URL логотипа (Cloudinary)')
                    ->url()
                    ->helperText('Или загрузите файл ниже — он будет отправлен в Cloudinary.'),
                FileUpload::make('logo_file')
                    ->label('Загрузить логотип')
                    ->image()
                    ->disk('local')
                    ->directory('tmp/branding')
                    ->visibility('private')
                    ->maxSize(4096),
            ])
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Сохранить')
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                        ])->key('form-actions'),
                    ]),
            ]);
    }

    public function save(): void
    {
        $tenant = tenant();
        abort_unless($tenant, 404);

        $state = $this->form->getState();
        $existingData = $tenant->data ?? [];
        $branding = $existingData['branding'] ?? [];
        $hero = $existingData['hero'] ?? [];

        $logoUrl = $state['logo_url'] ?? ($branding['logo_url'] ?? null);
        $upload = $state['logo_file'] ?? null;

        if (filled($upload)) {
            $relative = is_array($upload) ? ($upload[0] ?? null) : $upload;
            if (filled($relative)) {
                $absolute = Storage::disk('local')->path((string) $relative);
                $logoUrl = app(CloudinaryMediaService::class)->uploadLocalPath(
                    $absolute,
                    'tenants/' . $tenant->slug . '/branding',
                    true,
                    'logo_file'
                );
                Storage::disk('local')->delete((string) $relative);
            }
        }

        $branding['logo_url'] = $logoUrl;
        $hero['title'] = $state['hero_title'] ?? null;
        $hero['subtitle'] = $state['hero_subtitle'] ?? null;

        $tenant->update([
            'name' => $state['shop_name'],
            'city' => $state['city'],
            'phone' => $state['phone'],
            'data' => array_merge($existingData, [
                'branding' => $branding,
                'hero' => $hero,
            ]),
        ]);

        $this->form->fill([
            ...$state,
            'logo_url' => $logoUrl,
            'logo_file' => null,
        ]);

        Notification::make()
            ->title('Настройки обновлены')
            ->success()
            ->send();
    }
}
