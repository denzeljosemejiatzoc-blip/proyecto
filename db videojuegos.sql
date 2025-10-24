create database videojuegos;
use videojuegos; 
 
 
 create table Registro(
 ID_Usuario int primary key auto_increment not null,
 Nombre varchar (1000) not null,
 Telefono int not null,
 Correo varchar (1000) not null,
 Clave varchar (1000) not null
 );
 

 
 create table Inventario(
 ID_Producto int primary key auto_increment null,
 Producto varchar (1000) not null,
 Precio int not null,
 Existencias int not null,
 Categoria varchar (1000) not null,
 Marca varchar (1000) not null
 );
 
 insert into Registro (Nombre, Telefono, Correo, Clave) values
('Carlos Martínez', 5551234, 'carlos@gmail.com', 'clave123'),
('Ana Gómez', 5555678, 'ana@gmail.com', 'password456'),
('Luis Ramírez', 5552345, 'luis@gmail.com', 'qwerty'),
('María López', 5558765, 'maria@gmail.com', 'maria2023'),
('Pedro Morales', 5553456, 'pedro@gmail.com', 'p4ssw0rd'),
('Lucía Hernández', 5559876, 'lucia@gmail.com', 'lucia321'),
('David Torres', 5554567, 'david@gmail.com', 'torres1'),
('Sofía Vega', 5556789, 'sofia@gmail.com', 'segura123'),
('Jorge Castillo', 5557890, 'jorge@gmail.com', 'jorgepass'),
('Daniela Cruz', 5558901, 'daniela@gmail.com', 'danielita');

insert into Inventario (Producto, Precio, Existencias, Categoria, Marca) values
('The Legend of Zelda: Breath of the Wild', 60, 15, 'Aventura', 'Nintendo'),
('God of War: Ragnarok', 70, 10, 'Acción', 'Sony'),
('FIFA 23', 50, 20, 'Deportes', 'Electronic Arts'),
('Forza Horizon 5', 65, 12, 'Carreras', 'Microsoft'),
('Final Fantasy XV', 55, 8, 'RPG', 'Square Enix'),
('Age of Empires IV', 40, 7, 'Estrategia', 'Microsoft'),
('The Sims 4', 30, 25, 'Simulación', 'Electronic Arts'),
('Tetris Effect', 20, 30, 'Puzzle', 'Enhance'),
('Resident Evil 4 Remake', 45, 5, 'Terror', 'Capcom'),
('Sonic Frontiers', 35, 18, 'Plataformas', 'SEGA');

select * from Registro