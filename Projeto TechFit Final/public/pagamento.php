<?php
require_once __DIR__ . '/../app/bootstrap.php';

// aceitar ambos os nomes de chave de sessão usados no projeto
$usuarioSessKey = isset($_SESSION['usuario_id']) ? 'usuario_id' : (isset($_SESSION['user_id']) ? 'user_id' : null);
if ($usuarioSessKey === null) {
    $return = urlencode($_SERVER['REQUEST_URI']);
    redirect('/login?return_to=' . $return);
}

$mensagem = '';
$plano = isset($_GET['plano']) ? trim($_GET['plano']) : (isset($_POST['plano'])?$_POST['plano']: '');
$preco = isset($_GET['preco']) ? floatval($_GET['preco']) : (isset($_POST['preco'])?floatval($_POST['preco']):0.0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    $uid = isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : (isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0);
    if ($uid <= 0) {
        $mensagem = 'Usuário não identificado. Faça login novamente.';
    } else {
        $metodo = trim($_POST['metodo'] ?? 'cartao');
        $res = PagamentoModel::criarPagamentoPorUsuario($uid, $plano, $preco, $metodo);
        if (!empty($res['sucesso'])) {
            // pagamento simples concluído: redireciona para a home
            redirect('/');
        } else {
            $mensagem = 'Erro ao registrar pagamento.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Pagamento</title>
</head>
<body>
    <h2>Página de Pagamento</h2>
    <?php if ($plano): ?>
        <div style="float:left;width:40%;border:1px solid #ddd;padding:10px;margin-right:10px;">
            <h3>Plano selecionado</h3>
            <p><strong>Plano:</strong> <?php echo htmlspecialchars($plano); ?></p>
            <p><strong>Preço:</strong> R$ <?php echo number_format($preco,2,',','.'); ?></p>
        </div>
    <?php else: ?>
        <div style="float:left;width:40%;border:1px solid #ddd;padding:10px;margin-right:10px;">Nenhum plano selecionado.</div>
    <?php endif; ?>

    <div style="overflow:hidden">
        <h3>Formulário de pagamento</h3>
        <?php if ($mensagem): ?>
            <div style="color:green"><?php echo htmlspecialchars($mensagem); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo htmlspecialchars(url('/pagamento')); ?>">
            <input type="hidden" name="plano" value="<?php echo htmlspecialchars($plano); ?>">
            <input type="hidden" name="preco" value="<?php echo htmlspecialchars($preco); ?>">
            <label>Método</label><br>
            <select name="metodo">
                <option value="cartao">Cartão</option>
                <option value="boleto">Boleto</option>
            </select>
            <br><br>
            <button type="submit" name="confirmar">Confirmar pagamento</button>
        </form>
    </div>
</body>
</html>
