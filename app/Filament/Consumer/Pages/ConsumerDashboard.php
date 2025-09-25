<?php

namespace App\Filament\Consumer\Pages;

use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Auth;
use BackedEnum;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

class ConsumerDashboard extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-document-text';
    protected string $view = 'filament.consumer.pages.consumer-dashboard';
    protected static ?string $navigationLabel = 'My Profile';
    protected static ?int $navigationSort = 1;

    public $consumer;
    public array $data = [];

    public function mount(): void
    {
        $this->consumer = Auth::user(); // logged-in consumer

        $this->data = [
            'first_name' => $this->consumer->first_name,
            'last_name' => $this->consumer->last_name,
            'email_id' => $this->consumer->email_id,
            'mobile_number' => $this->consumer->mobile_number,
            'city' => $this->consumer->city,
            'state' => $this->consumer->state,
            'address' => $this->consumer->address,
            'pin_code' => $this->consumer->pin_code,
            'date_of_birth' => $this->consumer->date_of_birth,
            'gender' => $this->consumer->gender,
            'occupation' => $this->consumer->occupation,
            'nominee_name' => $this->consumer->nominee_name,
            'nominee_dob' => $this->consumer->nominee_dob,
            'nominee_relation' => $this->consumer->nominee_relation,
            'aadhaar_number' => $this->consumer->aadhaar_number,
            'adhar_document' => $this->consumer->adhar_document,
            'pan_number' => $this->consumer->pan_number,
            'pan_document' => $this->consumer->pan_document,
            'other_document_name' => $this->consumer->other_document_name,
            'other_document_file' => $this->consumer->other_document_file,
            'is_verified' => $this->consumer->is_verified ? '✅ Verified' : '❌ Pending',
        ];
    }


    protected function getFormSchema(): array
    {
        return [
            Tabs::make('Consumer Info')
                ->tabs([
                    Tabs\Tab::make('Profile Info')
                        ->schema([
                            TextInput::make('first_name')->disabled(),
                            TextInput::make('last_name')->disabled(),
                            TextInput::make('email_id')->disabled(),
                            TextInput::make('mobile_number')->disabled(),
                            TextInput::make('city')->disabled(),
                            TextInput::make('state')->disabled(),
                            TextInput::make('address')->disabled(),
                            TextInput::make('pin_code')->disabled(),
                            TextInput::make('date_of_birth')->disabled(),
                            TextInput::make('gender')->disabled(),
                            TextInput::make('occupation')->disabled(),
                            TextInput::make('nominee_name')->disabled(),
                            TextInput::make('nominee_dob')->disabled(),
                            TextInput::make('nominee_relation')->disabled(),
                            ToggleButtons::make('is_verified')
                                ->label('Verification Status')
                                ->options([
                                    1 => '✅ Verified',
                                    0 => '❌ Pending',
                                ])
                                ->colors([
                                    1 => 'success', // green for verified
                                    0 => 'danger',  // red for pending
                                ])
                                ->inline()
                                ->disabled(),
                        ]),
                    Tabs\Tab::make('Uploaded Documents')
                        ->schema([
                            FileUpload::make('adhar_document')->disk('public')->disabled()->downloadable()->openable(),
                            FileUpload::make('pan_document')->disk('public')->disabled()->downloadable()->openable(),
                            FileUpload::make('other_document_file')->disk('public')->disabled()->downloadable()->openable(),
                        ]),
                ]),
        ];
    }
}
