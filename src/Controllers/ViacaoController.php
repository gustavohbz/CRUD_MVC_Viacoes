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
        // Puxa todos os logs usando o Service de Atividades
        $historico = $this->registroAtividadeService->all();

        View::render(
            'viacoes/historico_alteracoes',
            [
                'title_da_pagina' => 'Histórico de Alterações',
                'historico' => $historico,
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

        // Tenta criar e capturar o ID (Importante que o Service retorne o ID)
        $novoId = $this->viacaoService->create($nome, $url, $cidade !== '' ? $cidade : null, $status, $file);

        if ($novoId) {
            $this->registroAtividadeService->registrar(
                usuarioId: 1, // Camuflagem: ID fixo do Admin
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
        $nome = trim((string)($_POST['nome'] ?? ''));
        $url = trim((string)($_POST['url'] ?? ''));
        $cidade = trim((string)($_POST['cidade'] ?? ''));
        $status = isset($_POST['status']);

        $errors = $this->validate($nome);

        if ($errors !== []) {
            View::render('viacoes/edit_viacoes', [
                'title' => 'Editar Viação',
                'errors' => $errors,
                'viacao' => $this->viacaoService->find($id),
            ], 'viacoes/_layout_viacoes');
            return;
        }

        // 1. Executa a atualização
        $sucesso = $this->viacaoService->update($id, $nome, $url, $cidade !== '' ? $cidade : null, $status);

        // 2. Se o Service retornou TRUE, gravamos o log
        if ($sucesso) {
            $this->registroAtividadeService->registrar(
                usuarioId: 1, // Camuflado
                tabela: 'viacoes',
                registroId: $id,
                acao: 'EDITAR',
                detalhes: "Atualizou dados da viação: $nome"
            );
        }

        header('Location: /viacoes');
        exit;
    }

    public function destroy(int $id): void
    {
        // 1. Busca os dados ANTES de deletar (para ter o nome no log)
        $viacao = $this->viacaoService->find($id);

        if ($viacao === null) {
            http_response_code(404);
            return;
        }

        $nomeViacao = $viacao->nome;

        // 2. Executa a deleção
        $excluiu = $this->viacaoService->delete($id);

        // 3. Se deletou com sucesso, registra o log
        if ($excluiu) {
            $this->registroAtividadeService->registrar(
                usuarioId: 1,
                tabela: 'viacoes',
                registroId: $id,
                acao: 'EXCLUIR',
                detalhes: "Removeu a viação: $nomeViacao"
            );
        }

        View::flash('success', 'Viação removida com sucesso.');
        View::redirect('/viacoes');
    }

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
//aqui houveram mudanças para camuflar a parte de login,ja que nao sera usado