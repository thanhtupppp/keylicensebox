-- LicenseBox 1.7.2 - Complete Database Schema
-- Standalone installation (no license server required)
-- DROP + CREATE ensures clean install even on retry

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Drop all tables first for clean re-install
DROP TABLE IF EXISTS `cron_mails`;
DROP TABLE IF EXISTS `update_downloads`;
DROP TABLE IF EXISTS `product_activations`;
DROP TABLE IF EXISTS `product_licenses`;
DROP TABLE IF EXISTS `product_versions`;
DROP TABLE IF EXISTS `product_details`;
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `api_logs`;
DROP TABLE IF EXISTS `api_keys`;
DROP TABLE IF EXISTS `app_settings`;
DROP TABLE IF EXISTS `auth_users`;

SET FOREIGN_KEY_CHECKS = 1;

-- auth_users (admin accounts)
CREATE TABLE `auth_users` (
  `au_uid`         int(11) NOT NULL AUTO_INCREMENT,
  `au_name`        varchar(100) DEFAULT NULL,
  `au_username`    varchar(100) NOT NULL,
  `au_email`       varchar(255) NOT NULL,
  `au_password`    varchar(255) NOT NULL,
  `au_2fa_secret`  varchar(255) DEFAULT NULL,
  `au_reset_key`   varchar(255) DEFAULT NULL,
  `au_reset_exp`   datetime DEFAULT NULL,
  PRIMARY KEY (`au_uid`),
  UNIQUE KEY `au_username` (`au_username`),
  UNIQUE KEY `au_email` (`au_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin: username=admin, password=admin1234
INSERT INTO `auth_users` (`au_uid`, `au_name`, `au_username`, `au_email`, `au_password`) VALUES
(1, 'Administrator', 'admin', 'admin@example.com', '$2y$10$8rpPGfFkzTVOsj9WWt08duAp/1iXPI6zu7iC82tc762KZ.f.qbzZS');

-- app_settings (key-value configuration store)
CREATE TABLE `app_settings` (
  `as_id`    int(11) NOT NULL AUTO_INCREMENT,
  `as_name`  varchar(100) NOT NULL,
  `as_value` text DEFAULT NULL,
  PRIMARY KEY (`as_id`),
  UNIQUE KEY `as_name` (`as_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('server_timezone', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('envato_use_limit', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('envato_parallel_use_limit', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('whitelist_ips', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('license_code_format', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('licensebox_theme', 'material');
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('envato_api_token', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('failed_activation_logs', '0');
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('failed_update_download_logs', '0');
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('auto_deactivate_activations', '0');
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('auto_add_licensed_domain', '0');
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('email_method', 'mail');
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('server_email', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('smtp_connection', 'tls');
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('smtp_host', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('smtp_port', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('smtp_requires_authentication', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('smtp_username', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('smtp_password', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('license_expiring', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('license_expiring_enable', '0');
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('support_expiring', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('support_expiring_enable', '0');
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('updates_expiring', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('updates_expiring_enable', '0');
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('new_update', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('new_update_enable', '0');
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('api_rate_limit', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('api_rate_limit_method', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('auto_domain_blacklist', '0');
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('auto_ip_blacklist', '0');
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('blacklisted_ips', NULL);
INSERT INTO `app_settings` (`as_name`, `as_value`) VALUES ('blacklisted_domains', NULL);

-- api_keys
CREATE TABLE `api_keys` (
  `id`             int(11) NOT NULL AUTO_INCREMENT,
  `key`            varchar(255) NOT NULL,
  `controller`     varchar(100) NOT NULL,
  `endpoints`      text DEFAULT NULL,
  `ignore_limits`  tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- api_logs (daily API call counts)
CREATE TABLE `api_logs` (
  `id`    int(11) NOT NULL AUTO_INCREMENT,
  `date`  date NOT NULL,
  `count` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- activity_logs
CREATE TABLE `activity_logs` (
  `al_id`   int(11) NOT NULL AUTO_INCREMENT,
  `al_log`  text NOT NULL,
  `al_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`al_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- product_details (products)
CREATE TABLE `product_details` (
  `pd_id`                int(11) NOT NULL AUTO_INCREMENT,
  `pd_pid`               varchar(100) NOT NULL,
  `pd_name`              varchar(255) DEFAULT NULL,
  `pd_details`           text DEFAULT NULL,
  `envato_id`            varchar(100) DEFAULT NULL,
  `license_update`       tinyint(1) NOT NULL DEFAULT 1,
  `serve_latest_updates` tinyint(1) NOT NULL DEFAULT 0,
  `pd_status`            tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`pd_id`),
  UNIQUE KEY `pd_pid` (`pd_pid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- product_versions (release files)
CREATE TABLE `product_versions` (
  `vid`          varchar(30) NOT NULL,
  `pid`          varchar(100) NOT NULL,
  `version`      varchar(50) DEFAULT NULL,
  `release_date` date DEFAULT NULL,
  `summary`      varchar(255) DEFAULT NULL,
  `changelog`    text DEFAULT NULL,
  `main_file`    varchar(255) DEFAULT NULL,
  `sql_file`     varchar(255) DEFAULT NULL,
  `status`       tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`vid`),
  KEY `pid` (`pid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- product_licenses
CREATE TABLE `product_licenses` (
  `id`                   int(11) NOT NULL AUTO_INCREMENT,
  `pid`                  varchar(100) DEFAULT NULL,
  `license_code`         varchar(255) NOT NULL,
  `license_type`         varchar(100) DEFAULT NULL,
  `invoice`              varchar(100) DEFAULT NULL,
  `client`               varchar(255) DEFAULT NULL,
  `email`                varchar(255) DEFAULT NULL,
  `comments`             text DEFAULT NULL,
  `ips`                  text DEFAULT NULL,
  `domains`              text DEFAULT NULL,
  `expiry`               datetime DEFAULT NULL,
  `expiry_days`          int(11) DEFAULT NULL,
  `supported_till`       datetime DEFAULT NULL,
  `updates_till`         datetime DEFAULT NULL,
  `uses`                 int(11) DEFAULT NULL,
  `uses_left`            int(11) DEFAULT NULL,
  `parallel_uses`        int(11) DEFAULT NULL,
  `parallel_uses_left`   int(11) DEFAULT NULL,
  `validity`             tinyint(1) NOT NULL DEFAULT 1,
  `is_envato`            tinyint(1) DEFAULT NULL,
  `added_on`             datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `license_code` (`license_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- product_activations (installations)
CREATE TABLE `product_activations` (
  `pi_id`           int(11) NOT NULL AUTO_INCREMENT,
  `pi_iid`          varchar(50) DEFAULT NULL,
  `pi_product`      varchar(100) DEFAULT NULL,
  `pi_license_code` varchar(255) DEFAULT NULL,
  `pi_client`       varchar(255) DEFAULT NULL,
  `pi_url`          varchar(255) DEFAULT NULL,
  `pi_ip`           varchar(100) DEFAULT NULL,
  `pi_isvalid`      tinyint(1) NOT NULL DEFAULT 1,
  `pi_isactive`     tinyint(1) NOT NULL DEFAULT 1,
  `pi_date`         datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `pi_extra`        text DEFAULT NULL,
  PRIMARY KEY (`pi_id`),
  KEY `pi_iid` (`pi_iid`),
  KEY `pi_license_code` (`pi_license_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- update_downloads
CREATE TABLE `update_downloads` (
  `did`           int(11) NOT NULL AUTO_INCREMENT,
  `vid`           varchar(30) DEFAULT NULL,
  `product`       varchar(100) DEFAULT NULL,
  `license_code`  varchar(255) DEFAULT NULL,
  `url`           varchar(255) DEFAULT NULL,
  `ip`            varchar(100) DEFAULT NULL,
  `isvalid`       tinyint(1) NOT NULL DEFAULT 1,
  `download_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`did`),
  KEY `vid` (`vid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- cron_mails (notification email log)
CREATE TABLE `cron_mails` (
  `id`           int(11) NOT NULL AUTO_INCREMENT,
  `license`      varchar(255) DEFAULT NULL,
  `client_email` varchar(255) DEFAULT NULL,
  `mail_type`    varchar(50) DEFAULT NULL,
  `version`      varchar(50) DEFAULT NULL,
  `date_sent`    datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
