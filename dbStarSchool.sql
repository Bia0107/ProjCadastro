create database dbStarSchool;
use dbStarSchool;

create table tbCadastroAluno(
IdAluno int primary key auto_increment,
NomeAluno varchar(50) not null,
Sexo char(1) not null,
EstadoCivil varchar(15) not null,
DataNasc date not null,
DataCad date not null
);