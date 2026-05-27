<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Classe View: Responsável por gerenciar a renderização de templates HTML
 * e o sistema de mensagens temporárias (flash messages).
 */
final class View
{
    /**
     * Renderiza uma view injetada dentro de um layout.
     *
     * @param string $view Nome do arquivo da view (ex: 'viacoes/index').
     * @param array $data Dados que serão transformados em variáveis dentro da view.
     * @param string|null $layout Nome do layout. Se nulo, usa '_layout' por padrão.
     */
    public static function render(string $view, array $data = [], ?string $layout = null): void
    {
        // Define o caminho base subindo um nível a partir de Core/
        $basePath = dirname(__DIR__);

        // Constrói o caminho completo para o arquivo da página específica (view)
        $viewFile = $basePath . '/views/' . $view . '.php';

        // Lógica de fallback: se não passar layout no parâmetro, usa o padrão do sistema
        $layout = $layout ?? '_layout';
        $layoutFile = $basePath . '/views/' . $layout . '.php';

        // Validação: Garante que a view existe antes de tentar carregar
        if (!is_file($viewFile)) {
            http_response_code(500);
            echo 'View não encontrada: ' . htmlspecialchars($view, ENT_QUOTES, 'UTF-8');
            return;
        }

        // Validação: Garante que o layout existe
        if (!is_file($layoutFile)) {
            http_response_code(500);
            echo 'Layout não encontrado: ' . htmlspecialchars($layout, ENT_QUOTES, 'UTF-8');
            return;
        }

        /**
         * extract(): Pega as chaves do array ['nome' => 'Rook'] e as transforma
         * na variável $nome disponível no arquivo PHP que será incluído.
         */
        extract($data, EXTR_SKIP);

        /**
         * Output Buffering:
         * 1. ob_start() liga o "gravador". Nada sai para o navegador ainda.
         * 2. require carrega a view e executa o código PHP nela.
         * 3. ob_get_clean() para a gravação, guarda o HTML na variável $content e limpa o buffer.
         */
        ob_start();
        require $viewFile;
        $content = (string)ob_get_clean();

        // Finalmente, carrega o layout que usará a variável $content para exibir a página
        require $layoutFile;
    }

    /**
     * Envia um cabeçalho HTTP de redirecionamento e interrompe o script imediatamente.
     */
    public static function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }

    /**
     * Grava uma mensagem na sessão que deve durar apenas até o próximo carregamento de página.
     */
    public static function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    /**
     * Recupera a mensagem flash da sessão e a deleta em seguida (unset).
     * Isso garante que a mensagem desapareça ao atualizar a página (F5).
     *
     * @return array|null Retorna os dados da mensagem ou nulo se não houver.
     */
    public static function pullFlash(): ?array
    {
        // Pega o que está na sessão ou nulo se estiver vazio
        $flash = $_SESSION['flash'] ?? null;

        // Remove da sessão imediatamente para não exibir de novo no próximo request
        unset($_SESSION['flash']);

        // Validações de integridade dos dados recuperados
        if (!is_array($flash)) {
            return null;
        }

        if (!isset($flash['type'], $flash['message'])) {
            return null;
        }

        return [
            'type' => (string) $flash['type'],
            'message' => (string) $flash['message'],
        ];
    }
}