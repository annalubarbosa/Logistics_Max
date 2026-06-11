<?php

namespace App\Filament\Resources\MovimentoResource\Pages;

use App\Filament\Resources\MovimentoResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Produto;
use Filament\Notifications\Notification;

class CreateMovimento extends CreateRecord
{
    protected static string $resource = MovimentoResource::class;

    protected function beforeCreate(): void
    {
        $data = $this->data;
        $produto = Produto::find($data['id_produto']);
        
        // ✅ Correto: acessar estoque_minimo do produto (não do data)
        $estoqueMinimo = (int) $produto->estoque_minimo;
        $estoqueAtual = (int) $produto->quantidade;
        $tipo = $data['tipo'];
        $quantidade = (int) $data['quantidade'];

        if (!$produto) {
            Notification::make()
                ->title('Produto não encontrado')
                ->body('Selecione um produto válido')
                ->danger()
                ->send();
            $this->halt();
        }

        if ($tipo === 'saida' && ($estoqueAtual - $quantidade) < 0) {
            Notification::make()
                ->title('Estoque Insuficiente')
                ->body("Estoque de '{$produto->nome}' é de apenas {$estoqueAtual}.")
                ->danger()
                ->send();
            $this->halt();
        }

        
        if ($tipo === 'saida' && ($estoqueAtual - $quantidade) < $estoqueMinimo) {
            Notification::make()
                ->title('Atenção: Estoque abaixo do mínimo')
                ->body("O estoque de '{$produto->nome}' ficará em " . 
                       ($estoqueAtual - $quantidade) . 
                       ", abaixo do mínimo de {$estoqueMinimo}.")
                ->warning()
                ->send();
        }
    }

    protected function afterCreate(): void
    {
        $movimento = $this->getRecord();
        $produto = $movimento->produto;

        if ($movimento->tipo === 'entrada') {
            $produto->increment('quantidade', $movimento->quantidade);
        } else {
            $produto->decrement('quantidade', $movimento->quantidade);
        }

        $produto->save();
    }
}