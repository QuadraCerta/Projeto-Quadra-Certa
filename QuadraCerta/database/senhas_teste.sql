-- ==========================================
-- Pedro - Parte 1: Senhas de teste
-- Os usuários do seed têm hash de exemplo e não conseguem logar.
-- Rode este arquivo DEPOIS do quadra_certa.sql para todos
-- ficarem com a senha 123456 (só para testes!).
-- ==========================================

USE quadra_certa;

UPDATE usuarios
SET senha_hash = '$2y$12$wSeiK3dHx.pgH/I9RUvf/.XZxDLJmC.D4KjKH.kXWzeaw2EUAK0vq'
WHERE id IN (1, 2, 3, 4);
