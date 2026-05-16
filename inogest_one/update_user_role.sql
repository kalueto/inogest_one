-- Atualizar o primeiro utilizador para admin
UPDATE users SET role = 'admin' WHERE id = 1;

-- Verificar a atualização
SELECT id, name, email, role FROM users;
