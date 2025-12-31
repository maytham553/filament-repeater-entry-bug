<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RepeaterBugDemo extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected string $view = 'filament.pages.repeater-bug-demo';

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->state([])
            ->components([
                Section::make('RepeatableEntry Bug Demo')
                    ->description('This demonstrates the bug where RepeatableEntry with array data shows empty values')
                    ->schema([
                        RepeatableEntry::make('family_members')
                            ->label('Family Members')
                            ->state([
                                [
                                    'name' => 'John Doe',
                                    'relation' => 'Father',
                                ],
                                [
                                    'name' => 'Jane Doe',
                                    'relation' => 'Mother',
                                ],
                            ])
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Name'),
                                TextEntry::make('relation')
                                    ->label('Relation'),
                            ]),
                    ]),
            ]);
    }
}
