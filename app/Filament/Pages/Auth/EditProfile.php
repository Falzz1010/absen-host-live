<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Auth\EditProfile as BaseEditProfile;

class EditProfile extends BaseEditProfile
{
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Akun')
                    ->schema([
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                    ])->columns(2),

                Section::make('Data Pribadi')
                    ->schema([
                        TextInput::make('phone')
                            ->label('No Telepon')
                            ->tel()
                            ->maxLength(20),
                        DatePicker::make('birth_date')
                            ->label('Tanggal Lahir')
                            ->maxDate(now()),
                    ])->columns(2),

                Section::make('Informasi Karyawan (Read-Only)')
                    ->schema([
                        \Filament\Forms\Components\Placeholder::make('role')
                            ->label('Role')
                            ->content(fn () => auth()->user()->getRoleNames()->map(fn($r) => ucfirst($r))->implode(', ')),
                        DatePicker::make('join_date')
                            ->label('Tanggal Masuk')
                            ->disabled(),
                        TextInput::make('cuti')
                            ->label('Sisa Cuti')
                            ->numeric()
                            ->disabled(),
                        TextInput::make('izin')
                            ->label('Sisa Izin')
                            ->numeric()
                            ->disabled(),
                    ])->columns(2),
            ]);
    }
}
