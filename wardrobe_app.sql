-- PROJEKT BAZY DANYCH UBRANIA W SZAFIE
-- na razie tylko tabele ((model fizyczny))
DROP DATABASE IF EXISTS wardrobe_app;
CREATE DATABASE wardrobe_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wardrobe_app;


-- USERS
CREATE TABLE users (
  user_id        INT AUTO_INCREMENT PRIMARY KEY,
  email          VARCHAR(255) NOT NULL UNIQUE,
  password_hash  VARCHAR(255) NOT NULL,
  display_name   VARCHAR(80)  NOT NULL,
  role           ENUM('USER','ADMIN') NOT NULL DEFAULT 'USER'
) ENGINE=InnoDB;

-- CLOTHING_ITEMS 
CREATE TABLE clothing_items (
  item_id     INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  name        VARCHAR(120) NOT NULL,
  category    VARCHAR(80)  NOT NULL,
  color       VARCHAR(60)  NOT NULL,
  size        VARCHAR(30)  NOT NULL,
  photo_url   VARCHAR(400) NULL,
  `condition` VARCHAR(40)  NOT NULL,

  CONSTRAINT fk_clothing_items_user
    FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- OUTFITS 
CREATE TABLE outfits (
  outfit_id   INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  title       VARCHAR(120) NOT NULL,
  occasion    VARCHAR(80)  NOT NULL,
  season      VARCHAR(40)  NOT NULL,
  photo_url   VARCHAR(400) NULL,

  CONSTRAINT fk_outfits_user
    FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- TAGS
CREATE TABLE tags (
  tag_id    INT AUTO_INCREMENT PRIMARY KEY,
  tag_name  VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- WISHLIST_ITEMS
CREATE TABLE wishlist_items (
  wish_id       INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT NOT NULL,
  name          VARCHAR(120) NOT NULL,
  category      VARCHAR(80)  NOT NULL,
  target_color  VARCHAR(60)  NULL,
  budget_max    DECIMAL(10,2) NULL,
  priority      INT NOT NULL,
  status        VARCHAR(40) NOT NULL,

  CONSTRAINT fk_wishlist_items_user
    FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- STORES
CREATE TABLE stores (
  store_id  INT AUTO_INCREMENT PRIMARY KEY,
  name      VARCHAR(120) NOT NULL,
  type      VARCHAR(40)  NOT NULL,
  url       VARCHAR(400) NULL
) ENGINE=InnoDB;


-- RELACJE


-- COMPOSED_OF ((layer_order))
CREATE TABLE outfit_items (
  outfit_id    INT NOT NULL,
  item_id      INT NOT NULL,
  layer_order  INT NOT NULL,

  PRIMARY KEY (outfit_id, item_id),

  CONSTRAINT fk_outfit_items_outfit
    FOREIGN KEY (outfit_id) REFERENCES outfits(outfit_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

  CONSTRAINT fk_outfit_items_item
    FOREIGN KEY (item_id) REFERENCES clothing_items(item_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ITEM_TAGGED
CREATE TABLE item_tags (
  item_id  INT NOT NULL,
  tag_id   INT NOT NULL,

  PRIMARY KEY (item_id, tag_id),

  CONSTRAINT fk_item_tags_item
    FOREIGN KEY (item_id) REFERENCES clothing_items(item_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

  CONSTRAINT fk_item_tags_tag
    FOREIGN KEY (tag_id) REFERENCES tags(tag_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- OUTFIT_TAGGED 
CREATE TABLE outfit_tags (
  outfit_id  INT NOT NULL,
  tag_id     INT NOT NULL,

  PRIMARY KEY (outfit_id, tag_id),

  CONSTRAINT fk_outfit_tags_outfit
    FOREIGN KEY (outfit_id) REFERENCES outfits(outfit_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

  CONSTRAINT fk_outfit_tags_tag
    FOREIGN KEY (tag_id) REFERENCES tags(tag_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- AVAILABLE_AT 
CREATE TABLE wishlist_item_stores (
  wish_id   INT NOT NULL,
  store_id  INT NOT NULL,

  PRIMARY KEY (wish_id, store_id),

  CONSTRAINT fk_wishlist_item_stores_wish
    FOREIGN KEY (wish_id) REFERENCES wishlist_items(wish_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

  CONSTRAINT fk_wishlist_item_stores_store
    FOREIGN KEY (store_id) REFERENCES stores(store_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;







-- WSTEPNE PRZYKŁADOWE DANE W TABELACH (ale to pewnie jeszcze sobie pozmieniam koncowo)

-- USERS
INSERT INTO users (email, password_hash, display_name, role) VALUES
('natalia@example.com', 'hash1', 'Natalia', 'USER'),
('kasia@example.com', 'hash2', 'Kasia', 'USER'),
('admin@example.com', 'hash3', 'Admin', 'ADMIN'),
('ola@example.com', 'hash4', 'Ola', 'USER'),
('jan@example.com', 'hash5', 'Jan', 'USER');

-- CLOTHING_ITEMS
INSERT INTO clothing_items (user_id, name, category, color, size, photo_url, `condition`) VALUES
(1, 'Czarna koszulka', 'Góra', 'Czarny', 'M', NULL, 'Dobry'),
(1, 'Białe buty', 'Buty', 'Biały', '38', NULL, 'Dobry'),
(2, 'Czarna sukienka', 'Sukienka', 'Czarny', 'S', NULL, 'Nowa'),
(1, 'Szare spodnie', 'Dół', 'Szary', 'M', NULL, 'Dobry'),
(2, 'Biała koszula', 'Góra', 'Biały', 'M', NULL, 'Dobry');

-- OUTFITS
INSERT INTO outfits (user_id, title, occasion, season, photo_url) VALUES
(1, 'Styl codzienny', 'Codziennie', 'Wiosna', NULL),
(2, 'Spotkanie', 'Wyjście', 'Jesień', NULL),
(1, 'Na uczelnię', 'Uczelnia', 'Zima', NULL),
(1, 'Sportowo', 'Sport', 'Lato', NULL),
(2, 'Na co dzień', 'Codziennie', 'Wiosna', NULL);

-- TAGS
INSERT INTO tags (tag_name) VALUES
('Codzienne'),
('Wieczorowe'),
('Czarne'),
('Jasne'),
('Sportowe');

-- WISHLIST_ITEMS
INSERT INTO wishlist_items (user_id, name, category, target_color, budget_max, priority, status) VALUES
(1, 'Płaszcz wełniany czarny', 'Płaszcz', 'Czarny', 600.00, 1, 'Do kupienia'),
(2, 'Jeansy', 'Spodnie', 'Niebieski', 450.00, 2, 'Obserwowane'),
(1, 'Torebka', 'Dodatki', 'Czarny', 500.00, 3, 'Do kupienia'),
(2, 'Sweter', 'Góra', 'Beżowy', 250.00, 4, 'Do kupienia'),
(1, 'Sneakersy', 'Buty', 'Biały', 700.00, 2, 'Obserwowane');

-- STORES
INSERT INTO stores (name, type, url) VALUES
('Zara', 'Sieciówka', 'https://zara.com'),
('Vinted', 'Second-hand', 'https://vinted.pl'),
('H&M', 'Sieciówka', NULL),
('Allegro', 'Online', 'https://allegro.pl'),
('Reserved', 'Sieciówka', NULL);


-- RELACJE

-- OUTFIT_ITEMS (co wchodzi w cały outfit)
INSERT INTO outfit_items (outfit_id, item_id, layer_order) VALUES
(1, 1, 1),  -- Styl codzienny -> Czarna koszulka
(1, 2, 2),  -- Styl codzienny -> Białe buty
(2, 3, 1),  -- Spotkanie -> Czarna sukienka
(3, 4, 1),  -- "Na uczelnię" -> Szare spodnie
(4, 2, 1);  -- "Sportowo" -> Białe buty

-- ITEM_TAGS (tagi ubrań)
INSERT INTO item_tags (item_id, tag_id) VALUES
(1, 1),  -- Czarna koszulka -> Codzienne
(1, 3),  -- Czarna koszulka -> Czarne
(2, 1),  -- Białe buty -> Codzienne
(3, 2),  -- Czarna sukienka -> Wieczorowe
(3, 3);  -- Czarna sukienka -> Czarne

-- OUTFIT_TAGS (tagi outfitów)
INSERT INTO outfit_tags (outfit_id, tag_id) VALUES
(1, 1),  -- Styl codzienny -> Codzienne
(2, 2),  -- Spotkanie -> Wieczorowe
(3, 1),  -- Na uczelnię -> Codzienne
(4, 5),  -- Sportowo -> Sportowe
(5, 4);  -- Na co dzień -> Jasne

-- WISHLIST_ITEM_STORES (gdzie dostępne)
INSERT INTO wishlist_item_stores (wish_id, store_id) VALUES
(1, 1),  -- Płaszcz wełniany czarny -> Zara
(1, 2),  -- Płaszcz wełniany czarny -> Vinted
(2, 1),  -- Jeansy -> Zara
(3, 4),  -- Torebka -> Allegro
(5, 2);  -- Sneakersy -> Vinted
