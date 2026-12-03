<?php
include __DIR__ . '/verificar.php';
$titulo = 'Financeiro';
$erro = '';
// 1. O botão pagar atualiza um lançamento. O outro formulário cria um novo.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (isset($_POST['pagar'])) {
            $id = (int) campo('pagar');
            $sql = $pdo->prepare("UPDATE financeiro SET situacao = 'Pago' WHERE id = ?");
            $sql->execute(array($id));
        } else {
            $tipo = campo('tipo');
            $descricao = campo('descricao');
            $valor = campo('valor');
            $dataLancamento = campo('data_lancamento');
            $situacao = campo('situacao');
            $consultaId = null;
            if (campo('consulta_id') != '') {
                $consultaId = (int) campo('consulta_id');
            }
            if ($descricao == '' || !dataValida($dataLancamento)) {
                throw new Exception('Preencha a descrição e uma data válida.');
            }
            if (!is_numeric($valor) || !is_finite((float) $valor) || (float) $valor <= 0) {
                throw new Exception('Informe um valor maior que zero.');
            }
            if (!in_array($tipo, array('Receita', 'Despesa')) || !in_array($situacao, array('Pago', 'Pendente'))) {
                throw new Exception('Selecione tipo e situação válidos.');
            }
            if (campo('consulta_id') != '') {
                if (!ctype_digit(campo('consulta_id')) || $consultaId < 1) {
                    throw new Exception('Selecione uma consulta cadastrada.');
                }
                $sql = $pdo->prepare('SELECT id FROM consultas WHERE id = ?');
                $sql->execute(array($consultaId));
                if (!$sql->fetch()) {
                    throw new Exception('A consulta não foi encontrada.');
                }
            }
            $sql = $pdo->prepare('INSERT INTO financeiro (tipo, descricao, valor, data_lancamento, situacao, consulta_id) VALUES (?, ?, ?, ?, ?, ?)');
            $sql->execute(array($tipo, $descricao, $valor, $dataLancamento, $situacao, $consultaId));
        }
        header('Location: financeiro.php');
        exit;
    } catch (Exception $e) {
        $erro = 'Não foi possível salvar. Confira o valor e a consulta escolhida.';
        if (!($e instanceof PDOException)) {
            $erro = $e->getMessage();
        }
    }
}
// 2. Calculamos o resumo e buscamos os lançamentos para a tela.
// SUM soma os valores. COALESCE troca o resultado vazio por zero.
$sql = $pdo->query("SELECT COALESCE(SUM(valor), 0) FROM financeiro WHERE tipo = 'Receita' AND situacao = 'Pago'");
$recebido = $sql->fetchColumn();
$sql = $pdo->query("SELECT COALESCE(SUM(valor), 0) FROM financeiro WHERE tipo = 'Receita' AND situacao = 'Pendente'");
$pendente = $sql->fetchColumn();
$sql = $pdo->query("SELECT COALESCE(SUM(valor), 0) FROM financeiro WHERE tipo = 'Despesa' AND situacao = 'Pago'");
$despesas = $sql->fetchColumn();
$saldo = $recebido - $despesas;
$consultas = $pdo->query('SELECT consultas.*, pets.nome AS pet, tutores.nome AS tutor, veterinarios.nome AS veterinario
    FROM consultas
    JOIN pets ON pets.id = consultas.pet_id
    JOIN tutores ON tutores.id = consultas.tutor_id
    JOIN veterinarios ON veterinarios.id = consultas.veterinario_id
    ORDER BY data_consulta DESC');
$registros = $pdo->query('SELECT financeiro.*, pets.nome AS pet
    FROM financeiro
    LEFT JOIN consultas ON consultas.id = financeiro.consulta_id
    LEFT JOIN pets ON pets.id = consultas.pet_id
    ORDER BY financeiro.id DESC');
include __DIR__ . '/cabecalho.php';
?>
<section class="caixa">
    <h2>Relatório de faturamento — todos os registros</h2>
    <div class="grade-quatro resumo">
        <div>
            <span>Receitas recebidas</span>
            <strong>R$ <?php echo number_format($recebido, 2, ',', '.'); ?></strong>
        </div>
        <div>
            <span>Receitas pendentes</span>
            <strong>R$ <?php echo number_format($pendente, 2, ',', '.'); ?></strong>
        </div>
        <div>
            <span>Despesas pagas</span>
            <strong>R$ <?php echo number_format($despesas, 2, ',', '.'); ?></strong>
        </div>
        <div>
            <span>Saldo realizado</span>
            <strong>R$ <?php echo number_format($saldo, 2, ',', '.'); ?></strong>
        </div>
    </div>
</section>
<section class="caixa">
    <h2>Novo lançamento</h2>
    <?php if ($erro != '') { ?>
    <p class="erro"><?php echo texto($erro); ?></p>
    <?php } ?>
    <form method="post">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        <label for="tipo">Tipo</label>
        <select name="tipo" id="tipo">
            <option>Receita</option>
            <option>Despesa</option>
        </select>
        <label for="descricao">Descrição</label>
        <input name="descricao" id="descricao" required>
        <label for="valor">Valor (R$)</label>
        <input type="number" step="0.01" min="0.01" name="valor" id="valor" required>
        <label for="data_lancamento">Data</label>
        <input type="date" name="data_lancamento" id="data_lancamento" required>
        <label for="situacao">Situação</label>
        <select name="situacao" id="situacao">
            <option>Pendente</option>
            <option>Pago</option>
        </select>
        <label for="consulta_id">Consulta relacionada (opcional)</label>
        <select name="consulta_id" id="consulta_id">
            <option value="">Sem consulta</option>
            <?php while ($consulta = $consultas->fetch()) { ?>
            <option value="<?php echo $consulta['id']; ?>"><?php echo texto($consulta['pet']); ?> · <?php echo texto($consulta['data_consulta']); ?></option>
            <?php } ?>
        </select>
        <button class="botao" type="submit">Guardar lançamento</button>
    </form>
</section>
<section class="caixa">
    <h2>Pagamentos, consultas pagas e pendentes e despesas</h2>
    <div class="rolagem-tabela">
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Tipo</th>
                    <th>Descrição</th>
                    <th>Pet / consulta</th>
                    <th>Valor</th>
                    <th>Situação</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $registros->fetch()) { ?>
                <tr>
                    <td><?php echo texto($item['data_lancamento']); ?></td>
                    <td><?php echo texto($item['tipo']); ?></td>
                    <td><?php echo texto($item['descricao']); ?></td>
                    <td><?php if ($item['pet']) { echo texto($item['pet']); } ?></td>
                    <td>R$ <?php echo number_format($item['valor'], 2, ',', '.'); ?></td>
                    <td><?php echo texto($item['situacao']); ?></td>
                    <td>
                        <?php if ($item['situacao'] == 'Pendente') { ?>
                        <form method="post">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        <button name="pagar" value="<?php echo $item['id']; ?>">Registrar pagamento</button></form>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/rodape.php'; ?>

