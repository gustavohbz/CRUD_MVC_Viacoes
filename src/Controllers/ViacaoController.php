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
        View::render('viacoes/create_viacoes', [
            'title' => 'Adicionar Viação',
            'errors' => [],
            'old' => ['nome' => '', 'cidade' => '', 'url' => '', 'status' => '0'],
        ], 'viacoes/_layout_viacoes');
    }

    public function store(): void
    {
        // 1. Captura de dados brutos do formulário
        $nome   = trim((string)($_POST['nome'] ?? ''));
        $url    = trim((string)($_POST['url'] ?? ''));
        $cidade = trim((string)($_POST['cidade'] ?? ''));
        $status = isset($_POST['status']);
        $file   = $_FILES['logo'] ?? null;

        // 2. Validação inicial de campos obrigatórios (Texto)
        $errors = $this->validate($nome);

        // 3. Validação de Segurança da Imagem (Somente se o usuário selecionou uma)
        // UPLOAD_ERR_NO_FILE (4) significa que o campo veio vazio, o que é permitido.
        if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {

            // Verifica se o upload foi bem sucedido no nível do PHP/Servidor
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = "Ocorreu um erro técnico ao receber a imagem.";
            } else {
                // Travamos o tamanho em 2MB para não estourar o disco do servidor
                if ($file['size'] > 2 * 1024 * 1024) {
                    $errors[] = "TA pesadoooooooooooooooooWAsaaaaaaaaaaaaap";
                }

                // SEGURANÇA CRÍTICA: finfo analisa o conteúdo real do arquivo (Magic Bytes)
                // Isso impede que um arquivo .php seja renomeado para .jpg e enviado.
                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file($file['tmp_name']);
                $allowedTypes = ['image/jpeg', 'image/png', 'image/webp','image/svg+xml'];

                if (!in_array($mimeType, $allowedTypes)) {
                    $errors[] = "Ké rakía o cába é?";
                }
            }
        }

        // 4. Checkpoint de Erros: Se o array não estiver vazio, devolvemos para a View
        if ($errors !== []) {
            View::render('viacoes/create_viacoes', [
                'title'  => 'Adicionar Viação',
                'errors' => $errors,
                'old'    => compact('nome', 'url', 'cidade', 'status'),
            ], 'viacoes/_layout_viacoes');
            return; // Mata a execução aqui para não salvar nada errado
        }

        // 5. Persistência: Chegamos aqui com 100% de segurança nos dados
        $novoId = $this->viacaoService->create($nome, $url, $cidade !== '' ? $cidade : null, $status, $file);

        if ($novoId) {
            // Registro de auditoria usando a coluna 'nome_viacao' que criamos
            $this->registroAtividadeService->registrar(
                usuarioId: 1,
                tabela: 'viacoes',
                registroId: $novoId,
                nomeViacao: $nome,
                acao: 'CADASTRAR',
                detalhes: "Nova viação inserida"
            );
        }

        // Redirecionamento limpo (só funciona se não houver avisos/erros impressos antes)
        header('Location: /viacoes');
        exit;
    }

    public function edit(int $id): void
    {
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
        // 1. Busca o registro original para ter o "antes" e validar a existência
        $original = $this->viacaoService->find($id);
        if (!$original) {
            header('Location: /viacoes');
            exit;
        }

        $nome   = trim((string)($_POST['nome'] ?? ''));
        $url    = trim((string)($_POST['url'] ?? ''));
        $cidade = trim((string)($_POST['cidade'] ?? ''));
        $status = isset($_POST['status']);
        $file   = $_FILES['logo'] ?? null; // Nova logo opcional

        // 2. Validação de texto
        $errors = $this->validate($nome);

        // 3. Validação da Nova Imagem (Se enviada)
        if ($file && isset($file['tmp_name']) && $file['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = "Tá achando que espaço dá em árvore? Tamanho máximo é de 2MB.";
            } else {
                // Trava de 2MB
                if ($file['size'] > 2 * 1024 * 1024) {
                    $errors[] = "Tá achando que espaço dá em árvore? Tamanho máximo é de 2MB.";
                }

                // Validação real do arquivo (Segurança Sênior)
                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                // Cast para (string) remove o alerta de tipo incerto do editor
                $mimeType = $finfo->file((string)$file['tmp_name']);

                // Corrigido para image/svg+xml (o padrão correto)
                $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'];

                if (!in_array($mimeType, $allowedTypes)) {
                    $errors[] = "Ké rakia o caba é, boy? Tá na maldade.";
                }
            }
        }
        // 4. Checkpoint de Erros
        if ($errors !== []) {
            View::render('viacoes/edit_viacoes', [
                'title'  => 'Editar Viação',
                'errors' => $errors,
                'marca'  => $original, // Devolvemos o objeto original para a view não quebrar
            ], 'viacoes/_layout_viacoes');
            return;
        }

        // 5. Comparação para o Histórico (Diff)
        // 5. Comparação para o Histórico (Diff Completo)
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

        // 6. Persistência
        $sucesso = $this->viacaoService->update($id, $nome, $url, $cidade !== '' ? $cidade : null, $status, $file);

        // Só registra no log se houve de fato alguma mudança nos arrays de diff
        if ($sucesso && !empty($antes)) {
            $jsonDetalhes = json_encode([
                'antes' => $antes,
                'depois' => $depois
            ], JSON_UNESCAPED_UNICODE);

            $this->registroAtividadeService->registrar(
                usuarioId: 1,
                tabela: 'viacoes',
                registroId: $id,
                nomeViacao: $original->nome,
                acao: 'EDITAR',
                detalhes: $jsonDetalhes
            );
        }

        // 6. Persistência
        // Passamos o $file. O Service deve ser inteligente: se $file for nulo, mantém a imagem velha.
        $sucesso = $this->viacaoService->update($id, $nome, $url, $cidade !== '' ? $cidade : null, $status, $file);

        if ($sucesso && !empty($antes)) {
            $jsonDetalhes = json_encode(['antes' => $antes, 'depois' => $depois], JSON_UNESCAPED_UNICODE);

            $this->registroAtividadeService->registrar(
                usuarioId: 1,
                tabela: 'viacoes',
                registroId: $id,
                nomeViacao: $original->nome, // Usamos o nome antigo para identificar o alvo da mudança
                acao: 'EDITAR',
                detalhes: $jsonDetalhes
            );
        }

        header('Location: /viacoes');
        exit;
    }

    public function destroy(int $id): void
    {
        $viacao = $this->viacaoService->find($id);
        if ($viacao === null) return;

        $nomeParaLog = $viacao->nome;

        if ($this->viacaoService->delete($id)) {
            // A PONTE NO DESTROY
            $this->registroAtividadeService->registrar(
                usuarioId: 1,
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
}