<?php

namespace App\Filament\Admin\Resources\Uploads\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UploadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->default(null),
             FileUpload::make('file')
                ->required()
                ->disk('public')              
                ->directory('uploads')        
                ->preserveFilenames()        
                ->maxSize(10240),             
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
