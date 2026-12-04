
/* TABELA autores */
CREATE TABLE autores ( 
  id int AUTO_INCREMENT NOT NULL, 
  nome varchar(70) NOT NULL,
  CONSTRAINT pk_autores PRIMARY KEY (id) 
);

/* INSERTs autores */
INSERT INTO autores (nome) VALUES ('Machado de Assis');
INSERT INTO autores (nome) VALUES ('Clarice Lispector');
INSERT INTO autores (nome) VALUES ('George Orwell');
INSERT INTO autores (nome) VALUES ('J. R. R. Tolkien');
INSERT INTO autores (nome) VALUES ('Agatha Christie');
INSERT INTO autores (nome) VALUES ('Stephen King');


/* TABELA generos */
CREATE TABLE generos ( 
  id int AUTO_INCREMENT NOT NULL, 
  nome varchar(50) NOT NULL,
  CONSTRAINT pk_generos PRIMARY KEY (id) 
);

/* INSERTs generos */
INSERT INTO generos (nome) VALUES ('Romance');
INSERT INTO generos (nome) VALUES ('Ficção Científica');
INSERT INTO generos (nome) VALUES ('Fantasia');
INSERT INTO generos (nome) VALUES ('Mistério');
INSERT INTO generos (nome) VALUES ('Terror');


/* TABELA livros */
CREATE TABLE livros (
  id int AUTO_INCREMENT NOT NULL, 
  titulo varchar(100) NOT NULL, 
  ano_lancamento int NOT NULL,
  preco decimal(10,2) NOT NULL,
  disponivel varchar(1) NOT NULL, /* S=Sim, N=Não */
  id_autor int NOT NULL, 
  id_genero int NOT NULL, 
  CONSTRAINT pk_livros PRIMARY KEY (id)
);
ALTER TABLE livros ADD CONSTRAINT fk_autor FOREIGN KEY (id_autor) REFERENCES autores (id);
ALTER TABLE livros ADD CONSTRAINT fk_genero FOREIGN KEY (id_genero) REFERENCES generos (id);


ALTER TABLE livros ADD COLUMN editora VARCHAR(50) NOT NULL DEFAULT "Atlas";