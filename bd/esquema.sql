DROP TABLE IF EXISTS blocos;
DROP TABLE IF EXISTS perfis;
DROP TABLE IF EXISTS utilizadores;

CREATE TABLE utilizadores (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nome TEXT NOT NULL UNIQUE,
  email TEXT NOT NULL UNIQUE,
  palavra_passe TEXT NOT NULL,
  papel TEXT NOT NULL CHECK (papel IN ('dono', 'admin')),
  criado_em TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE perfis (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  utilizador_id INTEGER NOT NULL REFERENCES utilizadores(id),
  codigo TEXT NOT NULL UNIQUE,
  nome TEXT NOT NULL,
  tipo TEXT NOT NULL CHECK (tipo IN ('negocio', 'pessoal')),
  categoria TEXT NOT NULL,
  bio TEXT NOT NULL,
  telefone TEXT NOT NULL,
  email TEXT NOT NULL,
  morada TEXT,
  instagram TEXT,
  facebook TEXT,
  linkedin TEXT,
  google_url TEXT,
  tema TEXT NOT NULL DEFAULT 'claro' CHECK (tema IN ('claro', 'escuro')),
  acessos INTEGER NOT NULL DEFAULT 0,
  arquivado_em TEXT
);

CREATE TABLE blocos (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  perfil_id INTEGER NOT NULL REFERENCES perfis(id) ON DELETE CASCADE,
  tipo TEXT NOT NULL CHECK (tipo IN ('menu', 'wifi', 'horario', 'google', 'galeria', 'recomendacoes')),
  titulo TEXT NOT NULL,
  conteudo TEXT NOT NULL,
  cliques INTEGER NOT NULL DEFAULT 0,
  ativo INTEGER NOT NULL DEFAULT 1 CHECK (ativo IN (0, 1))
);
