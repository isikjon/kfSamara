-- PWA Analytics - Таблица для отслеживания установок
-- Выполнить этот SQL в базе данных

CREATE TABLE IF NOT EXISTS `pwa_installs` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `device_id` VARCHAR(64) NOT NULL COMMENT 'Уникальный ID устройства (fingerprint)',
    `ip_address` VARCHAR(45) NOT NULL COMMENT 'IP адрес (поддержка IPv6)',
    `user_agent` TEXT COMMENT 'User Agent браузера',
    `platform` VARCHAR(50) COMMENT 'Платформа (iOS, Android, Windows, etc)',
    `browser` VARCHAR(50) COMMENT 'Браузер',
    `browser_version` VARCHAR(20) COMMENT 'Версия браузера',
    `device_type` VARCHAR(20) COMMENT 'Тип устройства (mobile, tablet, desktop)',
    `device_model` VARCHAR(100) COMMENT 'Модель устройства',
    `os_name` VARCHAR(50) COMMENT 'Название ОС',
    `os_version` VARCHAR(20) COMMENT 'Версия ОС',
    `screen_width` INT(5) COMMENT 'Ширина экрана',
    `screen_height` INT(5) COMMENT 'Высота экрана',
    `language` VARCHAR(10) COMMENT 'Язык браузера',
    `timezone` VARCHAR(50) COMMENT 'Часовой пояс',
    `referrer` TEXT COMMENT 'Откуда пришёл пользователь',
    `page_url` TEXT COMMENT 'URL страницы установки',
    `install_source` VARCHAR(20) DEFAULT 'banner' COMMENT 'Источник установки (banner, browser, manual)',
    `status` TINYINT(1) DEFAULT 1 COMMENT '1=активен, 0=удалён',
    `last_active` TIMESTAMP NULL COMMENT 'Последняя активность',
    `visits_count` INT(11) DEFAULT 1 COMMENT 'Количество визитов после установки',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Дата установки',
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `device_id` (`device_id`),
    KEY `ip_address` (`ip_address`),
    KEY `platform` (`platform`),
    KEY `status` (`status`),
    KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='PWA установки';

-- Таблица для сессий админа
CREATE TABLE IF NOT EXISTS `pwa_admin_sessions` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `token` VARCHAR(64) NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL,
    `user_agent` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `expires_at` TIMESTAMP NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `token` (`token`),
    KEY `expires_at` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='PWA Admin сессии';

-- Таблица для активности (пинги)
CREATE TABLE IF NOT EXISTS `pwa_activity` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `device_id` VARCHAR(64) NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL,
    `page_url` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `device_id` (`device_id`),
    KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='PWA активность';

