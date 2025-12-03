-- create_db.sql
CREATE DATABASE IF NOT EXISTS `25rp18260_shareride_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `25rp18439_shareride_db`;


CREATE TABLE IF NOT EXISTS `tbl_users` (
`user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
`user_firstname` VARCHAR(100) NOT NULL,
`user_lastname` VARCHAR(100) NOT NULL,
`user_gender` VARCHAR(20) NOT NULL,
`user_email` VARCHAR(255) NOT NULL UNIQUE,
`user_password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;