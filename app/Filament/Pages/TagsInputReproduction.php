<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\TagsInput;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

class TagsInputReproduction extends Page
{
    protected string $view = 'filament.pages.tags-input-reproduction';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TagsInput::make('tags')
                    ->default(['Example'])
                    ->disabled(),
            ])
            ->statePath('data');
    }
}
