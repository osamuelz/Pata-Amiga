<?php
include __DIR__ . '/verificar.php';
$titulo = 'Pets';
$erro = '';
$id = 0;
// 1. Valores iniciais do formulário.
$nome = '';
$especie = 'Cachorro';
$raca = '';
$sexo = 'Fêmea';
$nascimento = '';
$peso = '';
$cor = '';
$observacoes = '';
$tutor_id = '';
$foto = '';
$novaFoto = '';

// 2. Se a URL tem um id, buscamos os dados para editar.
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $sql = $pdo->prepare('SELECT * FROM pets WHERE id = ?');
    $sql->execute(array($id));
    $registro = $sql->fetch();
    if (!$registro) {
        header('Location: pets.php');
        exit;
    }
    $nome = $registro['nome'];
    $especie = $registro['especie'];
    $raca = $registro['raca'];
    $sexo = $registro['sexo'];
    $nascimento = $registro['nascimento'];
    $peso = $registro['peso'];
    $cor = $registro['cor'];
    $observacoes = $registro['observacoes'];
    $tutor_id = $registro['tutor_id'];
    $foto = $registro['foto'];
}

// 3. Recebemos os botões e os campos enviados pelo formulário.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (isset($_POST['excluir'])) {
            $sql = $pdo->prepare('SELECT foto FROM pets WHERE id = ?');
            $sql->execute(array(campo('excluir')));
            $fotoExcluir = $sql->fetchColumn();
            $sql = $pdo->prepare('DELETE FROM pets WHERE id = ?');
            $sql->execute(array(campo('excluir')));
            if ($fotoExcluir && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $fotoExcluir)) {
                if (is_file($pastaFotos . '/' . $fotoExcluir)) {
                    unlink($pastaFotos . '/' . $fotoExcluir);
                }
            }
            header('Location: pets.php');
            exit;
        }
        $nome = campo('nome');
        $especie = campo('especie');
        $raca = campo('raca');
        $sexo = campo('sexo');
        $nascimento = campo('nascimento');
        $peso = campo('peso');
        $cor = campo('cor');
        $observacoes = campo('observacoes');
        $tutor_id = campo('tutor_id');
        if ($nome == '' || !in_array($especie, array('Cachorro', 'Gato', 'Outro')) || !in_array($sexo, array('Fêmea', 'Macho', 'Não informado'))) {
            throw new Exception('Preencha o nome, a espécie e o sexo do pet.');
        }
        if (!dataValida($nascimento) || $nascimento > date('Y-m-d') || !is_numeric($peso) || !is_finite((float) $peso) || (float) $peso < 0) {
            throw new Exception('Informe nascimento válido e peso maior ou igual a zero.');
        }
        if (!ctype_digit($tutor_id) || (int) $tutor_id < 1) {
            throw new Exception('Selecione um tutor cadastrado.');
        }
        $sql = $pdo->prepare('SELECT id FROM tutores WHERE id = ?');
        $sql->execute(array($tutor_id));
        if (!$sql->fetch()) {
            throw new Exception('O tutor não foi encontrado.');
        }

        // O PHP recebe a foto em $_FILES porque o formulário usa multipart/form-data.
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] != UPLOAD_ERR_NO_FILE) {
            $arquivo = $_FILES['foto'];
            if ($arquivo['error'] != UPLOAD_ERR_OK || $arquivo['size'] > 2 * 1024 * 1024) {
                throw new Exception('Envie uma foto JPG, PNG ou WebP de até 2 MB.');
            }
            $imagem = @getimagesize($arquivo['tmp_name']);
            $tipos = array('image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp');
            if (!$imagem || !isset($tipos[$imagem['mime']]) || $imagem[0] > 6000 || $imagem[1] > 6000) {
                throw new Exception('O arquivo precisa ser uma foto JPG, PNG ou WebP de até 6000 pixels por lado.');
            }
            // O nome aleatório impede substituir arquivos e não usa o nome enviado.
            $novaFoto = bin2hex(random_bytes(16)) . '.' . $tipos[$imagem['mime']];
            if (!move_uploaded_file($arquivo['tmp_name'], $pastaFotos . '/' . $novaFoto)) {
                throw new Exception('Não foi possível guardar a foto. Tente novamente.');
            }
        }
        $fotoSalvar = $foto;
        if ($novaFoto != '') {
            $fotoSalvar = $novaFoto;
        }
        if ($id == 0) {
            $sql = $pdo->prepare('INSERT INTO pets (nome, especie, raca, sexo, nascimento, peso, cor, observacoes, tutor_id, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $sql->execute(array($nome, $especie, $raca, $sexo, $nascimento, $peso, $cor, $observacoes, $tutor_id, $fotoSalvar));
        } else {
            $sql = $pdo->prepare('UPDATE pets SET nome = ?, especie = ?, raca = ?, sexo = ?, nascimento = ?, peso = ?, cor = ?, observacoes = ?, tutor_id = ?, foto = ? WHERE id = ?');
            $sql->execute(array($nome, $especie, $raca, $sexo, $nascimento, $peso, $cor, $observacoes, $tutor_id, $fotoSalvar, $id));
        }
        if ($novaFoto != '' && $foto != '' && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $foto)) {
            if (is_file($pastaFotos . '/' . $foto)) {
                unlink($pastaFotos . '/' . $foto);
            }
        }
        header('Location: pets.php');
        exit;
    } catch (Exception $e) {
        if ($novaFoto != '' && is_file($pastaFotos . '/' . $novaFoto)) {
            unlink($pastaFotos . '/' . $novaFoto);
        }
        $erro = 'Não foi possível salvar: confira os campos e os vínculos do cadastro.';
        if (!($e instanceof PDOException)) {
            $erro = $e->getMessage();
        }
    }
}

$tutores = $pdo->query('SELECT * FROM tutores ORDER BY nome');
$registros = $pdo->query('SELECT pets.*, tutores.nome AS tutor FROM pets JOIN tutores ON tutores.id = pets.tutor_id ORDER BY pets.nome');
// 4. A parte abaixo mostra o formulário e a lista.
include __DIR__ . '/cabecalho.php';
?>
<section class="caixa">
    <h2>Cadastro</h2>
    <p class="ajuda">Preencha os dados fictícios para o projeto acadêmico.</p>
    <?php if ($erro != '') { ?>
    <p class="erro" role="alert"><?php echo texto($erro); ?></p>
    <?php } ?>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        <label for="nome">Nome do pet</label>
        <input id="nome" type="text" name="nome" value="<?php echo texto($nome); ?>" required>
        <label for="especie">Espécie</label>
        <select id="especie" name="especie" required>
            <option <?php if ($especie == 'Cachorro') { echo 'selected'; } ?>>Cachorro</option>
            <option <?php if ($especie == 'Gato') { echo 'selected'; } ?>>Gato</option>
            <option <?php if ($especie == 'Outro') { echo 'selected'; } ?>>Outro</option>
        </select>
        <label for="raca">Raça</label>
        <input id="raca" type="text" name="raca" value="<?php echo texto($raca); ?>">
        <label for="sexo">Sexo</label>
        <select id="sexo" name="sexo" required>
            <option <?php if ($sexo == 'Fêmea') { echo 'selected'; } ?>>Fêmea</option>
            <option <?php if ($sexo == 'Macho') { echo 'selected'; } ?>>Macho</option>
            <option <?php if ($sexo == 'Não informado') { echo 'selected'; } ?>>Não informado</option>
        </select>
        <label for="nascimento">Nascimento</label>
        <input id="nascimento" type="date" name="nascimento" value="<?php echo texto($nascimento); ?>" required>
        <label for="peso">Peso (kg)</label>
        <input id="peso" type="number" name="peso" value="<?php echo texto($peso); ?>" min="0" step="0.01" required>
        <label for="cor">Cor</label>
        <input id="cor" type="text" name="cor" value="<?php echo texto($cor); ?>">
        <label for="observacoes">Observações</label>
        <textarea id="observacoes" name="observacoes" rows="3"><?php echo texto($observacoes); ?></textarea>
        <label for="tutor_id">Tutor</label>
        <select id="tutor_id" name="tutor_id" required>
            <option value="">Selecione o tutor</option>
            <?php while ($tutor = $tutores->fetch()) { ?>
            <option value="<?php echo $tutor['id']; ?>" <?php if ($tutor_id == $tutor['id']) { echo 'selected'; } ?>><?php echo texto($tutor['nome']); ?></option>
            <?php } ?>
        </select>
        <label for="foto">Fotografia do pet</label>
        <input id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp" aria-describedby="ajuda-foto">
        <p class="ajuda" id="ajuda-foto">JPG, PNG ou WebP de até 2 MB. Na edição, deixe vazio para manter a foto atual.</p>
        <?php if ($foto != '') { ?>
        <img class="foto-pet" src="foto.php?id=<?php echo $id; ?>" alt="Foto de <?php echo texto($nome); ?>">
        <?php } ?>
        <div class="botoes">
            <button class="botao" type="submit">Salvar cadastro</button>
            <a class="botao contorno" href="pets.php">Voltar à lista</a>
        </div>
    </form>
</section>
<section class="caixa">
    <h2>Cadastros</h2>
    <div class="rolagem-tabela">
        <table>
            <thead>
                <tr>
                    <th>Fotografia</th>
                    <th>Nome</th>
                    <th>Espécie</th>
                    <th>Raça</th>
                    <th>Sexo</th>
                    <th>Peso (kg)</th>
                    <th>Tutor</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $registros->fetch()) { ?>
                <tr>
                    <td>
                        <?php if ($item['foto'] != '') { ?>
                        <img class="foto-pet miniatura" src="foto.php?id=<?php echo $item['id']; ?>" alt="Foto de <?php echo texto($item['nome']); ?>" loading="lazy">
                        <?php } else { echo 'Sem foto'; } ?>
                    </td>
                    <td><?php echo texto($item['nome']); ?></td>
                    <td><?php echo texto($item['especie']); ?></td>
                    <td><?php echo texto($item['raca']); ?></td>
                    <td><?php echo texto($item['sexo']); ?></td>
                    <td><?php echo texto($item['peso']); ?></td>
                    <td><?php echo texto($item['tutor']); ?></td>
                    <td class="acoes">
                        <a href="pets.php?id=<?php echo $item['id']; ?>">Editar e ver histórico</a>
                        <form method="post">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        <button name="excluir" value="<?php echo $item['id']; ?>">Excluir</button></form>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
<?php if ($id > 0) {
$consultas = $pdo->prepare('SELECT consultas.*, veterinarios.nome AS veterinario
    FROM consultas
    JOIN veterinarios ON veterinarios.id = consultas.veterinario_id
    WHERE pet_id = ?
    ORDER BY data_consulta DESC');
$consultas->execute(array($id));
$prontuarios = $pdo->prepare('SELECT prontuarios.*, veterinarios.nome AS veterinario
    FROM prontuarios
    JOIN consultas ON consultas.id = prontuarios.consulta_id
    JOIN veterinarios ON veterinarios.id = consultas.veterinario_id
    WHERE consultas.pet_id = ?
    ORDER BY prontuarios.id DESC');
$prontuarios->execute(array($id));
?>
<div id="historico">
<section class="caixa">
    <h2>Histórico de consultas</h2>
    <?php while ($consulta = $consultas->fetch()) { ?>
    <article class="registro">
        <h3><?php echo date('d/m/Y H:i', strtotime($consulta['data_consulta'])); ?> · <?php echo texto($consulta['status']); ?></h3>
        <p><?php echo texto($consulta['veterinario']); ?> · <?php echo texto($consulta['motivo']); ?></p>
        <p><?php echo texto($consulta['observacoes']); ?></p>
    </article>
    <?php } ?>
</section>
<section class="caixa">
    <h2>Prontuário eletrônico</h2>
    <?php while ($registro = $prontuarios->fetch()) { ?>
    <article class="registro">
        <h3><?php echo texto($registro['data_registro']); ?> · <?php echo texto($registro['veterinario']); ?></h3>
        <p>
            <strong>Diagnóstico:</strong>
            <?php echo texto($registro['diagnostico']); ?>
        </p>
        <p>
            <strong>Medicamentos prescritos:</strong>
            <?php echo texto($registro['medicamentos']); ?>
        </p>
        <p>
            <strong>Observações:</strong>
            <?php echo texto($registro['observacoes']); ?>
        </p>
    </article>
    <?php } ?>
    <a class="botao" href="prontuarios.php">Registrar atendimento</a>
</section>
</div>
<?php } ?>
<?php include __DIR__ . '/rodape.php'; ?>

