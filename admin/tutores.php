<?php
include __DIR__ . '/verificar.php';
$titulo = 'Tutores';
$erro = '';
$id = 0;
// 1. Valores iniciais do formulário.
$nome = '';
$cpf = '';
$telefone = '';
$email = '';
$endereco = '';
$contaTutor = false;
$podeAlterarLogin = true;

// 2. Se a URL tem um id, buscamos os dados para editar.
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $sql = $pdo->prepare('SELECT * FROM tutores WHERE id = ?');
    $sql->execute(array($id));
    $registro = $sql->fetch();
    if (!$registro) {
        header('Location: tutores.php');
        exit;
    }
    $nome = $registro['nome'];
    $cpf = $registro['cpf'];
    $telefone = $registro['telefone'];
    $email = $registro['email'];
    $endereco = $registro['endereco'];
    $sql = $pdo->prepare('SELECT id, email FROM usuarios WHERE tutor_id = ?');
    $sql->execute(array($id));
    $contaTutor = $sql->fetch();
    $podeAlterarLogin = $administradorPrincipal || ($contaTutor && $contaTutor['id'] == $usuario['id']);
}

// 3. Recebemos os botões e os campos enviados pelo formulário.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (isset($_POST['excluir'])) {
            $sql = $pdo->prepare('SELECT id FROM usuarios WHERE tutor_id = ?');
            $sql->execute(array(campo('excluir')));
            if ($sql->fetch() && !$administradorPrincipal) {
                throw new Exception('Somente o administrador principal pode excluir tutores que possuem login.');
            }
            $sql = $pdo->prepare('DELETE FROM tutores WHERE id = ?');
            $sql->execute(array(campo('excluir')));
            header('Location: tutores.php');
            exit;
        }
        $nome = campo('nome');
        $cpf = campo('cpf');
        $telefone = campo('telefone');
        $email = campo('email');
        $endereco = campo('endereco');
        if ($nome == '' || $cpf == '' || $telefone == '' || $email == '' || $endereco == '') {
            throw new Exception('Preencha nome, CPF fictício, telefone, e-mail e endereço.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Informe um e-mail válido.');
        }
        $senha = campo('senha', false);
        if (!$podeAlterarLogin && ($email != $registro['email'] || $senha != '')) {
            throw new Exception('Somente o próprio tutor ou o administrador principal pode alterar esse login.');
        }
        if (($id == 0 || (!$contaTutor && $podeAlterarLogin)) && $senha == '') {
            throw new Exception('Defina uma senha para o tutor acessar o painel.');
        }
        // Os dados e o login são salvos juntos. Um e-mail repetido não deixa cadastro incompleto.
        $pdo->beginTransaction();
        if ($id == 0) {
            $sql = $pdo->prepare('INSERT INTO tutores (nome, cpf, telefone, email, endereco, data_cadastro) VALUES (?, ?, ?, ?, ?, ?)');
            $sql->execute(array($nome, $cpf, $telefone, $email, $endereco, date('Y-m-d')));
            $id = (int) $pdo->lastInsertId();
        } else {
            $sql = $pdo->prepare('UPDATE tutores SET nome = ?, cpf = ?, telefone = ?, email = ?, endereco = ? WHERE id = ?');
            $sql->execute(array($nome, $cpf, $telefone, $email, $endereco, $id));
        }
        if (!$contaTutor && $podeAlterarLogin) {
            $sql = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, tipo_perfil, tutor_id) VALUES (?, ?, ?, 'atendente', ?)");
            $sql->execute(array($nome, $email, password_hash($senha, PASSWORD_DEFAULT), $id));
        } elseif ($contaTutor) {
            $sql = $pdo->prepare('UPDATE usuarios SET nome = ?, email = ? WHERE tutor_id = ? AND principal = 0');
            $sql->execute(array($nome, $email, $id));
            if ($senha != '') {
                $sql = $pdo->prepare('UPDATE usuarios SET senha = ? WHERE tutor_id = ? AND principal = 0');
                $sql->execute(array(password_hash($senha, PASSWORD_DEFAULT), $id));
            }
        }
        $pdo->commit();
        header('Location: tutores.php');
        exit;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $erro = 'Não foi possível salvar: confira se o e-mail já está em uso ou se há pets vinculados ao tutor.';
        if (!($e instanceof PDOException)) {
            $erro = $e->getMessage();
        }
    }
}

$registros = $pdo->query('SELECT tutores.*, usuarios.id AS login_id FROM tutores LEFT JOIN usuarios ON usuarios.tutor_id = tutores.id ORDER BY tutores.nome');
// 4. A parte abaixo mostra o formulário e a lista.
include __DIR__ . '/cabecalho.php';
?>
<section class="caixa">
    <h2>Cadastro</h2>
    <p class="ajuda">Use dados fictícios. O e-mail e a senha do tutor permitem entrar no painel pelo mesmo login da equipe. A gestão de usuários é exclusiva do administrador principal.</p>
    <?php if ($erro != '') { ?>
    <p class="erro" role="alert"><?php echo texto($erro); ?></p>
    <?php } ?>
    <form method="post">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        <label for="nome">Nome</label>
        <input id="nome" type="text" name="nome" value="<?php echo texto($nome); ?>" required>
        <label for="cpf">CPF fictício</label>
        <input id="cpf" type="text" name="cpf" value="<?php echo texto($cpf); ?>" required>
        <label for="telefone">Telefone fictício</label>
        <input id="telefone" type="tel" name="telefone" value="<?php echo texto($telefone); ?>" required>
        <label for="email">E-mail</label>
        <input id="email" type="email" name="email" value="<?php echo texto($email); ?>" <?php if (!$podeAlterarLogin) { echo 'readonly'; } ?> required>
        <?php if ($podeAlterarLogin) { ?>
        <label for="senha">Senha de acesso <?php echo $contaTutor ? '(deixe vazia para manter)' : '(obrigatória)'; ?></label>
        <input id="senha" type="password" name="senha" autocomplete="new-password" <?php if (!$contaTutor) { echo 'required'; } ?>>
        <?php } ?>
        <label for="endereco">Endereço fictício</label>
        <input id="endereco" type="text" name="endereco" value="<?php echo texto($endereco); ?>" required>
        <div class="botoes">
            <button class="botao" type="submit">Salvar cadastro</button>
            <a class="botao contorno" href="tutores.php">Voltar à lista</a>
        </div>
    </form>
</section>
<section class="caixa">
    <h2>Cadastros</h2>
    <div class="rolagem-tabela">
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>CPF fictício</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th>Endereço</th>
                    <th>Cadastro</th>
                    <th>Acesso ao painel</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $registros->fetch()) { ?>
                <tr>
                    <td><?php echo texto($item['nome']); ?></td>
                    <td><?php echo texto($item['cpf']); ?></td>
                    <td><?php echo texto($item['telefone']); ?></td>
                    <td><?php echo texto($item['email']); ?></td>
                    <td><?php echo texto($item['endereco']); ?></td>
                    <td><?php echo texto($item['data_cadastro']); ?></td>
                    <td><?php echo $item['login_id'] ? 'Ativo' : 'Definir senha na edição'; ?></td>
                    <td class="acoes">
                        <a href="tutores.php?id=<?php echo $item['id']; ?>">Editar</a>
                        <?php if ($administradorPrincipal || !$item['login_id']) { ?>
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

