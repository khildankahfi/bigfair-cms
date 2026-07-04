<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-8-tooth';
    protected static ?string $navigationGroup = 'Configuration';
    protected static ?string $navigationLabel = 'Global Settings';
    protected static ?string $modelLabel = 'Setting';
    protected static ?string $pluralModelLabel = 'Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()->schema([
                    Forms\Components\Section::make('General Settings')
                        ->schema([
                            Forms\Components\TextInput::make('site_name')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\ColorPicker::make('primary_color')
                                ->required(),
                            Forms\Components\TextInput::make('footer_text')
                                ->maxLength(255)
                                ->columnSpanFull(),
                        ])->columns(2),

                    Forms\Components\Section::make('SEO Settings')
                        ->schema([
                            Forms\Components\TextInput::make('seo_meta_title')
                                ->label('Meta Title')
                                ->maxLength(255),
                            Forms\Components\Textarea::make('seo_meta_description')
                                ->label('Meta Description')
                                ->rows(3)
                                ->columnSpanFull(),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()->schema([
                    Forms\Components\Section::make('Branding')
                        ->schema([
                            Forms\Components\FileUpload::make('logo')
                                ->image()
                                ->directory('settings')
                                ->imageEditor(),
                            Forms\Components\FileUpload::make('favicon')
                                ->image()
                                ->directory('settings')
                                ->imageEditor()
                                ->imageCropAspectRatio('1:1'),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo'),
                Tables\Columns\TextColumn::make('site_name')
                    ->searchable(),
                Tables\Columns\ColorColumn::make('primary_color'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // Disable bulk delete since we want a singleton
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return Setting::count() === 0;
    }
}
