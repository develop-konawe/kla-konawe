<?php

namespace App\Filament\Resources\Organizations\Schemas;

use App\Models\Organization;
use App\Services\OrpegService;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class OrganizationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')
                    ->label('Jenis Lembaga')
                    ->options(Organization::TYPE_OPTIONS)
                    ->default(Organization::TYPE_PEMDA)
                    ->required()
                    ->live()
                    ->formatStateUsing(fn (?string $state): string => Organization::normalizeType($state))
                    ->afterStateUpdated(function (?string $state, ?string $old, Set $set): void {
                        $wasPemda = Organization::isPemdaType($old);
                        $isPemda = Organization::isPemdaType($state);

                        if ($wasPemda !== $isPemda) {
                            $set('orpeg_unit_id', null);
                            $set('name', null);
                            $set('code', null);
                        }
                    })
                    ->helperText('Pilih Pemerintah Daerah Kab. Konawe untuk memilih langsung OPD / Badan / Kecamatan dari API Orpeg.'),

                Select::make('orpeg_unit_id')
                    ->label('Nama OPD / Lembaga Gugus Tugas')
                    ->placeholder('Pilih OPD / Badan / Kecamatan dari API Orpeg...')
                    ->searchable()
                    ->live()
                    ->dehydrated(false)
                    ->visible(fn (Get $get): bool => Organization::isPemdaType($get('type')))
                    ->required(fn (Get $get): bool => Organization::isPemdaType($get('type')))
                    ->options(function (?Organization $record): array {
                        $options = app(OrpegService::class)->getUnitsForSelect();

                        if ($record && Organization::isPemdaType($record->type)) {
                            $matchedId = app(OrpegService::class)->findUnitIdByCodeOrName($record->code, $record->name);
                            if ($matchedId === null && filled($record->name)) {
                                $fallbackKey = filled($record->code) ? $record->code : '__existing__';
                                $label = filled($record->code) ? "{$record->name} ({$record->code})" : $record->name;
                                $options = [$fallbackKey => $label] + $options;
                            }
                        }

                        return $options;
                    })
                    ->afterStateHydrated(function (Select $component, ?Organization $record): void {
                        if (! $record || ! Organization::isPemdaType($record->type)) {
                            return;
                        }

                        $matchedId = app(OrpegService::class)->findUnitIdByCodeOrName($record->code, $record->name);

                        if ($matchedId !== null) {
                            $component->state($matchedId);
                        } elseif (filled($record->name)) {
                            $component->state(filled($record->code) ? $record->code : '__existing__');
                        }
                    })
                    ->afterStateUpdated(function (?string $state, Set $set): void {
                        $unit = app(OrpegService::class)->findUnitById($state);

                        if ($unit !== null) {
                            $set('name', trim((string) ($unit['nama_unit'] ?? '')));
                            $set('code', trim((string) ($unit['id_unit'] ?? '')));
                        }
                    })
                    ->helperText('Daftar OPD, Badan, dan Kecamatan diambil dari API Orpeg Pemkab Konawe. Kode unit akan terisi otomatis.'),

                TextInput::make('name')
                    ->label('Nama OPD / Lembaga Gugus Tugas')
                    ->hidden(fn (Get $get): bool => Organization::isPemdaType($get('type')))
                    ->dehydratedWhenHidden()
                    ->required(fn (Get $get): bool => ! Organization::isPemdaType($get('type')))
                    ->dehydrateStateUsing(function (?string $state, Get $get): ?string {
                        if (Organization::isPemdaType($get('type'))) {
                            $unit = app(OrpegService::class)->findUnitById($get('orpeg_unit_id'));
                            if ($unit !== null && filled($unit['nama_unit'] ?? null)) {
                                return trim((string) $unit['nama_unit']);
                            }
                        }

                        return $state;
                    })
                    ->placeholder('Contoh: Kepolisian Resor Konawe / Forum Anak Konawe')
                    ->helperText('Nama resmi instansi vertikal atau organisasi/lembaga masyarakat mitra KLA.'),

                TextInput::make('code')
                    ->label('Kode / Singkatan')
                    ->unique(table: Organization::class, column: 'code', ignoreRecord: true)
                    ->readOnly(fn (Get $get): bool => Organization::isPemdaType($get('type')))
                    ->dehydrateStateUsing(function (?string $state, Get $get): ?string {
                        if (Organization::isPemdaType($get('type'))) {
                            $unit = app(OrpegService::class)->findUnitById($get('orpeg_unit_id'));
                            if ($unit !== null && filled($unit['id_unit'] ?? null)) {
                                return trim((string) $unit['id_unit']);
                            }
                        }

                        return filled($state) ? trim($state) : null;
                    })
                    ->placeholder(fn (Get $get): string => Organization::isPemdaType($get('type'))
                        ? 'Terisi otomatis dari API Orpeg (misal: D0024)'
                        : 'Contoh: POLRES / FAK')
                    ->helperText(fn (Get $get): string => Organization::isPemdaType($get('type'))
                        ? 'Kode unit resmi otomatis dari API Orpeg Pemkab Konawe.'
                        : 'Singkatan nama lembaga untuk kemudahan identifikasi.'),

                Toggle::make('is_active')
                    ->label('Anggota Aktif Gugus Tugas KLA')
                    ->default(true)
                    ->helperText('Hanya instansi aktif yang dapat dipilih sebagai penanggung jawab layanan & fasilitas.'),

                TextInput::make('phone')
                    ->label('Telepon Kantor / Call Center')
                    ->tel()
                    ->placeholder('Contoh: (0408) 2421xxx')
                    ->helperText('Nomor kontak resmi instansi.'),

                TextInput::make('email')
                    ->label('Email Resmi')
                    ->email()
                    ->placeholder('Contoh: kontak@dp3a.konawekab.go.id'),

                Textarea::make('address')
                    ->label('Alamat Kantor Instansi')
                    ->columnSpanFull()
                    ->placeholder('Contoh: Kompleks Perkantoran Pemkab Konawe, Unaaha')
                    ->helperText('Alamat kantor fisik instansi.'),
            ]);
    }
}
