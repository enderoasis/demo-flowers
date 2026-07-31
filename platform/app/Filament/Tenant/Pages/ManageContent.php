<?php

namespace App\Filament\Tenant\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/**
 * @property-read Schema $form
 */
class ManageContent extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'Контент и SEO';

    protected static ?string $title = 'Контент и SEO';

    protected static ?int $navigationSort = 11;

    protected string $view = 'filament.tenant.pages.manage-content';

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

        $payload = $tenant->data ?? [];
        $content = $payload['content'] ?? [];
        $seo = $payload['seo'] ?? [];

        $this->form->fill([
            'contact_title_ru' => $this->loadField($content, 'contact', 'ru', 'title'),
            'contact_body_ru' => $this->loadField($content, 'contact', 'ru', 'body'),
            'contact_title_kk' => $this->loadField($content, 'contact', 'kk', 'title'),
            'contact_body_kk' => $this->loadField($content, 'contact', 'kk', 'body'),
            'delivery_title_ru' => $this->loadField($content, 'delivery', 'ru', 'title'),
            'delivery_body_ru' => $this->loadField($content, 'delivery', 'ru', 'body'),
            'delivery_title_kk' => $this->loadField($content, 'delivery', 'kk', 'title'),
            'delivery_body_kk' => $this->loadField($content, 'delivery', 'kk', 'body'),
            'payment_title_ru' => $this->loadField($content, 'payment', 'ru', 'title'),
            'payment_body_ru' => $this->loadField($content, 'payment', 'ru', 'body'),
            'payment_title_kk' => $this->loadField($content, 'payment', 'kk', 'title'),
            'payment_body_kk' => $this->loadField($content, 'payment', 'kk', 'body'),
            'seo_home_title' => $seo['home']['title'] ?? null,
            'seo_home_description' => $seo['home']['description'] ?? null,
            'seo_delivery_title' => $seo['delivery']['title'] ?? null,
            'seo_delivery_description' => $seo['delivery']['description'] ?? null,
            'seo_contact_title' => $seo['contact']['title'] ?? null,
            'seo_contact_description' => $seo['contact']['description'] ?? null,
            'seo_payment_title' => $seo['payment']['title'] ?? null,
            'seo_payment_description' => $seo['payment']['description'] ?? null,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Контакты')->description('Пустые поля — демо-текст из шаблона витрины.')->schema([
                    TextInput::make('contact_title_ru')->label('Заголовок (рус)')->maxLength(140),
                    Textarea::make('contact_body_ru')->label('Текст (рус)')->rows(4)->maxLength(4000),
                    TextInput::make('contact_title_kk')->label('Заголовок (қаз)')->maxLength(140),
                    Textarea::make('contact_body_kk')->label('Текст (қаз)')->rows(4)->maxLength(4000),
                ]),
                Section::make('Доставка')->schema([
                    TextInput::make('delivery_title_ru')->label('Заголовок (рус)')->maxLength(140),
                    Textarea::make('delivery_body_ru')->label('Текст (рус)')->rows(4)->maxLength(4000),
                    TextInput::make('delivery_title_kk')->label('Заголовок (қаз)')->maxLength(140),
                    Textarea::make('delivery_body_kk')->label('Текст (қаз)')->rows(4)->maxLength(4000),
                ]),
                Section::make('Оплата')->schema([
                    TextInput::make('payment_title_ru')->label('Заголовок (рус)')->maxLength(140),
                    Textarea::make('payment_body_ru')->label('Текст (рус)')->rows(4)->maxLength(4000),
                    TextInput::make('payment_title_kk')->label('Заголовок (қаз)')->maxLength(140),
                    Textarea::make('payment_body_kk')->label('Текст (қаз)')->rows(4)->maxLength(4000),
                ]),
                Section::make('SEO')->schema([
                    TextInput::make('seo_home_title')->label('Home title')->maxLength(160),
                    TextInput::make('seo_home_description')->label('Home description')->maxLength(255),
                    TextInput::make('seo_delivery_title')->label('Delivery title')->maxLength(160),
                    TextInput::make('seo_delivery_description')->label('Delivery description')->maxLength(255),
                    TextInput::make('seo_contact_title')->label('Contact title')->maxLength(160),
                    TextInput::make('seo_contact_description')->label('Contact description')->maxLength(255),
                    TextInput::make('seo_payment_title')->label('Payment title')->maxLength(160),
                    TextInput::make('seo_payment_description')->label('Payment description')->maxLength(255),
                ]),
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
        $payload = $tenant->data ?? [];

        $tenant->update([
            'data' => array_merge($payload, [
                'content' => [
                    'contact' => $this->buildLocaleContent($state, 'contact'),
                    'delivery' => $this->buildLocaleContent($state, 'delivery'),
                    'payment' => $this->buildLocaleContent($state, 'payment'),
                ],
                'seo' => [
                    'home' => [
                        'title' => $state['seo_home_title'] ?? null,
                        'description' => $state['seo_home_description'] ?? null,
                    ],
                    'delivery' => [
                        'title' => $state['seo_delivery_title'] ?? null,
                        'description' => $state['seo_delivery_description'] ?? null,
                    ],
                    'contact' => [
                        'title' => $state['seo_contact_title'] ?? null,
                        'description' => $state['seo_contact_description'] ?? null,
                    ],
                    'payment' => [
                        'title' => $state['seo_payment_title'] ?? null,
                        'description' => $state['seo_payment_description'] ?? null,
                    ],
                ],
            ]),
        ]);

        Notification::make()
            ->title('Контент и SEO обновлены')
            ->success()
            ->send();
    }

    /**
     * @param  array<string, mixed>  $content
     */
    private function loadField(array $content, string $page, string $locale, string $field): ?string
    {
        $localized = data_get($content, "{$page}.{$locale}.{$field}");
        if (filled($localized)) {
            return (string) $localized;
        }

        if ($locale === 'ru') {
            $legacy = data_get($content, "{$page}.{$field}");
            if (filled($legacy)) {
                return (string) $legacy;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $state
     * @return array<string, array<string, string|null>>
     */
    private function buildLocaleContent(array $state, string $page): array
    {
        return [
            'ru' => [
                'title' => $state["{$page}_title_ru"] ?? null,
                'body' => $state["{$page}_body_ru"] ?? null,
            ],
            'kk' => [
                'title' => $state["{$page}_title_kk"] ?? null,
                'body' => $state["{$page}_body_kk"] ?? null,
            ],
        ];
    }
}
