<?php

namespace App\Filament\Pages;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Pages\Page;

class RepeaterBugDemo extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.repeater-bug-demo';

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->state([])
            ->schema([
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
