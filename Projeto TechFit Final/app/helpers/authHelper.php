<?php 

/**
 * Logout seguro: limpa sessão + cookie e redireciona.
 */
function logout(string $redirectTo = '/login'): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    // Limpa variáveis de sessão
    $_SESSION = [];

    // Destrói cookie de sessão, se existir
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();

    // Respeita base_path quando rodando em subdiretório
    header('Location: ' . url($redirectTo));
    exit;
}

/**
 * Autorização de funcionário com cargo opcional.
 *
 * Obs: renomeado para evitar conflito com requireFuncionario() do authMiddleware.
 */
function requireFuncionarioCargo(?string $cargoEspecifico = null): void
{
    if (empty($_SESSION['user_id']) || ($_SESSION['user_tipo'] ?? null) !== 'funcionario') {
        http_response_code(403);
        echo "Acesso negado.";
        exit;
    }

    // Se um cargo específico foi solicitado, valida também
    if ($cargoEspecifico !== null) {
        $pdo = Connect::conectar();
        $stmt = $pdo->prepare('SELECT cargo FROM Funcionarios WHERE id_usuario = :id');
        $stmt->execute([':id' => $_SESSION['user_id']]);
        $func = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$func || strtolower($func['cargo']) !== strtolower($cargoEspecifico)) {
            http_response_code(403);
            echo "Acesso negado para este cargo.";
            exit;
        }
    }
}

function verificarCadastroIncompleto(int $userId): bool
{
    $pdo = Connect::conectar();

    $tipo = $_SESSION['user_tipo'] ?? null;

    // Para alunos: considera incompleto se não houver registro em Alunos
    // ou se campos obrigatórios estiverem vazios.
    if ($tipo === 'aluno') {
        $stmt = $pdo->prepare('SELECT genero, endereco, telefone FROM Alunos WHERE id_usuario = :id LIMIT 1');
        $stmt->execute([':id' => $userId]);
        $aluno = $stmt->fetch(PDO::FETCH_ASSOC);

        if (! $aluno) {
            return true;
        }

        $genero = trim((string) ($aluno['genero'] ?? ''));
        $endereco = trim((string) ($aluno['endereco'] ?? ''));
        $telefone = trim((string) ($aluno['telefone'] ?? ''));

        if ($genero === '' || strtoupper($genero) === 'N/D') {
            return true;
        }

        if ($endereco === '' || $telefone === '') {
            return true;
        }

        return false;
    }

    // Para funcionários: considera incompleto se data_nascimento estiver vazia.
    $stmt = $pdo->prepare('SELECT data_nascimento FROM Usuarios WHERE id_usuario = :id');
    $stmt->execute([':id' => $userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $dn = $user['data_nascimento'] ?? null;
    return $dn === null || $dn === '';
}

?>
