SET NAMES utf8mb4;
-- Внимание : скрипт пересоздаёт базу с нуля
DROP DATABASE IF EXISTS eshop;
CREATE DATABASE eshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eshop;

CREATE TABLE catalog (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(255) NOT NULL,
    author      VARCHAR(255) NOT NULL,
    price       INT UNSIGNED NOT NULL DEFAULT 0,
    pubyear     SMALLINT UNSIGNED NOT NULL,
    description TEXT,
    image       VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB;

CREATE TABLE orders (
    id       INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(50)  NOT NULL UNIQUE,
    customer VARCHAR(255) NOT NULL,
    email    VARCHAR(255) NOT NULL,
    phone    VARCHAR(50)  NOT NULL,
    address  VARCHAR(500) NOT NULL,
    created  INT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE ordered_items (
    id       INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(50)  NOT NULL,
    item_id  INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    INDEX (order_id)
) ENGINE=InnoDB;

CREATE TABLE admins (
    id       INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    login    VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email    VARCHAR(255) NOT NULL,
    created  INT UNSIGNED NOT NULL
) ENGINE=InnoDB;

DELIMITER //

CREATE PROCEDURE spAddItemToCatalog(
    IN p_title VARCHAR(255), IN p_author VARCHAR(255), IN p_price INT, IN p_pubyear INT,
    IN p_description TEXT, IN p_image VARCHAR(255))
BEGIN
    INSERT INTO catalog (title, author, price, pubyear, description, image)
    VALUES (p_title, p_author, p_price, p_pubyear, p_description, p_image);
END //

CREATE PROCEDURE spGetCatalog()
BEGIN
    SELECT id, title, author, price, pubyear, description, image FROM catalog ORDER BY id;
END //

CREATE PROCEDURE spGetItem(IN p_id INT)
BEGIN
    SELECT id, title, author, price, pubyear, description, image FROM catalog WHERE id = p_id;
END //

-- p_ids — строка вида '2,15,7'
CREATE PROCEDURE spGetItemsForBasket(IN p_ids VARCHAR(1000))
BEGIN
    SELECT id, title, author, price, pubyear, description, image
    FROM catalog
    WHERE FIND_IN_SET(id, p_ids);
END //

CREATE PROCEDURE spSaveOrder(
    IN p_order_id VARCHAR(50), IN p_customer VARCHAR(255), IN p_email VARCHAR(255),
    IN p_phone VARCHAR(50), IN p_address VARCHAR(500), IN p_created INT)
BEGIN
    INSERT INTO orders (order_id, customer, email, phone, address, created)
    VALUES (p_order_id, p_customer, p_email, p_phone, p_address, p_created);
END //

CREATE PROCEDURE spSaveOrderedItems(IN p_order_id VARCHAR(50), IN p_item_id INT, IN p_quantity INT)
BEGIN
    INSERT INTO ordered_items (order_id, item_id, quantity)
    VALUES (p_order_id, p_item_id, p_quantity);
END //

CREATE PROCEDURE spGetOrders()
BEGIN
    SELECT order_id AS id, customer, email, phone, address, created
    FROM orders
    ORDER BY created DESC;
END //

CREATE PROCEDURE spGetOrderedItems(IN p_order_id VARCHAR(50))
BEGIN
    SELECT c.id, c.title, c.author, c.pubyear, c.price, c.image, oi.quantity
    FROM ordered_items oi
    JOIN catalog c ON c.id = oi.item_id
    WHERE oi.order_id = p_order_id;
END //

CREATE PROCEDURE spSaveAdmin(IN p_login VARCHAR(50), IN p_password VARCHAR(255), IN p_email VARCHAR(255))
BEGIN
    INSERT INTO admins (login, password, email, created)
    VALUES (p_login, p_password, p_email, UNIX_TIMESTAMP());
END //

CREATE PROCEDURE spGetAdmin(IN p_login VARCHAR(50))
BEGIN
    SELECT id, login, password, email, created FROM admins WHERE login = p_login;
END //

DELIMITER ;

-- Стартовый ассортимент "Берлоги Выживальщика" (годы издания сверь со своими экземплярами)
CALL spAddItemToCatalog(
    'Мародёр', 'Беркем аль Атоми', 5000, 2008,
    'Действие разворачивается в близком будущем на территории России. В результате предательства руководства страны стратегически важные объекты переходят под контроль войск НАТО и частных военных компаний. Страна погружается в хаос: наступает коллапс инфраструктуры, голод, тьма и всеобщее одичание.\n\nГлавный герой, Ахмет (ранее - Ахметзянов), проходит сложный путь: от обычного человека до мародёра, хозяина укреплённого дома и, в конечном счёте, мстителя. Он вынужден постоянно бороться за выживание в мире, где ценятся самые примитивные ресурсы: вода, еда, патроны.',
    'Book_Maroder.png');

CALL spAddItemToCatalog(
    'Каратель', 'Беркем аль Атоми', 3000, 2009,
    'Действие разворачивается в альтернативном будущем на территории бывшей России. После глобальной катастрофы установился "Новый Порядок": государства РФ нет, слово "Россия запрещено законом, территория называется NCA (Северная Центральная Азия) - политкорректное название оккупированной зоны.\n\nВ некогда секретном оборонном городке хозяйничают американцы и их приспешники, стратегические атомные объекты взорваны, развалины заминированы, местных, чудом выживших жителей расстреливают сотрудники частных охранных фирм.',
    'Book_karatel.png');

CALL spAddItemToCatalog(
    'Еда и патроны. Ренегат (2 в 1)', 'Артём Мичурин', 4000, 2014,
    'Действие разворачивается спустя примерно 70 лет после глобальной ядерной войны (удар по России США нанесли 23 июня 2012 года). Города лежат в руинах, уцелевшие люди прячутся в поселениях-крепостях, а между тоталитарными городами-государствами идёт борьба за ресурсы.\n\nВ этом мире патроны стали главной валютой - ими расплачиваются за еду и другие жизненно важные вещи. Главный герой - Стас, вольный стрелок (наёмник). Его философия проста: выживать, добывая еду и патроны.',
    'Book_Eda_I_Patroni_And_Renegade.png');

CALL spAddItemToCatalog(
    'Крысиная башня', 'Павел Дартс', 8000, 2012,
    'Финансово-экономический коллапс потряс мир. Главный герой - подросток Сергей (прозвище Крыс). Вместе с отцом и матерью и дядей остаются в городской многоэтажке посреди гражданской войны. Семья превращает здание в укреплённую крепость ("Башню"), чтобы противостоять мародёрам и другим угрозам.\n\nВ центре сюжета - как из обычных людей, привыкших к благам цивилизации, они постепенно превращаются в опытных выживальщиков: ищут ресурсы, строят укрепления, налаживают быт обороняются и объединяются с другими, такими же выжившими.',
    'Book_Bashnya.png');

CALL spAddItemToCatalog(
    'Крысиные гонки', 'Павел Дартс', 5000, 2013,
    'Сильные мира сего не терпят, когда кто-то посягает на их власть и могущество. Они готовы на всё, лишь бы удержаться на Олимпе и не оказаться вычеркнутыми из списка земных богов. Книга продолжение Крысиной Башни, рассказывающая о новых героях, которые неизбежно пересекаются, с персонажами первой книги, а потом и вовсе, вместе попадают в западню.',
    'Book_Gonki.png');

-- Первый админ: логин admin, пароль password.
INSERT INTO admins (login, password, email, created)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@email.info', UNIX_TIMESTAMP());