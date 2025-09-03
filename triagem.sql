CREATE DATABASE triagem;
USE triagem;

CREATE TABLE paciente(
ID INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(150) NOT NULL,alergia
idade INT NOT NULL,
cpf VARCHAR(20) NOT NULL,
sexo VARCHAR(10),
data_nascimento DATE,
telefone VARCHAR(20),
endereco VARCHAR(200),
sintomas TEXT NOT NULL,
alergia VARCHAR(200),
inicio_sintomas DATE,
doenca_preexistente TEXT,
uso_medicamentos VARCHAR(200),
pressaopaciente varchar(20),
temperatura VARCHAR(10),
frequencia_cardiaca VARCHAR(10),
saturacao VARCHAR(10),
observacoes TEXT,
data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP);