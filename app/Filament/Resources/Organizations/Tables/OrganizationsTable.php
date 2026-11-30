<?php

namespace App\Filament\Resources\Organizations\Tables;

use App\Models\Organization;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrganizationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Kode Unit')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nama Organisasi / OPD')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),
                TextColumn::make('type')
                    ->label('Jenis Lembaga')
                    ->badge()
                    ->color(fn (?string $state): string => match (Organization::normalizeType($state)) {
                        Organization::TYPE_PEMDA => 'success',
                        Organization::TYPE_VERTIKAL => 'info',
                        Organization::TYPE_MITRA => 'warning',
                    })
                    ->formatStateUsing(fn (?string $state): string => Organization::getTypeLabel($state))
                    ->sortable(),
                TextColumn::make('phone')
                    ->label('Telepon / Kontak')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->placeholder('-'),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Jenis Lembaga')
                    ->options(Organization::TYPE_OPTIONS)
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;

                        if (blank($value)) {
                            return $query;
                        }

                        if ($value === Organization::TYPE_PEMDA) {
                            return $query->whereIn('type', Organization::PEMDA_TYPES);
                        }

                        if ($value === Organization::TYPE_MITRA) {
                            return $query->whereIn('type', [Organization::TYPE_MITRA, 'lsm']);
                        }

                        return $query->where('type', $value);
                    }),
                TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
