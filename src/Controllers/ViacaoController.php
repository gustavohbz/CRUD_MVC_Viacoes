<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Services\CoffeeBrandService;

/** Controla o fluxo HTTP de marcas e delega persistencia ao CoffeeBrandService. */
final class ViacaoController //final class é pq ela nao será mais modificada de modo alguma tal qual uma const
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

        View::render(
            'viacoes/index_viacoes',
            [
                'title_da_pagina' => 'Viações',
                'brands' => $brands,
            ],
            'viacoes/_layout_viacoes'
        );
    }

    /** Exibe o formulario de criacao. */
    public function create(): void //mostro o formulario
    {
        View::render('viacoes/create_viacoes', [
            'title' => 'Adicionar Viação',
            'errors' => [],
            'old' => [
                'nome'   => '',
                'cidade' => '',
                'url'    => '',
                'status' => '0',
            ],
                'viacoes/_layout_viacoes']
        );
    }

    /** Processa o POST de criacao com PRG (Post Redirect Get). */
    public function store(): void //aqui salva as infos
    {
        $nome   = trim((string) ($_POST['nome'] ?? ''));
        $url    = trim((string) ($_POST['url'] ?? ''));
        $cidade = trim((string) ($_POST['cidade'] ?? ''));
        $status = isset($_POST['status']);

        $file = $_FILES['logo'] ?? null;

        $errors = $this->validate($nome);

        if ($errors !== []) {
            View::render('viacoes/create_viacoes', [
                'title'  => 'Adicionar Viação',
                'errors' => $errors,
                'old'    => compact('nome', 'url', 'cidade', 'status'),
            ]);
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
    public function update(int $id): void //aqui eu edito
    {
        // Captura dos dados,igual no store
        $nome   = trim((string) ($_POST['nome'] ?? ''));
        $url    = trim((string) ($_POST['url'] ?? ''));
        $cidade = trim((string) ($_POST['cidade'] ?? ''));
        $status = isset($_POST['status']);
        $file = $_FILES['logo'] ?? null;

        //Validação
        $errors = $this->validate($nome);

        if ($errors !== []) {
            View::render('viacoes/edit_viacoes', [
                'title'  => 'Editar Viação',
                'errors' => $errors,
                'viacao' => $this->coffeeBrandService->find($id), // Recarrega os dados originais
            ]);
            return;
        }

        // Atualização no Service
        $this->coffeeBrandService->update(
            $id,
            $nome,
            $url,
            $cidade !== '' ? $cidade : null,
            $status
        );

        // Redirecionamento
        header('Location: /viacoes');
        exit;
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
    private function validate(string $nome): array
    {
        $errors = [];

        if ($nome=== '') {
            $errors[] = 'O nome da Viação é obrigatório.';
        }

        if (strlen($nome) > 150) {
            $errors[] = 'O nome da Viação deve ter no máximo 150 caracteres.';
        }

        return $errors;
    }
    private function uploadFile(array $file): string
    {
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);

        $nomenovo = uniqid() . '.' . $extension;

        $path = __DIR__ . '/../public/uploads/' . $nomenovo;

        move_uploaded_file($file['tmp_name'], $path); //

        return $nomenovo;
    }
}
