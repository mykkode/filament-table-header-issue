<?php

namespace App\Filament\Resources\Articles\Tables;

use App\Models\Tag;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('body')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('Tag Category')
                    ->options([
                        'news' => 'news',
                        'lifestyle' => 'lifestyle',
                    ])->modifyQueryUsing(function ($query) {
                        // We don't actually want to table rows, this is just a test
                        return $query;
                    }),
                // THIS ONE HAS THE ISSUE
                SelectFilter::make('Not Working Tags')
                    ->options(function ($livewire) {
                        $tagCategory = $livewire->getTable()->getFilter('Tag Category')->getState()['value'] ?? null;
                        return Tag::where('category', $tagCategory)->pluck('title', 'id');

                    })->modifyQueryUsing(function ($query) {
                        // We don't actually want to table rows, this is just a test
                        return $query;
                    }),
                // This one works
                SelectFilter::make('Tag')
                    ->relationship('tags', 'title', function ($livewire, $query) {
                        $tagCategory = $livewire->getTable()->getFilter('Tag Category')->getState()['value'] ?? null;
                        return $query->where('category', $tagCategory);

                    })->modifyQueryUsing(function ($query) {
                        // We don't actually want to table rows, this is just a test
                        return $query;
                    })
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->deferFilters(false)
            ->filtersLayout(FiltersLayout::AboveContent);
    }
}
