<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Support\Facades\Hash;
use Filament\Notifications\Notification;

class MyProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static ?string $navigationLabel = 'Profil Saya';
    protected static ?string $title = 'Profil Saya';
    protected static string $view = 'filament.pages.my-profile';
    protected static ?int $navigationSort = 3;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(auth()->user()->toArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Akun')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        TextInput::make('new_password')
                            ->label('Password Baru (Isi jika ingin ganti)')
                            ->password()
                            ->nullable()
                            ->revealable()
                            ->dehydrated(false),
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

                Section::make('Informasi Karyawan (Hanya Baca)')
                    ->schema([
                        TextInput::make('roles.name')
                            ->label('Role')
                            ->disabled()
                            ->formatStateUsing(fn ($state) => ucfirst(is_array($state) ? implode(', ', $state) : $state)),
                        DatePicker::make('join_date')
                            ->label('Tanggal Masuk')
                            ->disabled(),
                        TextInput::make('cuti')
                            ->label('Sisa Cuti (Hari)')
                            ->numeric()
                            ->disabled(),
                        TextInput::make('izin')
                            ->label('Sisa Izin (Hari)')
                            ->numeric()
                            ->disabled(),
                    ])->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        
        $user = auth()->user();
        
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'] ?? $user->phone;
        $user->birth_date = $data['birth_date'] ?? $user->birth_date;

        if (!empty($data['new_password'])) {
            $user->password = Hash::make($data['new_password']);
        }

        $user->save();

        Notification::make()
            ->title('Profil Berhasil Diperbarui')
            ->success()
            ->send();
    }
}
