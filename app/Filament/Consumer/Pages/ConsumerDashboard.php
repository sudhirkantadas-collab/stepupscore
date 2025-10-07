<?php

namespace App\Filament\Consumer\Pages;

use App\Filament\Consumer\Pages\Auth\EditProfile;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Auth;
use BackedEnum;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\EditAction;

class ConsumerDashboard extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-document-text';
    protected string $view = 'filament.consumer.pages.consumer-dashboard';
    protected static ?string $navigationLabel = 'My Profile';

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
            'date_of_birth' => $this->consumer->date_of_birth
                ? $this->consumer->date_of_birth->format('d-m-Y')
                : null,
            'gender' => $this->consumer->gender,
            'occupation' => $this->consumer->occupation,
            'nominee_name' => $this->consumer->nominee_name,
            'nominee_dob' => $this->consumer->nominee_dob
                ? $this->consumer->nominee_dob->format('d-m-Y')
                : null,
            'nominee_relation' => $this->consumer->nominee_relation,
            'aadhaar_number' => $this->consumer->aadhaar_number,
            'aadhaar_document' => $this->consumer->aadhaar_document,
            'pan_number' => $this->consumer->pan_number,
            'pan_document' => $this->consumer->pan_document,
            'other_document_name' => $this->consumer->other_document_name,
            'other_document_file' => $this->consumer->other_document_file,
            'is_verified' => $this->consumer->is_verified ? 1 : 0,
        ];
        $this->form->fill($this->data);
    }


    protected function getFormSchema(): array
    {
        return [
            Tabs::make('Consumer Info')
                ->tabs([
                    Tabs\Tab::make('Profile Info')
                        ->icon('heroicon-o-user') // Icon for the 'Profile Info' tab

                        ->components([
                            Section::make('Personal Details') // Title for the section
                                ->description('Basic information about the consumer.') // Optional description
                                ->icon('heroicon-o-identification')
                                ->columns(2)
                                ->schema([

                                    TextInput::make('first_name')->disabled(),
                                    TextInput::make('last_name')->disabled(),
                                    TextInput::make('email_id')->disabled(),
                                    TextInput::make('mobile_number')->disabled(),
                                ])->columnSpanFull(),

                            Section::make('Additional Information') // New section for more details
                                ->description('Further demographic and occupational details.')
                                ->icon('heroicon-o-information-circle')
                                ->columns(3)
                                ->schema([
                                    TextInput::make('city')->disabled(),
                                    TextInput::make('state')->disabled(),
                                    TextInput::make('address')->disabled(),
                                    TextInput::make('pin_code')->disabled(),
                                    TextInput::make('date_of_birth')->disabled(),
                                    TextInput::make('gender')->disabled(),
                                    TextInput::make('occupation')->disabled(),
                                ]),
                            Section::make('Nominee Details') // Section for nominee information
                                ->description('Information regarding the consumer\'s nominee.')
                                ->icon('heroicon-o-users') // Icon for Nominee Details
                                ->columns(3)
                                ->schema([
                                    TextInput::make('nominee_name')->disabled(),
                                    TextInput::make('nominee_dob')->disabled(),
                                    TextInput::make('nominee_relation')->disabled(),
                                ]),
                            Section::make('Verification Status') // Section for verification
                                ->description('Current verification status of the consumer.')
                                ->icon('heroicon-o-check-circle') // Icon for Verification Status
                                ->columns(1) // Single column for the toggle button
                                ->schema([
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
                        ]),
                    Tabs\Tab::make('Uploaded Documents')
                        ->icon('heroicon-o-document-duplicate') // Icon for the 'Uploaded Documents' tab

                        ->schema([
                            Section::make('Identity Documents') // Section for document uploads
                                ->description('Uploaded identity and other supporting documents.')
                                ->icon('heroicon-o-paper-clip') // Icon for Identity Documents
                                ->columns(2)
                                ->schema([
                                    TextInput::make('aadhaar_number')->label('Uploaded Adhar Number')->disabled(),

                                    FileUpload::make('aadhaar_document')->label('Uploaded AdharCard')->disk('public')->disabled()->downloadable()->openable(),

                                    TextInput::make('pan_number')->label('Uploaded Pan Number')->disabled(),
                                    FileUpload::make('pan_document')->label('Uploaded PanCard')->disk('public')->disabled()->downloadable()->openable(),

                                    TextInput::make('other_document_name')->label('Uploaded Extra Document Name')->disabled(),
                                    FileUpload::make('other_document_file')->label('Uploaded Extra Document')->disk('public')->disabled()->downloadable()->openable(),
                                ]),
                        ]),
                ]),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->label('Edit Your Details')
                ->url(EditProfile::getUrl())
                ->icon(HeroIcon::PencilSquare)
        ];
    }

    protected function getFormStatePath(): string
    {
        return 'data';
    }
}
