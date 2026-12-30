SET NAMES utf8mb4;
-- delete database we use IF EXISTS to check if this database already here or not , if not: dont give me error
DROP DATABASE IF EXISTS skillnest;
-- create database
CREATE DATABASE skillnest;
-- use database
USE skillnest;

-- create table inside database.
-- create table categories
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT NULL,
    created_at DATE DEFAULT(CURRENT_DATE)
);

-- create table courses
CREATE TABLE courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    title VARCHAR(50) NOT NULL,
    description TEXT NULL,
    trainer VARCHAR(50) NOT NULL,
    level ENUM('debutant' , 'intermediaire' , 'avance') NOT NULL,
    language ENUM('fr','en','ar') NOT NULL DEFAULT('fr'),
    duration_hours INT NOT NULL CHECK(duration_hours > 0),
    price DECIMAL(8,2) NOT NULL CHECK(price >= 0) DEFAULT(0),
    rating DECIMAL(2,1) NULL CHECK(rating <= 5 AND rating >= 0),
    enrollments INT NOT NULL CHECK(enrollments >= 0) DEFAULT(0),
    status ENUM('draft' , 'published') NOT NULL DEFAULT('draft'),
    published_at DATE NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) 
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

-- create table users

CREATE TABLE users(
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','apprenant') NOT NULL DEFAULT('apprenant'),
    created_at DATETIME DEFAULT(CURRENT_TIMESTAMP) NOT NULL
);

-- create table lessons
CREATE TABLE lessons(
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    position INT NOT NULL CHECK(position > 0),
    duration_minutes INT NOT NULL CHECK(duration_minutes > 0),
    UNIQUE (course_id, position),
    FOREIGN KEY(course_id) REFERENCES courses(id) 
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- create table enrollments
CREATE TABLE enrollments(
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL ,
    course_id INT NOT NULL ,
    enrolled_at DATE DEFAULT(CURRENT_DATE) NOT NULL,
    progress INT NOT NULL DEFAULT(0) CHECK(progress >= 0 AND progress <= 100),
    UNIQUE (user_id, course_id),
    FOREIGN KEY(user_id) REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    FOREIGN KEY(course_id) REFERENCES courses(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE 
);