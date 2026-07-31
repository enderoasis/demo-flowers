<?php

namespace App\Filament\MissionControl\Pages;

use App\Services\DemoProvisioningRunner;
use App\Services\DemoProvisioningService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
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
class DemoGenerator extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $navigationLabel = 'Генератор демо';

    protected static ?string $title = 'Генератор демо';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.mission-control.pages.demo-generator';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public ?string $lastDemoUrl = null;

    public ?string $lastMetadataPath = null;

    public ?int $lastProvisioningRunId = null;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $lastMetadata = null;

    public function mount(): void
    {
        $this->form->fill([
            'primary_color' => '#e91e63',
            'secondary_color' => '#6d4c41',
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('shop_name')->label('Название магазина')->required()->maxLength(120),
                TextInput::make('city')->label('Город')->required()->maxLength(120),
                TextInput::make('phone')->label('Телефон')->required()->maxLength(60),
                TextInput::make('whatsapp')->label('WhatsApp')->maxLength(60),
                TextInput::make('email')->label('Email')->email()->maxLength(120),
                TextInput::make('address')->label('Адрес')->maxLength(255),
                TextInput::make('instagram')->label('Instagram')->maxLength(120),
                TextInput::make('facebook')->label('Facebook')->maxLength(120),
                TextInput::make('primary_color')->label('Основной цвет')->required()->maxLength(16),
                TextInput::make('secondary_color')->label('Дополнительный цвет')->required()->maxLength(16),
                TextInput::make('working_hours')->label('Часы работы')->maxLength(255),
                TextInput::make('logo_url')->label('URL логотипа')->url()->maxLength(255),
                TextInput::make('delivery_info')->label('Информация о доставке')->maxLength(255)->columnSpanFull(),
                Textarea::make('short_description')->label('Короткое описание')->maxLength(300)->columnSpanFull(),
                TextInput::make('hero_title')->label('Заголовок Hero')->maxLength(120),
                TextInput::make('hero_subtitle')->label('Подзаголовок Hero')->maxLength(200),
                TextInput::make('featured_products')->label('Избранные товары (через запятую)')->maxLength(1000)->columnSpanFull(),
                TextInput::make('initial_categories')->label('Начальные категории (через запятую)')->maxLength(1000)->columnSpanFull(),
            ])
            ->columns(2)
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('generate')
                    ->footer([
                        Actions::make([
                            Action::make('generate')
                                ->label('Сгенерировать и провижинить')
                                ->submit('generate'),
                        ])->key('form-actions'),
                    ]),
            ]);
    }

    public function generate(
        DemoProvisioningService $provisioningService,
        DemoProvisioningRunner $provisioningRunner
    ): void {
        $validated = $this->form->getState();
        $metadata = $provisioningService->buildMetadata($validated);

        $storagePath = sprintf(
            'demo-metadata/%s.json',
            now()->format('Ymd_His') . '_' . $metadata['slug']
        );

        Storage::disk('local')->put(
            $storagePath,
            json_encode($metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        [$tenant, $run] = $provisioningRunner->run($metadata, $storagePath);

        $this->lastDemoUrl = $metadata['provisioning']['demo_url'] ?? null;
        $this->lastMetadataPath = $storagePath;
        $this->lastProvisioningRunId = $run->id;
        $this->lastMetadata = $metadata;

        Notification::make()
            ->title('Демо создано')
            ->body("Tenant #{$tenant->id}. URL: {$this->lastDemoUrl}")
            ->success()
            ->send();
    }
}
