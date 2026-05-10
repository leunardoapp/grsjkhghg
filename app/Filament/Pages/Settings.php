<?php

namespace App\Filament\Pages;

use App\Services\SettingService;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class Settings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $view = 'filament.pages.settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->data = [
            'grs_host_url' => SettingService::get('grs_host_url'),
            'grs_client_token' => SettingService::get('grs_client_token'),
            'zarinpal_merchant_id' => SettingService::get('zarinpal_merchant_id'),
            'kavenegar_api_key' => SettingService::get('kavenegar_api_key'),
        ];

        $this->form->fill($this->data);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('GRS API Configuration')
                    ->schema([
                        TextInput::make('grs_host_url')
                            ->label('GRS Host URL')
                            ->placeholder('https://api.eghamat24.com')
                            ->required(),
                        TextInput::make('grs_client_token')
                            ->label('GRS Client Token')
                            ->password()
                            ->revealable()
                            ->required(),
                    ]),
                Section::make('Payment Gateway (ZarinPal)')
                    ->schema([
                        TextInput::make('zarinpal_merchant_id')
                            ->label('Merchant ID')
                            ->required(),
                    ]),
                Section::make('SMS Gateway (Kavenegar)')
                    ->schema([
                        TextInput::make('kavenegar_api_key')
                            ->label('API Key')
                            ->password()
                            ->revealable()
                            ->required(),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('filament-panels::resources/pages/edit-record.form.actions.save.label'))
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            SettingService::set($key, $value);
        }

        Notification::make()
            ->title('Settings saved successfully!')
            ->success()
            ->send();
    }
}
