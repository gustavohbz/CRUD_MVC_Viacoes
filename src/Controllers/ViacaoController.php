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
    ?ViacaoService $viacaoService = null,
    ?RegistroAtividadeService $registroAtividadeService = null
  ) {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
    $this->viacaoService            = $viacaoService ?? new ViacaoService();
    $this->registroAtividadeService = $registroAtividadeService ?? new RegistroAtividadeService(\getPdo());
  }

  /** GET /viacoes */
  public function index(): void
  {
    $pagina  = max(1, (int)($_GET['pagina'] ?? 1));
    $filtros = [
      'nome'              => trim($_GET['nome'] ?? ''),
      'cidade'            => trim($_GET['cidade'] ?? ''),
      'status'            => $_GET['status'] ?? '',
      'mostrar_deletados' => !empty($_GET['mostrar_deletados']),
    ];

    $dadosPaginados = $this->viacaoService->allPaginado($filtros, $pagina, 15);

    View::render('viacoes/index_viacoes', [
      'title_da_pagina' => 'Viações',
      'brands'          => $dadosPaginados['items'],
      'paginacao'       => $dadosPaginados,
      'filtros'         => $filtros,
    ], 'viacoes/_layout_viacoes');
  }

  /** GET /viacoes/historico */
  public function historico(): void
  {
    $historico = $this->registroAtividadeService->all();

    View::render('viacoes/historico_alteracoes', [
      'title_da_pagina' => 'Histórico de Alterações',
      'historico'       => $historico,
    ], 'viacoes/_layout_viacoes');
  }

  /** GET /viacoes/{id} */
  public function show(int $id): void
  {
    $viacao = $this->viacaoService->findById($id);

    if (!$viacao) {
      header('Location: /viacoes');
      exit;
    }

    $historico = $this->registroAtividadeService->findByRegistro('viacoes', $id);

    View::render('viacoes/show_viacao', [
      'title_da_pagina' => 'Visualizar Viação',
      'brand'           => $viacao,
      'historico'       => $historico,
    ], 'viacoes/_layout_viacoes');
  }

  /** GET /viacoes/create */
  public function create(): void
  {
    View::render('viacoes/create_viacoes', [
      'title_da_pagina' => 'Criar Viação',
      'old'             => [],
      'errors'          => [],
    ], 'viacoes/_layout_viacoes');
  }

  /** POST /viacoes */
  public function store(): void
  {
    $dados = [
      'nome'   => trim($_POST['nome'] ?? ''),
      'cidade' => trim($_POST['cidade'] ?? ''),
      'url'    => trim($_POST['url'] ?? ''),
      'status' => (int)($_POST['status'] ?? 0),
    ];

    $errors = [];
    if (empty($dados['nome'])) {
      $errors[] = 'O nome da viação é obrigatório.';
    }

    if ($errors !== []) {
      View::render('viacoes/create_viacoes', [
        'title_da_pagina' => 'Criar Viação',
        'old'             => $dados,
        'errors'          => $errors,
      ], 'viacoes/_layout_viacoes');
      return;
    }

    $idInserido = $this->viacaoService->create($dados);

    if ($idInserido && isset($_SESSION['usuario_id'])) {
      $this->registroAtividadeService->registrar(
        usuarioId:  (int)$_SESSION['usuario_id'],
        tabela:     'viacoes',
        registroId: $idInserido,
        acao:       'CRIAR',
        detalhes:   "Viação '{$dados['nome']}' cadastrada."
      );
    }

    View::flash('success', "Viação '{$dados['nome']}' criada com sucesso.");
    header('Location: /viacoes');
    exit;
  }

  /** GET /viacoes/{id}/edit */
  public function edit(int $id): void
  {
    $viacao = $this->viacaoService->findById($id);

    if (!$viacao) {
      header('Location: /viacoes');
      exit;
    }

    View::render('viacoes/edit_viacoes', [
      'title_da_pagina' => 'Editar Viação',
      'marca'           => $viacao,
      'old'             => [
        'nome'   => $viacao->nome,
        'url'    => $viacao->url ?? '',
        'cidade' => $viacao->cidade ?? '',
        'status' => $viacao->status,
      ],
      'errors'          => [],
    ], 'viacoes/_layout_viacoes');
  }

  /** POST /viacoes/{id} */
  public function update(int $id): void
  {
    $antigo = $this->viacaoService->findById($id);

    $dados = [
      'nome'   => trim($_POST['nome'] ?? ''),
      'cidade' => trim($_POST['cidade'] ?? ''),
      'url'    => trim($_POST['url'] ?? ''),
      'status' => (int)($_POST['status'] ?? 0),
    ];

    $errors = [];
    if (empty($dados['nome'])) {
      $errors[] = 'O nome da viação é obrigatório.';
    }

    if ($errors !== [] && $antigo) {
      View::render('viacoes/edit_viacoes', [
        'title_da_pagina' => 'Editar Viação',
        'marca'           => $antigo,
        'old'             => $dados,
        'errors'          => $errors,
      ], 'viacoes/_layout_viacoes');
      return;
    }

    $sucesso = $this->viacaoService->update($id, $dados);

    if ($sucesso && $antigo && isset($_SESSION['usuario_id'])) {
      $alteracoes = [];
      if ($antigo->nome !== $dados['nome']) {
        $alteracoes[] = "Nome: '{$antigo->nome}' -> '{$dados['nome']}'";
      }
      if (($antigo->cidade ?? '') !== $dados['cidade']) {
        $alteracoes[] = "Cidade: '{$antigo->cidade}' -> '{$dados['cidade']}'";
      }
      if (($antigo->url ?? '') !== $dados['url']) {
        $alteracoes[] = "URL: '{$antigo->url}' -> '{$dados['url']}'";
      }
      if ($antigo->status !== ($dados['status'] === 1)) {
        $alteracoes[] = "Status: '" . ($antigo->status ? 'Ativo' : 'Inativo') . "' -> '" . ($dados['status'] === 1 ? 'Ativo' : 'Inativo') . "'";
      }

      $detalhes = !empty($alteracoes)
        ? 'Campos alterados: ' . implode(', ', $alteracoes)
        : 'Nenhuma alteração de valores.';

      $this->registroAtividadeService->registrar(
        usuarioId:  (int)$_SESSION['usuario_id'],
        tabela:     'viacoes',
        registroId: $id,
        acao:       'EDITAR',
        detalhes:   $detalhes
      );
    }

    View::flash('success', 'Viação atualizada com sucesso.');
    header('Location: /viacoes');
    exit;
  }

  /** POST /viacoes/{id}/delete */
  public function destroy(int $id): void
  {
    $sucesso = $this->viacaoService->delete($id);

    if ($sucesso && isset($_SESSION['usuario_id'])) {
      $this->registroAtividadeService->registrar(
        usuarioId:  (int)$_SESSION['usuario_id'],
        tabela:     'viacoes',
        registroId: $id,
        acao:       'EXCLUIR',
        detalhes:   'Viação movida para a lixeira (soft delete).'
      );
    }

    View::flash('success', 'Viação excluída.');
    header('Location: /viacoes');
    exit;
  }

  /** POST /viacoes/{id}/restore */
  public function restore(int $id): void
  {
    $sucesso = $this->viacaoService->restore($id);

    if ($sucesso && isset($_SESSION['usuario_id'])) {
      $this->registroAtividadeService->registrar(
        usuarioId:  (int)$_SESSION['usuario_id'],
        tabela:     'viacoes',
        registroId: $id,
        acao:       'RESTAURAR',
        detalhes:   'Viação restaurada.'
      );
    }

    View::flash('success', 'Viação restaurada com sucesso.');
    header('Location: /viacoes');
    exit;
  }

  /** GET /viacoes/historico/exportar */
  public function exportarCsv(): void
  {
    $historico = $this->registroAtividadeService->all();

    if (empty($historico)) {
      header('Location: /viacoes/historico?erro=vazio');
      exit;
    }

    if (ob_get_length()) {
      ob_end_clean();
    }

    $nomeArquivo = 'Registro_Atividades_' . date('Y-m-d') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $nomeArquivo . '"');

    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

    fputcsv($output, ['ID', 'Usuário ID', 'Tabela', 'Registro ID', 'Registro', 'Ação', 'Detalhes', 'Data'], ';');

    foreach ($historico as $item) {
      $detalhes = str_replace(["\r", "\n", ";"], ' ', $item->detalhes ?? '');
      fputcsv($output, [
        $item->id,
        $item->usuarioId ?? 'Sistema',
        $item->tabela,
        $item->registroId,
        $item->nome_viacoes ?? '-',
        $item->acao,
        $detalhes,
        $item->data,
      ], ';');
    }

    fclose($output);
    exit;
  }
}
