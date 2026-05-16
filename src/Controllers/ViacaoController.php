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
        ?ViacaoService            $viacaoService2 = null,
        ?RegistroAtividadeService $registroAtividadeService = null
    )
    {
        $this->viacaoService = $viacaoService2 ?? new ViacaoService();
        $this->registroAtividadeService = $registroAtividadeService ?? new RegistroAtividadeService();
    }

    public function index(): void
    {
        $conteudoviacoes = $this->viacaoService->all();
        View::render('viacoes/index_viacoes', [
            'title_da_pagina' => 'Viações',
            'brands' => $conteudoviacoes,
        ], 'viacoes/_layout_viacoes');
    }

    public function historico(): void
    {
        $historico = $this->registroAtividadeService->all();
        View::render('viacoes/historico_alteracoes', [
            'title_da_pagina' => 'Histórico de Alterações',
            'historico' => $historico,
            'erro' => false,
            'mensagemErro' => null
        ], 'viacoes/_layout_viacoes');
    }

    public function create(): void
    {
        $this->autenticar(); // PROTEGIDO

        View::render('viacoes/create_viacoes', [
            'title' => 'Adicionar Viação',
            'errors' => [],
            'old' => ['nome' => '', 'cidade' => '', 'url' => '', 'status' => '0'],
        ], 'viacoes/_layout_viacoes');
    }

    public function store(): void
    {
        $this->autenticar(); // PROTEGIDO

        $nome = trim((string)($_POST['nome'] ?? ''));
        $url = trim((string)($_POST['url'] ?? ''));
        $cidade = trim((string)($_POST['cidade'] ?? ''));
        $status = isset($_POST['status']);
        $file = $_FILES['logo'] ?? null;

        $errors = $this->validate($nome);

        if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = "Ocorreu um erro técnico ao receber a imagem.";
            } else {
                if ($file['size'] > 2 * 1024 * 1024) {
                    $errors[] = "TA pesadoooooooooooooooooWAsaaaaaaaaaaaaap";
                }

                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file($file['tmp_name']);
                $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml', 'text/xml'];

                if (!in_array($mimeType, $allowedTypes)) {
                    $errors[] = "Ké rakía o cába é?";
                }
            }
        }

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
                usuarioId: (int)$_SESSION['usuario_id'],
                tabela: 'viacoes',
                registroId: $novoId,
                nomeViacao: $nome,
                acao: 'CADASTRAR',
                detalhes: "Nova viação inserida"
            );
        }

        header('Location: /viacoes');
        exit;
    }

    public function edit(int $id): void
    {
        $this->autenticar(); // PROTEGIDO

        $conteudoviacoes = $this->viacaoService->find($id);
        if ($conteudoviacoes === null) {
            http_response_code(404);
            return;
        }

        View::render('viacoes/edit_viacoes', [
            'title' => 'Editar Viação',
            'marca' => $conteudoviacoes,
            'errors' => [],
            'old' => [
                'nome' => $conteudoviacoes->nome,
                'cidade' => $conteudoviacoes->cidade,
                'url' => $conteudoviacoes->url,
                'status' => $conteudoviacoes->status,
            ],
        ], 'viacoes/_layout_viacoes');
    }

    public function update(int $id): void
    {
        $this->autenticar(); //chamada do teste de autenticação

        $original = $this->viacaoService->find($id);
        if (!$original) {
            header('Location: /viacoes');
            exit;
        }

        $nome = trim((string)($_POST['nome'] ?? ''));
        $url = trim((string)($_POST['url'] ?? ''));
        $cidade = trim((string)($_POST['cidade'] ?? ''));
        $status = isset($_POST['status']);
        $file = $_FILES['logo'] ?? null;

        $errors = $this->validate($nome);

        if ($file && isset($file['tmp_name']) && $file['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = "Tá achando que espaço dá em árvore? Tamanho máximo é de 2MB.";
            } else {
                if ($file['size'] > 2 * 1024 * 1024) {
                    $errors[] = "Tá achando que espaço dá em árvore? Tamanho máximo é de 2MB.";
                }

                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file((string)$file['tmp_name']);
                $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'];

                if (!in_array($mimeType, $allowedTypes)) {
                    $errors[] = "Ké rakia o caba é, boy? Tá na maldade.";
                }
            }
        }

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

        if ($original->cidade !== ($cidade !== '' ? $cidade : null)) {
            $antes['cidade'] = $original->cidade;
            $depois['cidade'] = $cidade !== '' ? $cidade : null;
        }

        if ((bool)$original->status !== $status) {
            $antes['status'] = $original->status ? 'Ativo' : 'Inativo';
            $depois['status'] = $status ? 'Ativo' : 'Inativo';
        }

        $sucesso = $this->viacaoService->update($id, $nome, $url, $cidade !== '' ? $cidade : null, $status, $file);

        if ($sucesso && !empty($antes)) {
            $jsonDetalhes = json_encode([
                'antes' => $antes,
                'depois' => $depois
            ], JSON_UNESCAPED_UNICODE);

            $this->registroAtividadeService->registrar(
                usuarioId: (int)$_SESSION['usuario_id'],
                tabela: 'viacoes',
                registroId: $id,
                nomeViacao: $original->nome,
                acao: 'EDITAR',
                detalhes: $jsonDetalhes
            );
        }

        header('Location: /viacoes');
        exit;
    }

    public function destroy(int $id): void
    {
        $this->autenticar();

        $viacao = $this->viacaoService->find($id);
        if ($viacao === null) return;

        $nomeParaLog = $viacao->nome;

        if ($this->viacaoService->delete($id)) {
            $this->registroAtividadeService->registrar(
                usuarioId: (int)$_SESSION['usuario_id'],
                tabela: 'viacoes',
                registroId: $id,
                nomeViacao: $nomeParaLog,
                acao: 'EXCLUIR',
                detalhes: "Viação Removida."
            );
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

    protected function autenticar(): void
    {
        // 1. Garante que a sessão está ativa
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 2. Se NÃO existir o ID do usuário na sessão...
        if (!isset($_SESSION['usuario_id'])) {

            // 3. Redireciona para a rota de aviso que configuramos
            header('Location: /usuario-nao-cadastrado');

            // 4. Mata a execução do script
            exit;
        }
    }
}