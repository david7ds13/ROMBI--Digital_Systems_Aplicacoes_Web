INSERT INTO utilizadores (id, nome, email, palavra_passe, papel) VALUES
  (1, 'Admin ROMBI', 'admin@rombi.pt', '$2y$10$68Btqs4WYD.Z2ZIUDOw53Of2kRpohErGehRiDV01/3./rpmC0LfKm', 'admin'),
  (2, 'Ana Silva', 'ana@cafemondego.pt', '$2y$10$68Btqs4WYD.Z2ZIUDOw53Of2kRpohErGehRiDV01/3./rpmC0LfKm', 'dono'),
  (3, 'Pedro Lopes', 'pedro@clinicasorriso.pt', '$2y$10$68Btqs4WYD.Z2ZIUDOw53Of2kRpohErGehRiDV01/3./rpmC0LfKm', 'dono'),
  (4, 'Marta Reis', 'marta@aveirofit.pt', '$2y$10$68Btqs4WYD.Z2ZIUDOw53Of2kRpohErGehRiDV01/3./rpmC0LfKm', 'dono'),
  (5, 'João Costa', 'joao@costa.pt', '$2y$10$68Btqs4WYD.Z2ZIUDOw53Of2kRpohErGehRiDV01/3./rpmC0LfKm', 'dono');

INSERT INTO perfis (id, utilizador_id, codigo, nome, tipo, categoria, bio, telefone, email, morada, instagram, facebook, linkedin, google_url, tema, acessos, arquivado_em) VALUES
  (1, 2, 'cafe-mondego', 'Café Mondego', 'negocio', 'Café e Pastelaria, Coimbra', 'Café de especialidade e pastelaria feita todos os dias, ao pé do rio.', '912345678', 'ana@cafemondego.pt', 'Rua Ferreira Borges, Coimbra', 'https://www.instagram.com/', 'https://www.facebook.com/', '', 'https://www.google.com/maps', 'claro', 1248, NULL),
  (2, 3, 'clinica-sorriso', 'Clínica Sorriso', 'negocio', 'Medicina Dentária, Coimbra', 'Cuidamos do teu sorriso com equipa dedicada e marcação rápida.', '913456789', 'pedro@clinicasorriso.pt', 'Av. Sá da Bandeira, Coimbra', 'https://www.instagram.com/', 'https://www.facebook.com/', '', 'https://www.google.com/maps', 'claro', 876, NULL),
  (3, 4, 'aveiro-fit', 'Ginásio Aveiro Fit', 'negocio', 'Fitness e Bem-Estar, Aveiro', 'Treino funcional, aulas de grupo e acompanhamento personalizado.', '914567890', 'marta@aveirofit.pt', 'Av. Dr. Lourenço Peixinho, Aveiro', 'https://www.instagram.com/', 'https://www.facebook.com/', '', 'https://www.google.com/maps', 'escuro', 2015, NULL),
  (4, 5, 'joao-costa', 'João Costa', 'pessoal', 'Consultor Imobiliário', 'Acompanhamento transparente na compra e venda de imóveis na região centro.', '915678901', 'joao@costa.pt', 'Coimbra e Aveiro', 'https://www.instagram.com/', '', 'https://www.linkedin.com/', 'https://www.google.com/maps', 'claro', 134, '2026-11-10 14:30:00');

INSERT INTO blocos (perfil_id, tipo, titulo, conteudo, cliques, ativo) VALUES
  (1, 'google', 'Avaliar no Google', 'Gostou da visita? Deixe a sua avaliação de 5 estrelas.', 143, 1),
  (1, 'menu', 'Menu', 'Café expresso - 0,90 €|Galão - 1,50 €|Cappuccino - 2,20 €|Pastel de nata - 1,30 €|Croissant - 1,40 €|Pastel de Tentúgal - 2,10 €|Tosta mista - 3,20 €', 604, 1),
  (1, 'recomendacoes', 'Recomendamos', 'Pastel de Tentúgal - o mais pedido|Galão com torrada - ao pequeno-almoço|Bolo do dia - feito cá', 96, 1),
  (1, 'wifi', 'Wi-Fi grátis', 'CafeMondego_Clientes|bomcafe2026', 389, 1),
  (1, 'horario', 'Horário', 'Segunda a sexta|07:30 - 19:00;Sábado|08:30 - 13:00;Domingo|Fechado', 120, 1),
  (1, 'galeria', 'Galeria', 'Café de especialidade|Croissants frescos|Bolo do dia|Esplanada junto ao rio', 96, 1),
  (2, 'google', 'Avaliar no Google', 'A sua opinião ajuda outros pacientes a encontrar a clínica.', 190, 1),
  (2, 'horario', 'Horário', 'Segunda a sexta|09:00 - 19:30;Sábado|09:00 - 13:00;Domingo|Fechado', 310, 1),
  (2, 'wifi', 'Wi-Fi grátis', 'ClinicaSorriso_Visitas|sorriso2026', 142, 1),
  (3, 'google', 'Avaliar no Google', 'Partilhe a sua experiência de treino no Aveiro Fit.', 245, 1),
  (3, 'horario', 'Horário', 'Segunda a sexta|07:00 - 22:00;Sábado|09:00 - 18:00;Domingo|09:00 - 13:00', 512, 1),
  (3, 'wifi', 'Wi-Fi grátis', 'AveiroFit_Atletas|treino2026', 420, 1),
  (3, 'galeria', 'Galeria', 'Zona de musculação|Estúdio de aulas|Cardio|Balneários', 198, 1),
  (4, 'google', 'Avaliar no Google', 'Recomende o meu trabalho no Google.', 48, 1),
  (4, 'horario', 'Disponibilidade', 'Segunda a sábado|09:00 - 20:00;Domingo|Por marcação', 35, 1);
