<?php
include __DIR__ . '/verificar.php';
if (!$administradorPrincipal) {
    http_response_code(403);
    exit('Acesso restrito ao administrador principal.');
}
$titulo = 'Usuários';
$erro = '';
$id = 0;
// 1. Valores iniciais do formulário.
$nome = '';
$email = '';
$tipo_perfil = 'atendente';

// 2. Se a URL tem um id, buscamos os dados para editar.
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $sql = $pdo->prepare('SELECT * FROM usuarios WHERE id = ?');
    $sql->execute(array($id));
    $registro = $sql->fetch();
    if (!$registro) {
        header('Location: usuarios.php');
        exit;
    }
    if ($registro['tutor_id'] !== null) {
        header('Location: tutores.php?id=' . $registro['tutor_id']);
        exit;
    }
    $nome = $registro['nome'];
    $email = $registro['email'];
    $tipo_perfil = $registro['tipo_perfil'];
}

// 3. Recebemos os botões e os campos enviados pelo formulário.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (isset($_POST['excluir'])) {
            if (campo('excluir') == $usuario['id']) {
                header('Location: usuarios.php');
                exit;
            }
            $sql = $pdo->prepare('SELECT tutor_id FROM usuarios WHERE id = ?');
            $sql->execute(array(campo('excluir')));
            $alvo = $sql->fetch();
            if ($alvo && $alvo['tutor_id'] !== null) {
                throw new Exception('Exclua o cadastro e seu acesso pela página Tutores.');
            }
            $sql = $pdo->prepare('DELETE FROM usuarios WHERE id = ? AND principal = 0');
            $sql->execute(array(campo('excluir')));
            header('Location: usuarios.php');
            exit;
        }
        $nome = campo('nome');
        $email = campo('email');
        $senha = campo('senha', false);
        $perfil = campo('tipo_perfil');
        if ($nome == '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Preencha o nome e um e-mail válido.');
        }
        if ($perfil != 'admin' && $perfil != 'atendente') {
            throw new Exception('Selecione um perfil válido.');
        }
        if ($id == $usuario['id'] && $perfil != 'admin') {
            throw new Exception('Mantenha sua própria conta como administrador.');
        }
        if ($id == 0) {
            if ($senha == '') {
                $erro = 'Preencha a senha do novo usuário.';
            } else {
                $senhaGuardada = password_hash($senha, PASSWORD_DEFAULT);
                $sql = $pdo->prepare('INSERT INTO usuarios (nome, email, senha, tipo_perfil) VALUES (?, ?, ?, ?)');
                $sql->execute(array($nome, $email, $senhaGuardada, $perfil));
            }
        } else {
            $sql = $pdo->prepare('UPDATE usuarios SET nome = ?, email = ?, tipo_perfil = ? WHERE id = ?');
            $sql->execute(array($nome, $email, $perfil, $id));
            if ($senha != '') {
                $sql = $pdo->prepare('UPDATE usuarios SET senha = ? WHERE id = ?');
                $sql->execute(array(password_hash($senha, PASSWORD_DEFAULT), $id));
            }
        }
        if ($erro == '') {
            header('Location: usuarios.php');
            exit;
        }
    } catch (Exception $e) {
        $erro = 'Não foi possível salvar: confira os campos e os vínculos do cadastro.';
        if (!($e instanceof PDOException)) {
            $erro = $e->getMessage();
        }
    }
}

$registros = $pdo->query('SELECT id, nome, email, tipo_perfil, principal, tutor_id FROM usuarios ORDER BY nome');
// 4. A parte abaixo mostra o formulário e a lista.
include __DIR__ . '/cabecalho.php';
?>
<section class="caixa">
    <h2>Cadastro da equipe</h2>
    <p>Somente o administrador principal gerencia usuários. Tutores acessam os módulos do painel e têm o login configurado em Tutores.</p>
    <?php if ($erro != '') { ?>
    <p class="erro"><?php echo texto($erro); ?></p>
    <?php } ?>
    <form method="post">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        <label for="nome">Nome</label>
        <input id="nome" name="nome" type="text" value="<?php echo texto($nome); ?>" required>
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" value="<?php echo texto($email); ?>" required>
        <label for="senha">Senha (deixe vazia na edição para manter)</label>
        <input id="senha" name="senha" type="password" >
        <label for="tipo_perfil">Perfil</label>
        <select name="tipo_perfil" id="tipo_perfil">
            <option value="atendente" <?php if ($tipo_perfil == 'atendente') { echo 'selected'; } ?>>Atendente</option>
            <option value="admin" <?php if ($tipo_perfil == 'admin') { echo 'selected'; } ?>>Administrador</option>
        </select>
        <button class="botao" type="submit">Salvar usuário</button>
        <a href="usuarios.php">Voltar à lista</a>
    </form>
</section>
<section class="caixa">
    <h2>Equipe cadastrada</h2>
    <div class="rolagem-tabela">
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Perfil</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $registros->fetch()) { ?>
                <tr>
                    <td><?php echo texto($item['nome']); ?></td>
                    <td><?php echo texto($item['email']); ?></td>
                    <td><?php echo $item['principal'] ? 'Administrador principal' : ($item['tutor_id'] !== null ? 'Tutor' : texto($item['tipo_perfil'])); ?></td>
                    <td class="acoes">
                        <a href="<?php echo $item['tutor_id'] !== null ? 'tutores.php?id=' . $item['tutor_id'] : 'usuarios.php?id=' . $item['id']; ?>">Editar</a>
                        <?php if ($item['id'] != $usuario['id'] && $item['tutor_id'] === null) { ?>
                        <form method="post">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        <button name="excluir" value="<?php echo $item['id']; ?>">Excluir</button></form>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/rodape.php'; ?>

