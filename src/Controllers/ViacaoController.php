<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Services\RegistroAtividadeService;
use App\Services\ViacaoService;

final class ViacaoController
{
    private ViacaoService $viacaoService;
    private RegistroAtividadeService $registroAtividadeService;

    public function __construct(
        ?ViacaoService $viacaoService2 = null,
        ?RegistroAtividadeService $registroAtividadeService = null
    ) {
        $this->viacaoService = $viacaoService2 ?? new ViacaoService();
        $this->registroAtividadeService = $registroAtividadeService ?? new RegistroAtividadeService();
    }

    public function index(): void
    {
        $conteudoviacoes = $this->viacaoService->all();

        View::render(
            'viacoes/index_viacoes',
            [
                'title_da_pagina' => 'Viações',
                'brands' => $conteudoviacoes,
            ],
            'viacoes/_layout_viacoes'
        );
    }

    public function historico(): void
    {
        $historico = $this->registroAtividadeService->all();

        View::render(
            'viacoes/historico_alteracoes',
            [
                'title_da_pagina' => 'Histórico de Alterações',
                'historico' => $historico,
                'erro' => false,
                'mensagemErro' => null
            ],
            'viacoes/_layout_viacoes'
        );
    }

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

    public function store(): void
    {
        $nome = trim((string)($_POST['nome'] ?? ''));
        $url = trim((string)($_POST['url'] ?? ''));
        $cidade = trim((string)($_POST['cidade'] ?? ''));
        $status = isset($_POST['status']);
        $file = $_FILES['logo'] ?? null;

        $errors = $this->validate($nome);

        if ($errors !== []) {
            View::render('viacoes/create_viacoes', [
                'title' => 'Adicionar Viação',
                'errors' => $errors,
                'old' => compact('nome', 'url', 'cidade', 'status'),
            ], 'viacoes/_layout_viacoes');
            return;
        }

        $novoId = $this->viacaoService->create($nome, $url, $cidade !== '' ? $cidade : null, $status, $file);

        if ($novoId) {
            $this->registroAtividadeService->registrar(
                usuarioId: 1,
                tabela: 'viacoes',
                registroId: (int)$novoId,
                acao: 'CADASTRAR',
                detalhes: "Cadastrou a viação: $nome"
            );
        }

        header('Location: /viacoes');
        exit;
    }

    public function edit(int $id): void
    {
        $conteudoviacoes = $this->viacaoService->find($id);

        if ($conteudoviacoes === null) {
            http_response_code(404);
            echo 'Viação não encontrada.';
            return;
        }

        View::render(
            'viacoes/edit_viacoes',
            [
                'title' => 'Editar Viação',
                'marca' => $conteudoviacoes,
                'errors' => [],
                'old' => [
                    'nome' => $conteudoviacoes->nome,
                    'cidade' => $conteudoviacoes->cidade,
                    'url' => $conteudoviacoes->url,
                    'status' => $conteudoviacoes->status,
                ],
            ],
            'viacoes/_layout_viacoes'
        );
    }

    public function update(int $id): void
    {
        $original = $this->viacaoService->find($id);
        if (!$original) {
            header('Location: /viacoes');
            exit;
        }

        $nome = trim((string)($_POST['nome'] ?? ''));
        $url = trim((string)($_POST['url'] ?? ''));
        $cidade = trim((string)($_POST['cidade'] ?? ''));
        $status = isset($_POST['status']);

        $errors = $this->validate($nome);
        if ($errors !== []) {
            View::render('viacoes/edit_viacoes', [
                'title' => 'Editar Viação',
                'errors' => $errors,
                'marca' => $original,
            ], 'viacoes/_layout_viacoes');
            return;
        }

        $antes = [];
        $depois = [];

        if ($original->nome !== $nome) {
            $antes['nome'] = $original->nome;
            $depois['nome'] = $nome;
        }
        if ($original->url !== $url) {
            $antes['url'] = $original->url;
            $depois['url'] = $url;
        }
        if ($original->cidade !== $cidade) {
            $antes['cidade'] = $original->cidade ?? '';
            $depois['cidade'] = $cidade;
        }
        if ((bool)$original->status !== $status) {
            $antes['status'] = $original->status ? 'Ativo' : 'Inativo';
            $depois['status'] = $status ? 'Ativo' : 'Inativo';
        }

        $sucesso = $this->viacaoService->update($id, $nome, $url, $cidade !== '' ? $cidade : null, $status);

        if ($sucesso && !empty($antes)) {
            $jsonDetalhes = json_encode(['antes' => $antes, 'depois' => $depois], JSON_UNESCAPED_UNICODE);
            $this->registroAtividadeService->registrar(1, 'viacoes', $id, 'EDITAR', $jsonDetalhes);
        }

        header('Location: /viacoes');
        exit;
    }

    public function destroy(int $id): void
    {
        $viacao = $this->viacaoService->find($id);
        if ($viacao === null) return;

        $dadosFinais = json_encode([
            'nome' => $viacao->nome,
            'cidade' => $viacao->cidade,
            'url' => $viacao->url,
            'status' => $viacao->status ? 'Ativo' : 'Inativo'
        ], JSON_UNESCAPED_UNICODE);

        if ($this->viacaoService->delete($id)) {
            $this->registroAtividadeService->registrar(1, 'viacoes', $id, 'EXCLUIR', $dadosFinais);
        }

        header('Location: /viacoes');
        exit;
    }

    private function validate(string $nome): array
    {
        $errors = [];
        if ($nome === '') $errors[] = 'O nome da Viação é obrigatório.';
        if (strlen($nome) > 150) $errors[] = 'O nome da Viação deve ter no máximo 150 caracteres.';
        return $errors;
    }
}