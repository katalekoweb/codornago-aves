<?php

namespace App\Filament\Resources\FeedStocks\Schemas;

use App\Models\FeedStock;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FeedStockInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificação')
                    ->schema([
                        TextEntry::make('farm.name')
                            ->label('Exploração'),
                        TextEntry::make('feed.name')
                            ->label('Ração'),
                        TextEntry::make('feed.feedType.name')
                            ->label('Tipo de Ração')
                            ->badge()
                            ->placeholder('—'),
                        TextEntry::make('stock_status')
                            ->label('Estado do Stock')
                            ->badge()
                            ->state(function (FeedStock $record): string {
                                if ((float) $record->quantity_kg <= 0) {
                                    return 'Esgotado';
                                }

                                if ((float) $record->quantity_kg <= (float) $record->minimum_quantity_kg) {
                                    return 'Abaixo do mínimo';
                                }

                                return 'Normal';
                            })
                            ->color(function (FeedStock $record): string {
                                if ((float) $record->quantity_kg <= 0) {
                                    return 'danger';
                                }

                                if ((float) $record->quantity_kg <= (float) $record->minimum_quantity_kg) {
                                    return 'warning';
                                }

                                return 'success';
                            }),
                    ])
                    ->columns(2),

                Section::make('Níveis de Stock')
                    ->schema([
                        TextEntry::make('quantity_kg')
                            ->label('Quantidade Atual')
                            ->numeric(decimalPlaces: 2)
                            ->suffix(' kg'),
                        TextEntry::make('minimum_quantity_kg')
                            ->label('Quantidade Mínima')
                            ->numeric(decimalPlaces: 2)
                            ->suffix(' kg'),
                        TextEntry::make('estimated_value')
                            ->label('Valor Estimado em Stock')
                            ->state(function (FeedStock $record): ?float {
                                $price = $record->feed?->unit_price_per_kg;

                                if ($price === null) {
                                    return null;
                                }

                                return (float) $record->quantity_kg * (float) $price;
                            })
                            ->money('AOA', locale: 'pt_AO')
                            ->placeholder('—'),
                    ])
                    ->columns(3),

                Section::make('Registo')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Criado em')
                            ->dateTime('d/m/Y H:i'),
                        TextEntry::make('updated_at')
                            ->label('Atualizado em')
                            ->dateTime('d/m/Y H:i'),
                    ])
                    ->columns(2),
            ]);
    }
}
