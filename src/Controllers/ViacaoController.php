<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Services\CoffeeBrandService;

/** Controla o fluxo HTTP de marcas e delega persistencia ao CoffeeBrandService. */
final class ViacaoController
{
    /** Service usado para consultar e alterar marcas. */
    private CoffeeBrandService $coffeeBrandService;

    /** @param CoffeeBrandService|null $coffeeBrandService Permite injecao em testes. */
    public function __construct(?CoffeeBrandService $coffeeBrandService = null)
    {
        $this->coffeeBrandService = $coffeeBrandService ?? new CoffeeBrandService();
    }

    /** Lista marcas e renderiza a tela principal. */
    public function index(): void
    {
        $brands = $this->coffeeBrandService->all();

        View::render('viacoes/index_viacoes', [
            'title_da_pagina' => 'Viações',
            'brands' => $brands,
        ]);
    }

    /** Exibe o formulario de criacao. */
    public function create(): void
    {
        View::render('viacoes/create_viacoes', [
            'title' => 'Adicionar Viação',
            'errors' => [],
            'old' => [
                'nome'   => '', // Antes era 'brand'
                'cidade' => '',
                'url'    => '',
                'status' => '1',
            ],
        ]);
    }

    /** Processa o POST de criacao com PRG (Post Redirect Get). */
    public function store(): void
    {
        $nomedaViacao = trim((string) ($_POST['brand'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $isImported = isset($_POST['is_imported']) && (string) $_POST['is_imported'] === '1';

        $errors = $this->validate($nomedaViacao);

        if ($errors !== []) {
            View::render('viacoes/edit_viacoes.php', [
                'title' => 'Criar marca',
                'errors' => $errors,
                'old' => [
                    'brand' => $nomedaViacao,
                    'description' => $description,
                    'is_imported' => $isImported,
                ],
            ]);
            return;
        }

        $id = $this->coffeeBrandService->create(
            $nomedaViacao,
            $description !== '' ? $description : null,
            $isImported
        );

        View::flash('success', 'Viação Adicionada com sucesso(#' . $id . ').');
        View::redirect('/viacoes');
    }

    /** Exibe o formulario de edicao de uma marca. */
    public function edit(int $id): void
    {
        $brand = $this->coffeeBrandService->find($id);

        if ($brand === null) {
            http_response_code(404);
            echo 'Viação não encontrada.';
            return;
        }

        View::render('viacoes/edit_viacoes', [
            'title' => 'Editar Viação',
            'marca' => $brand, // Passando o objeto completo
            'errors' => [],
            'old' => [
                'nome'   => $brand->nome,   // Antes era $brand->brand
                'cidade' => $brand->cidade,
                'url'    => $brand->url,
                'status' => $brand->status,
            ],
        ]);
    }

    /** Processa o POST de atualizacao. */
    public function update(int $id): void
    {
        $viacao = $this->coffeeBrandService->find($id);

        if ($viacao === null) {
            http_response_code(404);
            echo 'Marca não encontrada.';
            return;
        }

        $NomedaViacao = trim((string) ($_POST['nome'] ?? ''));
        $cidade = trim((string) ($_POST['cidade'] ?? ''));
        $url = trim((string) ($_POST['url'] ?? ''));
        $status = isset($_POST['status']) && (string) $_POST['status'] === '1';

        $errors = $this->validate($NomedaViacao);

        if ($errors !== []) {
            View::render('viacoes/edit_viacoes.php', [
                'title' => 'Editar marca',
                'marca' => $viacao,
                'errors' => $errors,
                'old' => [
                    'nome'   => $NomedaViacao,   // Antes era $brand->brand
                    'cidade' => $cidade,
                    'url'    => $url,
                    'status' => $status
                ],
            ]);
            return;
        }

        $this->coffeeBrandService->update(
            $id,
            $NomedaViacao,
            $cidade !== '' ? $cidade : null,
            $url,
            $status
        );

        View::flash('success', 'Viação atualizada com sucesso.');
        View::redirect('/viacoes');
    }

    /** Remove uma marca via POST para evitar delete por GET. */
    public function destroy(int $id): void
    {
        $brand = $this->coffeeBrandService->find($id);

        if ($brand === null) {
            http_response_code(404);
            echo 'Marca não encontrada.';
            return;
        }

        $this->coffeeBrandService->delete($id);

        View::flash('success', 'Viação removida com sucesso.');
        View::redirect('/viacoes');
    }

    /** @return list<string> Retorna erros de validacao do nome da marca. */
    private function validate(string $NomedaViacao): array
    {
        $errors = [];

        if ($NomedaViacao === '') {
            $errors[] = 'O nome da Viação é obrigatório.';
        }

        if (strlen($NomedaViacao) > 255) {
            $errors[] = 'O nome da Viação deve ter no máximo 255 caracteres.';
        }

        return $errors;
    }
}
