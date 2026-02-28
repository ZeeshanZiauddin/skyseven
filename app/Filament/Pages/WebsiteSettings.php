<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Inerba\DbConfig\AbstractPageSettings;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;

class WebsiteSettings extends AbstractPageSettings
{
    public ?array $data = [];

    protected static ?string $title = 'Website';

    protected function settingName(): string
    {
        return 'website';
    }

    /**
     * Default values
     */
    public function getDefaultData(): array
    {
        return [
            'site_title' => 'Fast Tech',
            'description' => 'We provide web development, media marketing, and IT solutions.',
            'address' => 'Your Company Address Here',
            'phone' => '+92 300 0000000',
            'whatsapp' => '+92 300 0000000',
            'email' => 'info@fasttech.com',
            'facebook' => 'https://facebook.com/',
            'instagram' => 'https://instagram.com/',
            'linkedin' => 'https://linkedin.com/',
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                // Site Info
                Section::make('General Information')
                    ->components([
                        TextInput::make('site_title')
                            ->label('Website Title')
                            ->required(),

                        Textarea::make('description')
                            ->label('Description')
                            ->rows(3),
                    ]),

                // Contact Info
                Section::make('Contact Details')
                    ->components([
                        TextInput::make('address')
                            ->label('Address')
                            ->columnSpanFull(),

                        TextInput::make('phone')
                            ->label('Phone')
                            ->tel(),

                        TextInput::make('whatsapp')
                            ->label('WhatsApp')
                            ->tel(),

                        TextInput::make('email')
                            ->label('Email')
                            ->email(),
                    ])->columns(2),

                // Social Links
                Section::make('Social Media')
                    ->components([
                        TextInput::make('facebook')
                            ->label('Facebook URL'),

                        TextInput::make('instagram')
                            ->label('Instagram URL'),

                        TextInput::make('linkedin')
                            ->label('LinkedIn URL'),
                    ])->columns(2),

            ])
            ->statePath('data');
    }
}