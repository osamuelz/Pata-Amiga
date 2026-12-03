<?php
include __DIR__ . '/verificar.php';
$titulo = 'Consultas';
$erro = '';
$id = 0;
// 1. Valores iniciais do formulário.
$petEscolhido = '';
$veterinarioEscolhido = '';
$dataConsulta = '';
$descricao = '';
$observacoes = '';
$status = 'Agendada';

// 2. Se a URL tem um id, buscamos os dados para editar.
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $sql = $pdo->prepare('SELECT * FROM consultas WHERE id = ?');
    $sql->execute(array($id));
    $registro = $sql->fetch();
    if (!$registro) {
        header('Location: consultas.php');
        exit;
    }
    $petEscolhido = $registro['pet_id'];
    $veterinarioEscolhido = $registro['veterinario_id'];
    $dataConsulta = $registro['data_consulta'];
    $descricao = $registro['motivo'];
    $observacoes = $registro['observacoes'];
    $status = $registro['status'];
}

// 3. Recebemos os botões e os campos enviados pelo formulário.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (isset($_POST['cancelar'])) {
            $sql = $pdo->prepare("UPDATE consultas SET status = 'Cancelada' WHERE id = ?");
            $sql->execute(array(campo('cancelar')));
            header('Location: consultas.php');
            exit;
        }
        $pet = campo('pet_id');
        $veterinario = campo('veterinario_id');
        $data = campo('data');
        $horario = campo('horario');
        $dataCompleta = $data . 'T' . $horario;
        $dataConsulta = $dataCompleta;
        $petEscolhido = $pet;
        $veterinarioEscolhido = $veterinario;
        $descricao = campo('descricao');
        $observacoes = campo('observacoes');
        $status = campo('status');
        if (!ctype_digit($pet) || (int) $pet < 1 || !ctype_digit($veterinario) || (int) $veterinario < 1) {
            throw new Exception('Selecione um pet cadastrado e um veterinário.');
        }
        if (!dataValida($data) || !preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $horario) || $descricao == '') {
            throw new Exception('Preencha uma data válida, horário válido e descrição.');
        }
        $opcoesStatus = array('Agendada', 'Confirmada', 'Em atendimento', 'Concluída', 'Cancelada');
        if (!in_array($status, $opcoesStatus)) {
            throw new Exception('Selecione um status válido.');
        }
        $sql = $pdo->prepare('SELECT id FROM veterinarios WHERE id = ?');
        $sql->execute(array($veterinario));
        if (!$sql->fetch()) {
            throw new Exception('O veterinário não foi encontrado.');
        }
        // O tutor é o responsável pelo pet escolhido.
        $sql = $pdo->prepare('SELECT tutor_id FROM pets WHERE id = ?');
        $sql->execute(array($pet));
        $tutor = $sql->fetchColumn();
        if (!$tutor) {
            throw new Exception('O pet não foi encontrado.');
        }
        if ($id == 0) {
            $sql = $pdo->prepare('INSERT INTO consultas (tutor_id, pet_id, veterinario_id, data_consulta, motivo, observacoes, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $sql->execute(array($tutor, $pet, $veterinario, $dataCompleta, $descricao, $observacoes, $status));
        } else {
            $sql = $pdo->prepare('UPDATE consultas SET tutor_id = ?, pet_id = ?, veterinario_id = ?, data_consulta = ?, motivo = ?, observacoes = ?, status = ? WHERE id = ?');
            $sql->execute(array($tutor, $pet, $veterinario, $dataCompleta, $descricao, $observacoes, $status, $id));
        }
        header('Location: consultas.php');
        exit;
    } catch (Exception $e) {
        $erro = 'Não foi possível salvar: confira os campos e os vínculos do cadastro.';
        if (!($e instanceof PDOException)) {
            $erro = $e->getMessage();
        }
    }
}

$pets = $pdo->query('SELECT pets.*, tutores.nome AS tutor FROM pets JOIN tutores ON tutores.id = pets.tutor_id ORDER BY pets.nome');
$veterinarios = $pdo->query('SELECT * FROM veterinarios ORDER BY nome');
$consultas = $pdo->query('SELECT consultas.*, pets.nome AS pet, tutores.nome AS tutor, veterinarios.nome AS veterinario
    FROM consultas
    JOIN pets ON pets.id = consultas.pet_id
    JOIN tutores ON tutores.id = consultas.tutor_id
    JOIN veterinarios ON veterinarios.id = consultas.veterinario_id
    ORDER BY data_consulta DESC');
// 4. A parte abaixo mostra o formulário e a lista.
include __DIR__ . '/cabecalho.php';
?>
<section class="caixa">
    <h2>Agendamento de consulta</h2>
    <p>Cadastre o tutor, o pet e o veterinário antes de agendar. O tutor é preenchido a partir do pet escolhido.</p>
    <?php if ($erro != '') { ?>
    <p class="erro"><?php echo texto($erro); ?></p>
    <?php } ?>
    <form method="post">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        <label for="pet_id">Pet</label>
        <select id="pet_id" name="pet_id" required>
            <option value="">Selecione</option>
            <?php while ($pet = $pets->fetch()) { ?>
            <option value="<?php echo $pet['id']; ?>" <?php if ($petEscolhido == $pet['id']) { echo 'selected'; } ?>><?php echo texto($pet['nome']); ?> — Tutor: <?php echo texto($pet['tutor']); ?></option>
            <?php } ?>
        </select>
        <label for="veterinario_id">Veterinário</label>
        <select id="veterinario_id" name="veterinario_id" required>
            <option value="">Selecione</option>
            <?php while ($veterinario = $veterinarios->fetch()) { ?>
            <option value="<?php echo $veterinario['id']; ?>" <?php if ($veterinarioEscolhido == $veterinario['id']) { echo 'selected'; } ?>><?php echo texto($veterinario['nome']); ?> (<?php echo texto($veterinario['situacao']); ?>)</option>
            <?php } ?>
        </select>
        <label for="data">Data</label>
        <input id="data" name="data" type="date" value="<?php echo substr($dataConsulta, 0, 10); ?>" required>
        <label for="horario">Horário</label>
        <input id="horario" name="horario" type="time" value="<?php echo substr($dataConsulta, 11, 5); ?>" required>
        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" rows="3" required>
            <?php echo texto($descricao); ?>
        </textarea>
        <label for="observacoes">Observações</label>
        <textarea id="observacoes" name="observacoes" rows="3" >
            <?php echo texto($observacoes); ?>
        </textarea>
        <label for="status">Status</label>
        <select id="status" name="status">
            <option <?php if ($status == 'Agendada') { echo 'selected'; } ?>>Agendada</option>
            <option <?php if ($status == 'Confirmada') { echo 'selected'; } ?>>Confirmada</option>
            <option <?php if ($status == 'Em atendimento') { echo 'selected'; } ?>>Em atendimento</option>
            <option <?php if ($status == 'Concluída') { echo 'selected'; } ?>>Concluída</option>
            <option <?php if ($status == 'Cancelada') { echo 'selected'; } ?>>Cancelada</option>
        </select>
        <div class="botoes">
            <button class="botao" type="submit">Salvar consulta</button>
            <a class="botao contorno" href="consultas.php">Voltar à lista</a>
        </div>
    </form>
</section>
<section class="caixa">
    <h2>Consultas e histórico</h2>
    <p>O cancelamento mantém a consulta no histórico do animal.</p>
    <div class="rolagem-tabela">
        <table>
            <thead>
                <tr>
                    <th>Tutor</th>
                    <th>Pet</th>
                    <th>Veterinário</th>
                    <th>Data</th>
                    <th>Horário</th>
                    <th>Descrição</th>
                    <th>Observações</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $consultas->fetch()) { ?>
                <tr>
                    <td><?php echo texto($item['tutor']); ?></td>
                    <td>
                        <a href="pets.php?id=<?php echo $item['pet_id']; ?>"><?php echo texto($item['pet']); ?></a>
                    </td>
                    <td><?php echo texto($item['veterinario']); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($item['data_consulta'])); ?></td>
                    <td><?php echo substr($item['data_consulta'], 11, 5); ?></td>
                    <td><?php echo texto($item['motivo']); ?></td>
                    <td><?php echo texto($item['observacoes']); ?></td>
                    <td><?php echo texto($item['status']); ?></td>
                    <td class="acoes">
                        <a href="consultas.php?id=<?php echo $item['id']; ?>">Editar</a>
                        <form method="post">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        <button name="cancelar" value="<?php echo $item['id']; ?>">Cancelar consulta</button></form>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/rodape.php'; ?>

