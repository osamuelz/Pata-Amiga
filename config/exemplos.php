<?php
// Dados exclusivamente fictícios para a apresentação. Não alteram registros existentes.
// Para desativar a carga em uma instalação nova, configure PATA_EXEMPLOS=0.
if (getenv('PATA_EXEMPLOS') === '0') {
    return;
}
if (!$pdo->query('SELECT id FROM usuarios WHERE principal = 1')->fetchColumn()) {
    return; // Primeiro, o responsável cria seu administrador no login.
}
if ($pdo->query("SELECT valor FROM configuracoes WHERE chave = 'exemplos_v1'")->fetchColumn()) {
    return;
}

// A marca e os exemplos são gravados juntos, uma única vez neste banco.
$pdo->beginTransaction();
try {
    $marca = $pdo->prepare("INSERT OR IGNORE INTO configuracoes (chave, valor) VALUES ('exemplos_v1', '1')");
    $marca->execute();
    if ($marca->rowCount() == 0) {
        $pdo->rollBack();
        return;
    }
    $sql = $pdo->prepare("INSERT OR IGNORE INTO veterinarios (nome, crmv, especialidade, telefone, email, situacao) VALUES (?, ?, ?, ?, ?, 'Ativo')");
    $sql->execute(array('Dra. Clara Exemplo', 'DEMO-SP-001', 'Clínica geral', '(11) 0000-1001', 'clara.demo@example.com'));
    $sql->execute(array('Dr. Lucas Exemplo', 'DEMO-SP-002', 'Dermatologia', '(11) 0000-1002', 'lucas.demo@example.com'));
    $vet = $pdo->query("SELECT id FROM veterinarios WHERE crmv = 'DEMO-SP-001'")->fetchColumn();

    $exemplos = array(
        array('Ana Exemplo', 'ana.demo@example.com', '000.000.000-01', 'Rua Fictícia, 10 - Cajamar', 'Mel', 'Cachorro', 'Golden Retriever', 'Fêmea', 24, 'Dourado'),
        array('Bruno Exemplo', 'bruno.demo@example.com', '000.000.000-02', 'Rua Fictícia, 20 - Cajamar', 'Tom', 'Gato', 'SRD', 'Macho', 4.5, 'Cinza'),
        array('Carla Exemplo', 'carla.demo@example.com', '000.000.000-03', 'Rua Fictícia, 30 - Cajamar', 'Luna', 'Cachorro', 'SRD', 'Fêmea', 12, 'Caramelo')
    );
    foreach ($exemplos as $numero => $exemplo) {
        // Nunca associa uma conta existente a um tutor apenas por ter o mesmo e-mail.
        $sql = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
        $sql->execute(array($exemplo[1]));
        if ($sql->fetch()) {
            continue;
        }
        $sql = $pdo->prepare('INSERT INTO tutores (nome, email, cpf, telefone, endereco, data_cadastro) VALUES (?, ?, ?, ?, ?, ?)');
        $sql->execute(array($exemplo[0], $exemplo[1], $exemplo[2], '(11) 0000-0000', $exemplo[3], date('Y-m-d')));
        $tutor = $pdo->lastInsertId();
        $sql = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, tipo_perfil, tutor_id) VALUES (?, ?, ?, 'atendente', ?)");
        $sql->execute(array($exemplo[0], $exemplo[1], password_hash('Demo@1234', PASSWORD_DEFAULT), $tutor));
        $sql = $pdo->prepare('INSERT INTO pets (nome, especie, raca, sexo, peso, cor, nascimento, observacoes, tutor_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $sql->execute(array($exemplo[4], $exemplo[5], $exemplo[6], $exemplo[7], $exemplo[8], $exemplo[9], '2022-05-10', 'Animal fictício usado na apresentação acadêmica.', $tutor));
        $pet = $pdo->lastInsertId();
        $data = date('Y-m-d', strtotime('+' . ($numero + 1) . ' days')) . ' 14:00';
        $sql = $pdo->prepare('INSERT INTO consultas (tutor_id, pet_id, veterinario_id, data_consulta, motivo, observacoes, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $sql->execute(array($tutor, $pet, $vet, $data, 'Avaliação de rotina — demonstração', 'Dados fictícios para apresentar o agendamento.', $numero == 0 ? 'Confirmada' : 'Agendada'));
        // Um atendimento anterior concluído permite demonstrar o histórico.
        $sql->execute(array($tutor, $pet, $vet, date('Y-m-d', strtotime('-7 days')) . ' 10:00', 'Consulta anterior — demonstração', 'Atendimento fictício concluído.', 'Concluída'));
        $consulta = $pdo->lastInsertId();
        $sql = $pdo->prepare('INSERT INTO prontuarios (consulta_id, diagnostico, medicamentos, observacoes, data_registro) VALUES (?, ?, ?, ?, ?)');
        $sql->execute(array($consulta, 'Avaliação fictícia de rotina, sem alterações.', 'Sem prescrição. Exemplo acadêmico.', 'Registro criado apenas para demonstração.', date('Y-m-d', strtotime('-7 days'))));
        $sql = $pdo->prepare("INSERT INTO financeiro (tipo, descricao, valor, data_lancamento, situacao, consulta_id) VALUES ('Receita', ?, ?, ?, ?, ?)");
        $sql->execute(array('Consulta fictícia de ' . $exemplo[4], 120, date('Y-m-d'), $numero == 2 ? 'Pendente' : 'Pago', $consulta));
    }
    $sql = $pdo->prepare("INSERT INTO financeiro (tipo, descricao, valor, data_lancamento, situacao) VALUES ('Despesa', 'Material de demonstração', 80, ?, 'Pago')");
    $sql->execute(array(date('Y-m-d')));
    foreach (array(array('Produto fictício A', 'Frasco', 12, 5), array('Produto fictício B', 'Caixa', 2, 5)) as $medicamento) {
        $sql = $pdo->prepare('INSERT INTO medicamentos (nome, unidade, quantidade, estoque_minimo) VALUES (?, ?, ?, ?)');
        $sql->execute($medicamento);
        $idMedicamento = $pdo->lastInsertId();
        $sql = $pdo->prepare("INSERT INTO movimentacoes (medicamento_id, tipo, quantidade, motivo, data_registro) VALUES (?, 'Entrada', ?, 'Saldo inicial fictício para apresentação', ?)");
        $sql->execute(array($idMedicamento, $medicamento[2], date('Y-m-d H:i')));
    }
    $sql = $pdo->prepare('INSERT INTO mensagens (nome, email, telefone, servico, mensagem) VALUES (?, ?, ?, ?, ?)');
    $sql->execute(array('Visitante Exemplo', 'visitante.demo@example.com', '(11) 0000-0000', 'Consulta', 'Olá! Gostaria de informações sobre o atendimento. Mensagem fictícia.'));
    $pdo->commit();
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $e;
}
