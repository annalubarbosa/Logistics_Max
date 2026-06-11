<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProdutoResource\Pages;
use App\Filament\Resources\ProdutoResource\RelationManagers;
use App\Models\Produto;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProdutoResource extends Resource
{
    protected static ?string $model = Produto::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                TextInput::make('nome')
                    ->label('Nome')
                    ->required(),

                TextInput::make('fabricante')
                    ->label('Fabricante')
                    ->required(),

                TextInput::make('preco')
                    ->label('Preço')
                    ->numeric()
                    ->required(),

               
                TextInput::make('quantidade')
                    ->label('Quantidade')
                    ->numeric()
                    ->required(),

                TextInput::make('estoque_minimo')
                    ->label('Estoque Mínimo')
                    ->numeric()
                    ->required(),

                TextInput::make('peso')
                    ->label('Peso em kg')
                    ->numeric()
                    ->required(),

                TextInput::make('dimensoes_carga')
                    ->label('Dimensão da Carga (Altura x Largura x Profundidade')
                    ->numeric()
                    ->required(),

                TextInput::make('destino')
                    ->label('Destino da Carga')
                    ->required(),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'recebido' => 'Recebido',
                        'processado' => 'Em Processamento',
                        'expedido' => 'Expedido'
                    ])
                    ->required(),
             

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('nome')
                    ->label('Nome')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('fabricante')
                    ->label('Fabricante')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('preco')
                    ->label('Preço em R$')
                    ->money('BRL')
                    ->sortable(),

                TextColumn::make('quantidade')
                    ->label('Quantidade')
                    ->sortable(),

                TextColumn::make('estoque_minimo')
                    ->label('Estoque Mínimo')
                    ->sortable(),

                TextColumn::make('peso')
                    ->label('Peso em KG')
                    ->sortable(),
                   
                TextColumn::make('dimensoes_carga')
                    ->label('Dimensões da Carga')
                    ->sortable(),
                    
                TextColumn::make('destino')
                    ->label('Destino')
                    ->sortable()
                    ->searchable(),
                    
                
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'recebido' => 'success',
                        'processado' => 'info',
                        'expedido' => 'success',
                    })
                    ->sortable(),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListProdutos::route('/'),
            'create' => Pages\CreateProduto::route('/create'),
            'edit' => Pages\EditProduto::route('/{record}/edit'),
        ];
    }
}
