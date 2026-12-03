<?php
// Acrescenta os campos aos bancos antigos, preservando cadastros e senhas.
$colunasUsuarios = $pdo->query('PRAGMA table_info(usuarios)')->fetchAll(PDO::FETCH_COLUMN, 1);
if (!in_array('principal', $colunasUsuarios)) {
    $pdo->exec('ALTER TABLE usuarios ADD COLUMN principal INTEGER NOT NULL DEFAULT 0 CHECK(principal IN (0, 1))');
}
if (!in_array('tutor_id', $colunasUsuarios)) {
    $pdo->exec('ALTER TABLE usuarios ADD COLUMN tutor_id INTEGER REFERENCES tutores(id) ON DELETE CASCADE');
}
$pdo->exec('CREATE UNIQUE INDEX IF NOT EXISTS usuario_por_tutor ON usuarios(tutor_id) WHERE tutor_id IS NOT NULL');
$pdo->exec('CREATE UNIQUE INDEX IF NOT EXISTS administrador_principal ON usuarios(principal) WHERE principal = 1');
// O primeiro administrador existente passa a ser o principal.
// Este campo nunca é recebido de formulários.
$pdo->exec("UPDATE usuarios SET principal = 1 WHERE id = (
    SELECT id FROM usuarios WHERE tipo_perfil = 'admin' AND tutor_id IS NULL ORDER BY id LIMIT 1
) AND NOT EXISTS (SELECT 1 FROM usuarios WHERE principal = 1)");
$pdo->exec('CREATE TABLE IF NOT EXISTS configuracoes (chave TEXT PRIMARY KEY, valor TEXT NOT NULL)');
