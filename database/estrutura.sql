CREATE TABLE IF NOT EXISTS usuarios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE COLLATE NOCASE,
    senha TEXT NOT NULL,
    tipo_perfil TEXT NOT NULL DEFAULT 'atendente',
    principal INTEGER NOT NULL DEFAULT 0 CHECK(principal IN (0, 1)),
    tutor_id INTEGER UNIQUE REFERENCES tutores(id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS tutores (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    cpf TEXT NOT NULL DEFAULT '',
    telefone TEXT NOT NULL,
    email TEXT NOT NULL,
    endereco TEXT NOT NULL DEFAULT '',
    data_cadastro TEXT NOT NULL DEFAULT (date('now', '-3 hours'))
);
CREATE TABLE IF NOT EXISTS pets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    especie TEXT NOT NULL,
    raca TEXT NOT NULL DEFAULT '',
    sexo TEXT NOT NULL DEFAULT '',
    nascimento TEXT NOT NULL DEFAULT '',
    peso REAL NOT NULL DEFAULT 0,
    cor TEXT NOT NULL DEFAULT '',
    observacoes TEXT NOT NULL DEFAULT '',
    foto TEXT NOT NULL DEFAULT '',
    tutor_id INTEGER NOT NULL REFERENCES tutores(id) ON DELETE RESTRICT
);
CREATE TABLE IF NOT EXISTS veterinarios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    crmv TEXT NOT NULL UNIQUE,
    especialidade TEXT NOT NULL DEFAULT '',
    telefone TEXT NOT NULL,
    email TEXT NOT NULL DEFAULT '',
    situacao TEXT NOT NULL DEFAULT 'Ativo' CHECK(situacao IN ('Ativo', 'Inativo'))
);
CREATE TABLE IF NOT EXISTS consultas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tutor_id INTEGER NOT NULL REFERENCES tutores(id) ON DELETE RESTRICT,
    pet_id INTEGER NOT NULL REFERENCES pets(id) ON DELETE RESTRICT,
    veterinario_id INTEGER NOT NULL REFERENCES veterinarios(id) ON DELETE RESTRICT,
    data_consulta TEXT NOT NULL,
    motivo TEXT NOT NULL,
    observacoes TEXT NOT NULL DEFAULT '',
    status TEXT NOT NULL DEFAULT 'Agendada' CHECK(status IN ('Agendada','Confirmada','Em atendimento','Concluída','Cancelada'))
);
CREATE TABLE IF NOT EXISTS mensagens (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    email TEXT NOT NULL,
    telefone TEXT NOT NULL DEFAULT '',
    servico TEXT NOT NULL,
    mensagem TEXT NOT NULL,
    criada_em TEXT NOT NULL DEFAULT (datetime('now', '-3 hours'))
);
CREATE TABLE IF NOT EXISTS prontuarios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    consulta_id INTEGER NOT NULL REFERENCES consultas(id) ON DELETE RESTRICT,
    diagnostico TEXT NOT NULL,
    medicamentos TEXT NOT NULL DEFAULT '',
    observacoes TEXT NOT NULL DEFAULT '',
    data_registro TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS financeiro (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tipo TEXT NOT NULL CHECK(tipo IN ('Receita','Despesa')),
    descricao TEXT NOT NULL,
    valor REAL NOT NULL CHECK(valor > 0),
    data_lancamento TEXT NOT NULL,
    situacao TEXT NOT NULL CHECK(situacao IN ('Pago','Pendente')),
    consulta_id INTEGER REFERENCES consultas(id) ON DELETE RESTRICT
);
CREATE TABLE IF NOT EXISTS medicamentos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    unidade TEXT NOT NULL,
    quantidade INTEGER NOT NULL DEFAULT 0 CHECK(quantidade >= 0),
    estoque_minimo INTEGER NOT NULL DEFAULT 5 CHECK(estoque_minimo >= 0)
);
CREATE TABLE IF NOT EXISTS movimentacoes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    medicamento_id INTEGER NOT NULL REFERENCES medicamentos(id) ON DELETE RESTRICT,
    tipo TEXT NOT NULL CHECK(tipo IN ('Entrada','Saída')),
    quantidade INTEGER NOT NULL CHECK(quantidade > 0),
    motivo TEXT NOT NULL,
    data_registro TEXT NOT NULL
);
