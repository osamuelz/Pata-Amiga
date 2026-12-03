<?php
include __DIR__ . '/verificar.php';
$titulo = 'Prontuário eletrônico';
$erro = '';
// 1. Recebemos os dados do atendimento e salvamos no banco.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $consultaId = campo('consulta_id');
    $diagnostico = campo('diagnostico');
    $medicamentos = campo('medicamentos');
    $observacoes = campo('observacoes');
    $dataRegistro = date('Y-m-d H:i');

    if ($diagnostico == '' || !ctype_digit($consultaId) || (int) $consultaId < 1) {
        $erro = 'Selecione uma consulta e preencha o diagnóstico.';
    } else {
        try {
            $sql = $pdo->prepare('INSERT INTO prontuarios (consulta_id, diagnostico, medicamentos, observacoes, data_registro) VALUES (?, ?, ?, ?, ?)');
            $sql->execute(array($consultaId, $diagnostico, $medicamentos, $observacoes, $dataRegistro));
            header('Location: prontuarios.php');
            exit;
        } catch (Exception $e) {
            $erro = 'Não foi possível salvar. Confira a consulta escolhida.';
        }
    }
}
// 2. Buscamos as opções de consulta e os atendimentos para mostrar na tela.
$consultas = $pdo->query('SELECT consultas.*, pets.nome AS pet, tutores.nome AS tutor, veterinarios.nome AS veterinario
    FROM consultas
    JOIN pets ON pets.id = consultas.pet_id
    JOIN tutores ON tutores.id = consultas.tutor_id
    JOIN veterinarios ON veterinarios.id = consultas.veterinario_id
    ORDER BY data_consulta DESC');
$registros = $pdo->query('SELECT prontuarios.*, pets.nome AS pet, pets.id AS pet_id, veterinarios.nome AS veterinario
    FROM prontuarios
    JOIN consultas ON consultas.id = prontuarios.consulta_id
    JOIN pets ON pets.id = consultas.pet_id
    JOIN veterinarios ON veterinarios.id = consultas.veterinario_id
    ORDER BY prontuarios.id DESC');
include __DIR__ . '/cabecalho.php';
?>
<section class="caixa">
    <h2>Registrar atendimento</h2>
    <p>O prontuário fica vinculado à consulta, ao pet e ao veterinário. Use dados clínicos fictícios.</p>
    <?php if ($erro != '') { ?>
    <p class="erro"><?php echo texto($erro); ?></p>
    <?php } ?>
    <form method="post">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        <label for="consulta_id">Consulta</label>
        <select name="consulta_id" id="consulta_id" required>
            <option value="">Selecione</option>
            <?php while ($consulta = $consultas->fetch()) { ?>
            <option value="<?php echo $consulta['id']; ?>"><?php echo texto($consulta['pet']); ?> · <?php echo texto($consulta['veterinario']); ?> · <?php echo texto($consulta['data_consulta']); ?> · <?php echo texto($consulta['status']); ?></option>
            <?php } ?>
        </select>
        <label for="diagnostico">Diagnóstico</label>
        <textarea name="diagnostico" id="diagnostico" rows="3" required>
        </textarea>
        <label for="medicamentos">Medicamentos prescritos</label>
        <textarea name="medicamentos" id="medicamentos" rows="3">
        </textarea>
        <label for="observacoes">Observações veterinárias</label>
        <textarea name="observacoes" id="observacoes" rows="3">
        </textarea>
        <button class="botao" type="submit">Guardar atendimento</button>
    </form>
</section>
<section class="caixa">
    <h2>Atendimentos registrados</h2>
    <?php while ($registro = $registros->fetch()) { ?>
    <article class="registro">
        <h3><?php echo texto($registro['pet']); ?> · <?php echo texto($registro['data_registro']); ?></h3>
        <p>
            <strong>Veterinário:</strong>
            <?php echo texto($registro['veterinario']); ?>
        </p>
        <p>
            <strong>Diagnóstico:</strong>
            <?php echo texto($registro['diagnostico']); ?>
        </p>
        <p>
            <strong>Medicamentos:</strong>
            <?php echo texto($registro['medicamentos']); ?>
        </p>
        <p>
            <strong>Observações:</strong>
            <?php echo texto($registro['observacoes']); ?>
        </p>
        <a href="pets.php?id=<?php echo $registro['pet_id']; ?>">Ver ficha do pet</a>
    </article>
    <?php } ?>
</section>
<?php include __DIR__ . '/rodape.php'; ?>

