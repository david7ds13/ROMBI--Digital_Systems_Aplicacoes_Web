# ROMBI - Perfis Digitais

Website para criar perfis digitais de negócios e profissionais (menu, Wi-Fi, horário, avaliações Google, contactos), que abrem com um toque NFC ou com QR Code.

Projeto de Aplicações Web - Licenciatura em Informática de Gestão, ISCAC, 2026/2027.

## Aluno

- 2022120635 - David Santos Soares - TP2

## Tecnologias

- HTML5
- CSS3 (flexbox, mobile-first)
- JavaScript (DOM, eventos, filtros, validação, `localStorage`, `<dialog>`)
- PHP 8 (includes modulares, sessões, `password_hash`/`password_verify`, padrão PRG)
- SQLite + PDO (3 tabelas relacionais com chaves estrangeiras)

## Como correr localmente

O projeto usa PHP e SQLite, pelo que deve ser executado através do servidor embutido do PHP (ou XAMPP/Laragon):

1. Criar (ou repor) a base de dados inicial:
   ```bash
   php bd/criar-bd.php
   ```
2. Iniciar o servidor local na pasta do projeto:
   ```bash
   php -S localhost:8000
   ```
3. Abrir `http://localhost:8000` no browser.

### Contas de teste

- **Administrador:** `admin@rombi.pt` / palavra-passe: `rombi2026`
- **Dono (Café Mondego):** `ana@cafemondego.pt` / palavra-passe: `rombi2026`

## Páginas e estrutura

- `index.php` - página inicial
- `templates.php` - escolher um template com filtros e pesquisa (`js/templates.js`)
- `criar-perfil.php` - criar/editar perfil na BD com pré-visualização ao vivo (`js/criar-perfil.js`)
- `perfil.php` - perfil público dinâmico (`?codigo=...`) com contagem de acessos
- `painel.php` - painel do dono autenticado com métricas e blocos da BD
- `admin.php` - administração protegida: ver, editar, arquivar/reativar e apagar perfis
- `contactos.php` - perguntas frequentes e formulário validado (`js/contactos.js`)
- `entrar.php` / `sair.php` - autenticação com sessões
- `inc/` - cabeçalho, rodapé, sessão e proteção de rotas
- `bd/` - `esquema.sql`, `dados.sql`, `criar-bd.php`, `ligacao.php` e `rombi.sqlite`
- `mockups/` - esquemas em draw.io (`rombi-mockups.drawio`, `esquema-bd.drawio`, `esquema-bd.png`)

## Sites úteis

- ícones - [iconify](https://icon-sets.iconify.design/)
- avatares - [dicebear.com](https://www.dicebear.com/)

## Estado

- [x] Entrega 1 - descrição e mockups
- [x] Entrega 2 - estrutura e responsividade
- [x] Entrega 3 - interatividade e dados
- [ ] Entrega 4 - apresentação
