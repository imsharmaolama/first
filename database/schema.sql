-- =====================================================================
--  Xclusive Couture - Database Schema + Seed Data
--  Import this in Hostinger -> hPanel -> phpMyAdmin -> Import
--  Engine: MySQL / MariaDB (utf8mb4)
-- =====================================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;

-- ---------------------------------------------------------------------
--  CATEGORIES (collections)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(120) NOT NULL,
  `slug`        VARCHAR(140) NOT NULL,
  `description` TEXT NULL,
  `image`       VARCHAR(255) NULL,
  `icon`        VARCHAR(80)  NULL,
  `position`    INT NOT NULL DEFAULT 0,
  `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_cat_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  PRODUCTS
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id`  INT UNSIGNED NULL,
  `name`         VARCHAR(200) NOT NULL,
  `slug`         VARCHAR(220) NOT NULL,
  `sku`          VARCHAR(60)  NULL,
  `short_desc`   VARCHAR(300) NULL,
  `description`  TEXT NULL,
  `price`        DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `compare_price`DECIMAL(10,2) NULL,
  `stock`        INT NOT NULL DEFAULT 0,
  `image`        VARCHAR(255) NULL,
  `gallery`      TEXT NULL,                 -- comma separated image urls
  `sizes`        VARCHAR(255) NULL,         -- comma separated, e.g. XS,S,M,L
  `colors`       VARCHAR(255) NULL,         -- comma separated
  `is_featured`  TINYINT(1) NOT NULL DEFAULT 0,
  `is_new`       TINYINT(1) NOT NULL DEFAULT 0,
  `is_active`    TINYINT(1) NOT NULL DEFAULT 1,
  `rating`       DECIMAL(2,1) NOT NULL DEFAULT 5.0,
  `created_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_prod_slug` (`slug`),
  KEY `idx_prod_cat` (`category_id`),
  CONSTRAINT `fk_prod_cat` FOREIGN KEY (`category_id`)
      REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  CUSTOMERS (users)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(140) NOT NULL,
  `email`      VARCHAR(190) NOT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `phone`      VARCHAR(40)  NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  ADMINS
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(140) NOT NULL,
  `email`      VARCHAR(190) NOT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  ORDERS
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reference`      VARCHAR(40) NOT NULL,
  `user_id`        INT UNSIGNED NULL,
  `customer_name`  VARCHAR(140) NOT NULL,
  `email`          VARCHAR(190) NOT NULL,
  `phone`          VARCHAR(40)  NULL,
  `address`        VARCHAR(255) NOT NULL,
  `city`           VARCHAR(120) NOT NULL,
  `postal_code`    VARCHAR(30)  NULL,
  `country`        VARCHAR(120) NOT NULL,
  `notes`          TEXT NULL,
  `subtotal`       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `shipping`       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `tax`            DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `total`          DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` VARCHAR(60) NOT NULL DEFAULT 'cod',
  `status`         ENUM('pending','processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_order_ref` (`reference`),
  KEY `idx_order_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  ORDER ITEMS
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id`     INT UNSIGNED NOT NULL,
  `product_id`   INT UNSIGNED NULL,
  `product_name` VARCHAR(200) NOT NULL,
  `image`        VARCHAR(255) NULL,
  `size`         VARCHAR(40)  NULL,
  `color`        VARCHAR(40)  NULL,
  `price`        DECIMAL(10,2) NOT NULL,
  `qty`          INT NOT NULL DEFAULT 1,
  `line_total`   DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_item_order` (`order_id`),
  CONSTRAINT `fk_item_order` FOREIGN KEY (`order_id`)
      REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  NEWSLETTER SUBSCRIBERS
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `subscribers`;
CREATE TABLE `subscribers` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email`      VARCHAR(190) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_sub_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  CONTACT MESSAGES
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(140) NOT NULL,
  `email`      VARCHAR(190) NOT NULL,
  `subject`    VARCHAR(200) NULL,
  `body`       TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  SETTINGS (key/value store for the storefront)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `key`   VARCHAR(80) NOT NULL,
  `value` TEXT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
--  SEED DATA
-- =====================================================================

INSERT INTO `categories` (`id`,`name`,`slug`,`description`,`image`,`icon`,`position`) VALUES
(1,'Dresses','dresses','Couture gowns and statement dresses crafted for unforgettable moments.','https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=900&q=80','dress',1),
(2,'Outerwear','outerwear','Tailored coats and jackets that define the silhouette.','https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=900&q=80','coat',2),
(3,'Tops','tops','Refined blouses and tops for the modern wardrobe.','https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=900&q=80','shirt',3),
(4,'Bottoms','bottoms','Sculpted trousers and skirts with impeccable drape.','https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=900&q=80','trousers',4),
(5,'Accessories','accessories','Finishing touches - bags, belts and jewellery.','https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=900&q=80','bag',5),
(6,'Footwear','footwear','Heels and flats engineered for comfort and elegance.','https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=900&q=80','shoe',6);

INSERT INTO `products`
(`category_id`,`name`,`slug`,`sku`,`short_desc`,`description`,`price`,`compare_price`,`stock`,`image`,`gallery`,`sizes`,`colors`,`is_featured`,`is_new`,`rating`) VALUES
(1,'Aurora Silk Evening Gown','aurora-silk-evening-gown','XC-DR-001','Floor-length silk gown with a draped neckline.','Hand-finished in pure mulberry silk, the Aurora gown features a bias-cut skirt that moves like liquid and a softly draped cowl neckline. A timeless red-carpet piece.',389.00,489.00,18,'https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=900&q=80','https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=900&q=80,https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=900&q=80','XS,S,M,L,XL','Champagne,Black,Emerald',1,1,5.0),
(1,'Noir Velvet Midi Dress','noir-velvet-midi-dress','XC-DR-002','Structured velvet midi with sculpted shoulders.','A sculptural velvet midi dress with architectural shoulders and a cinched waist. Fully lined for a flawless drape.',259.00,NULL,24,'https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=900&q=80','https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=900&q=80','XS,S,M,L','Black,Wine',1,0,4.8),
(1,'Celeste Satin Slip Dress','celeste-satin-slip-dress','XC-DR-003','Minimalist satin slip with adjustable straps.','Effortless satin slip dress cut on the bias with delicate adjustable straps. A modern essential.',179.00,219.00,30,'https://images.unsplash.com/photo-1502716119720-b23a93e5fe1b?w=900&q=80','https://images.unsplash.com/photo-1502716119720-b23a93e5fe1b?w=900&q=80','XS,S,M,L','Ivory,Blush,Slate',0,1,4.7),
(2,'Tailored Wool Overcoat','tailored-wool-overcoat','XC-OW-001','Double-breasted wool coat with peak lapels.','A meticulously tailored double-breasted overcoat in Italian wool. Peak lapels and a longline cut for refined warmth.',429.00,NULL,12,'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=900&q=80','https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=900&q=80','S,M,L,XL','Camel,Charcoal',1,0,4.9),
(2,'Cropped Leather Jacket','cropped-leather-jacket','XC-OW-002','Buttery lambskin moto jacket.','Crafted from supple lambskin, this cropped moto jacket adds instant edge with asymmetric zips and quilted shoulders.',349.00,399.00,16,'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=900&q=80','https://images.unsplash.com/photo-1551028719-00167b16eac5?w=900&q=80','XS,S,M,L','Black,Cognac',0,1,4.6),
(3,'Silk Charmeuse Blouse','silk-charmeuse-blouse','XC-TP-001','Fluid silk blouse with covered buttons.','A luminous silk charmeuse blouse with a relaxed fit and self-covered buttons. Tucks in or flows free.',149.00,NULL,40,'https://images.unsplash.com/photo-1604644401890-0bd678c83788?w=900&q=80','https://images.unsplash.com/photo-1604644401890-0bd678c83788?w=900&q=80','XS,S,M,L,XL','Ivory,Powder Blue,Black',1,0,4.7),
(3,'Sculpted Knit Top','sculpted-knit-top','XC-TP-002','Ribbed knit with a portrait neckline.','A second-skin ribbed knit with a flattering portrait neckline, finished with fine merino yarn.',98.00,NULL,52,'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=900&q=80','https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=900&q=80','XS,S,M,L','Cream,Sage,Black',0,1,4.5),
(4,'High-Waist Tailored Trousers','high-waist-tailored-trousers','XC-BT-001','Pleated wide-leg trousers with sharp crease.','Elevated wide-leg trousers with a high waist, front pleats and a pressed crease for a sculpted line.',169.00,199.00,28,'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=900&q=80','https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=900&q=80','XS,S,M,L,XL','Black,Stone,Navy',1,0,4.8),
(4,'Bias-Cut Satin Skirt','bias-cut-satin-skirt','XC-BT-002','Floor-skimming satin skirt.','A floor-skimming bias-cut satin skirt that catches the light with every step. Hidden side zip.',139.00,NULL,34,'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?w=900&q=80','https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?w=900&q=80','XS,S,M,L','Champagne,Black',0,1,4.6),
(5,'Structured Leather Tote','structured-leather-tote','XC-AC-001','Full-grain leather tote with suede lining.','A structured full-grain leather tote with a suede-lined interior and gold hardware. Fits everyday essentials in style.',229.00,279.00,22,'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=900&q=80','https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=900&q=80','One Size','Tan,Black,Bordeaux',1,1,4.9),
(5,'Gold Vermeil Hoop Earrings','gold-vermeil-hoop-earrings','XC-AC-002','Hand-finished 18k gold vermeil hoops.','Lightweight 18k gold vermeil hoops, hand-finished and hypoallergenic. An everyday statement.',79.00,NULL,60,'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=900&q=80','https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=900&q=80','One Size','Gold',0,0,4.8),
(6,'Sculpted Stiletto Heels','sculpted-stiletto-heels','XC-FW-001','90mm leather stilettos with cushioned sole.','Italian leather stilettos with a sculpted 90mm heel and a cushioned footbed for all-night comfort.',199.00,249.00,20,'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=900&q=80','https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=900&q=80','36,37,38,39,40,41','Black,Nude,Red',1,0,4.7),
(6,'Minimalist Leather Flats','minimalist-leather-flats','XC-FW-002','Soft leather ballet flats.','Supple leather ballet flats with a memory-foam insole and an elegant pointed toe.',129.00,NULL,38,'https://images.unsplash.com/photo-1518049362265-d5b2a6467637?w=900&q=80','https://images.unsplash.com/photo-1518049362265-d5b2a6467637?w=900&q=80','36,37,38,39,40','Black,Beige',0,1,4.6);

-- Default admin login -> email: admin@xclusive.test  password: admin123
INSERT INTO `admins` (`name`,`email`,`password`) VALUES
('Store Admin','admin@xclusive.test','$2y$12$pZtatgHxoHWMKR.YxDjVYeWApnfUfeBXQfETw.N9bHwGFzwmPcrjy');

-- Demo customer -> email: jane@example.com  password: password
INSERT INTO `users` (`name`,`email`,`password`,`phone`) VALUES
('Jane Doe','jane@example.com','$2y$12$jXNnKY8Waao31euoSfA4Ju7TTNjh49zX9NIXRIukiGG.aejCiVMJC','+1 555 0100');

INSERT INTO `settings` (`key`,`value`) VALUES
('store_email','hello@xclusivecouture.com'),
('store_phone','+1 (555) 200-1900'),
('store_address','24 Atelier Lane, New York, NY 10001'),
('hero_title','Timeless Couture, Redefined'),
('hero_subtitle','Discover hand-crafted pieces designed to move with you.'),
('instagram','https://instagram.com'),
('announcement','Complimentary express shipping on orders over $150');

SET foreign_key_checks = 1;
