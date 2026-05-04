<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Services\CoffeeBrandService;

final class ViacaoController
{
    private CoffeeBrandService $coffeeBrandService;

    public function __construct(?CoffeeBrandService $coffeeBrandService = null)
    {
        $this->coffeeBrandService = $coffeeBrandService ?? new CoffeeBrandService();
    }

    // 🔹 LISTAGEM PRINCIPAL
    public function index(): void
    {
        $brands = $this->coffeeBrandService->all();

        View::render(
            'viacoes/index_viacoes',
            [
                'title_da_pagina' => 'Viações',
                'brands' => $brands,
            ],
            'viacoes/_layout_viacoes'
        );
    }

    // 🔹 HISTÓRICO
    public function historico(): void
    {
        $historico = $this->coffeeBrandService->historico();

        View::render(
            'viacoes/historico_alteracoes',
            [
                'title_da_pagina' => 'Histórico de Alterações',
                'historico' => $historico,
            ],
            'viacoes/_layout_viacoes'
        );
    }

    // 🔹 FORM CREATE
    public function create(): void
    {
        View::render(
            'viacoes/create_viacoes',
            [
                'title' => 'Adicionar Viação',
                'errors' => [],
                'old' => [
                    'nome' => '',
                    'cidade' => '',
                    'url' => '',
                    'status' => '0',
                ],
            ],
            'viacoes/_layout_viacoes'
        );
    }

    // 🔹 STORE
    public function store(): void
    {
        $nome = trim((string)($_POST['nome'] ?? ''));
        $url = trim((string)($_POST['url'] ?? ''));
        $cidade = trim((string)($_POST['cidade'] ?? ''));
        $status = isset($_POST['status']);
        $file = $_FILES['logo'] ?? null;

        $errors = $this->validate($nome);

        if ($errors !== []) {
            View::render(
                'viacoes/create_viacoes',
                [
                    'title' => 'Adicionar Viação',
                    'errors' => $errors,
                    'old' => compact('nome', 'url', 'cidade', 'status'),
                ],
                'viacoes/_layout_viacoes'
            );
            return;
        }

        $this->coffeeBrandService->create(
            $nome,
            $url,
            $cidade !== '' ? $cidade : null,
            $status,
            $file
        );

        header('Location: /viacoes');
        exit;
    }

    // 🔹 FORM EDIT
    public function edit(int $id): void
    {
        $brand = $this->coffeeBrandService->find($id);

        if ($brand === null) {
            http_response_code(404);
            echo 'Viação não encontrada.';
            return;
        }

        View::render(
            'viacoes/edit_viacoes',
            [
                'title' => 'Editar Viação',
                'marca' => $brand,
                'errors' => [],
                'old' => [
                    'nome' => $brand->nome,
                    'cidade' => $brand->cidade,
                    'url' => $brand->url,
                    'status' => $brand->status,
                ],
            ],
            'viacoes/_layout_viacoes'
        );
    }

    // 🔹 UPDATE
    public function update(int $id): void
    {
        $nome = trim((string)($_POST['nome'] ?? ''));
        $url = trim((string)($_POST['url'] ?? ''));
        $cidade = trim((string)($_POST['cidade'] ?? ''));
        $status = isset($_POST['status']);
        $file = $_FILES['logo'] ?? null;

        $errors = $this->validate($nome);

        if ($errors !== []) {
            View::render(
                'viacoes/edit_viacoes',
                [
                    'title' => 'Editar Viação',
                    'errors' => $errors,
                    'viacao' => $this->coffeeBrandService->find($id),
                ],
                'viacoes/_layout_viacoes'
            );
            return;
        }

        $this->coffeeBrandService->update(
            $id,
            $nome,
            $url,
            $cidade !== '' ? $cidade : null,
            $status
        );

        header('Location: /viacoes');
        exit;
    }

    // 🔹 DELETE
    public function destroy(int $id): void
    {
        $brand = $this->coffeeBrandService->find($id);

        if ($brand === null) {
            http_response_code(404);
            echo 'Viação não encontrada.';
            return;
        }

        $this->coffeeBrandService->delete($id);

        View::flash('success', 'Viação removida com sucesso.');
        View::redirect('/viacoes');
    }

    // 🔹 VALIDAÇÃO
    private function validate(string $nome): array
    {
        $errors = [];

        if ($nome === '') {
            $errors[] = 'O nome da Viação é obrigatório.';
        }

        if (strlen($nome) > 150) {
            $errors[] = 'O nome da Viação deve ter no máximo 150 caracteres.';
        }

        return $errors;
    }
}