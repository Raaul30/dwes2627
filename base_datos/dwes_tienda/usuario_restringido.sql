CREATE USER 'tienda_app'@'localhost' IDENTIFIED BY 'Cambia-Esta-Clave-2627';
GRANT SELECT, INSERT, UPDATE, DELETE ON dwes_tienda.* TO 'tienda_app'@'localhost';
FLUSH PRIVILEGES;

SELECT * FROM MYSQL.USER;
DROP USER tienda_app, dwes_tienda;