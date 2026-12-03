<?php
include __DIR__ . '/verificar.php';
$titulo = 'Estoque de medicamentos';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (isset($_POST['movimentar'])) {
            $id = (int) campo('medicamento_id');
            $tipo = campo('tipo');
            $motivo = campo('motivo');
            $dataRegistro = date('Y-m-d H:i');
            $quantidade = filter_var(campo('quantidade'), FILTER_VALIDATE_INT);
            if ($quantidade === false || $quantidade < 1 || $motivo == '' || !in_array($tipo, array('Entrada', 'Saída'))) {
                throw new Exception('Informe uma quantidade inteira positiva, o tipo e o motivo.');
            }
            if (!ctype_digit(campo('medicamento_id')) || $id < 1) {
                throw new Exception('Selecione um medicamento cadastrado.');
            }
            // A quantidade original vai para o histórico. A alteração pode ser negativa.
            $alteracao = $quantidade;
            if ($tipo == 'Saída') {
                $alteracao = -$quantidade;
            }
            // O banco salva o saldo e o histórico juntos.
            $pdo->beginTransaction();
            $sql = $pdo->prepare('UPDATE medicamentos SET quantidade = quantidade + ? WHERE id = ?');
            $sql->execute(array($alteracao, $id));
            $sql = $pdo->prepare('INSERT INTO movimentacoes (medicamento_id, tipo, quantidade, motivo, data_registro) VALUES (?, ?, ?, ?, ?)');
            $sql->execute(array($id, $tipo, $quantidade, $motivo, $dataRegistro));
            $pdo->commit();
        } else {
            $nome = campo('nome');
            $unidade = campo('unidade');
            $estoqueMinimo = filter_var(campo('estoque_minimo'), FILTER_VALIDATE_INT);
            if ($nome == '' || $unidade == '' || $estoqueMinimo === false || $estoqueMinimo < 0) {
                throw new Exception('Preencha nome, unidade e um estoque mínimo inteiro maior ou igual a zero.');
            }
            $sql = $pdo->prepare('INSERT INTO medicamentos (nome, unidade, estoque_minimo) VALUES (?, ?, ?)');
            $sql->execute(array($nome, $unidade, $estoqueMinimo));
        }
        header('Location: estoque.php');
        exit;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $erro = 'O banco não salvou a alteração. Confira a quantidade disponível.';
        if (!($e instanceof PDOException)) {
            $erro = $e->getMessage();
        }
    }
}
$opcoes = $pdo->query('SELECT * FROM medicamentos ORDER BY nome');
$medicamentos = $pdo->query('SELECT * FROM medicamentos ORDER BY nome');
$movimentacoes = $pdo->query('SELECT movimentacoes.*, medicamentos.nome FROM movimentacoes JOIN medicamentos ON medicamentos.id = movimentacoes.medicamento_id ORDER BY movimentacoes.id DESC');
include __DIR__ . '/cabecalho.php';
?>
<section class="caixa">
    <h2>Entrada ou saída</h2>
    <?php if ($erro != '') { ?>
    <p class="erro"><?php echo texto($erro); ?></p>
    <?php } ?>
    <form method="post">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        <label for="medicamento_id">Medicamento</label>
        <select id="medicamento_id" name="medicamento_id">
            <?php while ($medicamento = $opcoes->fetch()) { ?>
            <option value="<?php echo $medicamento['id']; ?>"><?php echo texto($medicamento['nome']); ?></option>
            <?php } ?>
        </select>
        <label for="tipo">Tipo</label>
        <select name="tipo" id="tipo">
            <option>Entrada</option>
            <option>Saída</option>
        </select>
        <label for="quantidade">Quantidade</label>
        <input type="number" min="1" step="1" name="quantidade" id="quantidade" required>
        <label for="motivo">Motivo</label>
        <input name="motivo" id="motivo" required>
        <button class="botao" type="submit" name="movimentar">Confirmar movimentação</button>
        <a href="estoque.php">Voltar</a>
    </form>
</section>
<section class="caixa">
    <h2>Cadastrar medicamento</h2>
    <?php if ($erro != '') { ?>
    <p class="erro"><?php echo texto($erro); ?></p>
    <?php } ?>
    <form method="post">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        <label for="nome">Nome do medicamento</label>
        <input id="nome" name="nome" required>
        <label for="unidade">Unidade (caixa, frasco, comprimido...)</label>
        <input id="unidade" name="unidade" required>
        <label for="estoque_minimo">Estoque mínimo</label>
        <input type="number" min="0" step="1" id="estoque_minimo" name="estoque_minimo" value="5" required>
        <button class="botao" type="submit">Cadastrar medicamento</button>
    </form>
</section>
<section class="caixa">
    <h2>Quantidade disponível</h2>
    <div class="rolagem-tabela">
        <table>
            <thead>
                <tr>
                    <th>Medicamento</th>
                    <th>Unidade</th>
                    <th>Quantidade</th>
                    <th>Mínimo</th>
                    <th>Alerta</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $medicamentos->fetch()) { ?>
                <tr>
                    <td><?php echo texto($item['nome']); ?></td>
                    <td><?php echo texto($item['unidade']); ?></td>
                    <td><?php echo $item['quantidade']; ?></td>
                    <td><?php echo $item['estoque_minimo']; ?></td>
                    <td>
                        <?php if ($item['quantidade'] <= $item['estoque_minimo']) { ?>
                        <span class="estoque-baixo">Estoque baixo</span>
                        <?php } else { echo 'Disponível'; } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
<section class="caixa">
    <h2>Histórico de entradas e saídas</h2>
    <div class="rolagem-tabela">
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Medicamento</th>
                    <th>Tipo</th>
                    <th>Quantidade</th>
                    <th>Motivo</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $movimentacoes->fetch()) { ?>
                <tr>
                    <td><?php echo texto($item['data_registro']); ?></td>
                    <td><?php echo texto($item['nome']); ?></td>
                    <td><?php echo texto($item['tipo']); ?></td>
                    <td><?php echo $item['quantidade']; ?></td>
                    <td><?php echo texto($item['motivo']); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/rodape.php'; ?>

