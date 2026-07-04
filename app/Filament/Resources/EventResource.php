<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Models\Event;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Events Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()->schema([
                    Forms\Components\Section::make('Event Details')
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),

                            Forms\Components\TextInput::make('slug')
                                ->required()
                                ->unique(Event::class, 'slug', ignoreRecord: true)
                                ->maxLength(255),

                            Forms\Components\Select::make('category')
                                ->options([
                                    'conference' => 'Conference',
                                    'workshop' => 'Workshop',
                                    'webinar' => 'Webinar',
                                    'meetup' => 'Meetup',
                                ])
                                ->searchable()
                                ->required(),

                            Forms\Components\Select::make('status')
                                ->options([
                                    'draft' => 'Draft',
                                    'published' => 'Published',
                                    'cancelled' => 'Cancelled',
                                ])
                                ->default('draft')
                                ->required(),

                            Forms\Components\RichEditor::make('description')
                                ->columnSpanFull(),
                        ])->columns(2),

                    Forms\Components\Section::make('Schedule & Location')
                        ->schema([
                            Forms\Components\DatePicker::make('date'),
                            Forms\Components\TimePicker::make('time'),
                            Forms\Components\TextInput::make('location')
                                ->maxLength(255)
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('google_maps_url')
                                ->label('Google Maps URL')
                                ->url()
                                ->maxLength(255)
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('registration_url')
                                ->label('Registration URL')
                                ->url()
                                ->maxLength(255)
                                ->columnSpanFull(),
                        ])->columns(2),
                ])->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()->schema([
                    Forms\Components\Section::make('Visibility')
                        ->schema([
                            Forms\Components\Toggle::make('featured')
                                ->default(false),
                        ]),
                        
                    Forms\Components\Section::make('Media')
                        ->schema([
                            Forms\Components\FileUpload::make('thumbnail')
                                ->image()
                                ->directory('events/thumbnails')
                                ->imageEditor(),
                            Forms\Components\FileUpload::make('banner')
                                ->image()
                                ->directory('events/banners')
                                ->imageEditor(),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('category')
                    ->searchable()
                    ->sortable()
                    ->badge(),
                Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('time')
                    ->time('h:i A'),
                Tables\Columns\SelectColumn::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'cancelled' => 'Cancelled',
                    ])
                    ->sortable(),
                Tables\Columns\IconColumn::make('featured')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'conference' => 'Conference',
                        'workshop' => 'Workshop',
                        'webinar' => 'Webinar',
                        'meetup' => 'Meetup',
                    ]),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'cancelled' => 'Cancelled',
                    ]),
                Tables\Filters\TernaryFilter::make('featured'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
