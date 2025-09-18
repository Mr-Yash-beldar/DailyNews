-- Create database and table (adapt DB name if needed)
CREATE DATABASE IF NOT EXISTS daily_news_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE daily_news_db;

CREATE TABLE IF NOT EXISTS `daily_news` (
    `News_Id` INT AUTO_INCREMENT PRIMARY KEY,
    `News_Title` VARCHAR(255) NOT NULL,
    `News_Description` TEXT NOT NULL,
    `News_Banner_Image` VARCHAR(255) DEFAULT NULL,
    `Category` VARCHAR(100) NOT NULL,
    `News_Date` DATE NOT NULL,
    `Region` VARCHAR(100) DEFAULT NULL,
    `Status` ENUM('Active', 'Inactive') DEFAULT 'Active',
    `Language` VARCHAR(50) DEFAULT NULL,
    `City` VARCHAR(100) DEFAULT NULL,
    `Country` VARCHAR(100) DEFAULT NULL,
    `CreatedOn` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `CreatedBy` VARCHAR(100) DEFAULT 'admin',
    `UpdatedOn` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    `UpdatedBy` VARCHAR(100) DEFAULT NULL,
    `IsActive` TINYINT(1) DEFAULT 1
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;