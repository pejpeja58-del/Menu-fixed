SET NAMES utf8mb4;

CREATE TABLE categories (
    id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_name (name),
    CONSTRAINT chk_categories_name CHECK (TRIM(name) <> '')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE menu_items (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    category_id INT UNSIGNED NOT NULL,
    name        VARCHAR(100) NOT NULL,
    description VARCHAR(255) NOT NULL,
    price       DECIMAL(8,2) NOT NULL,
    PRIMARY KEY (id),
    KEY idx_menu_items_category (category_id),
    CONSTRAINT fk_menu_items_category
        FOREIGN KEY (category_id) REFERENCES categories (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT chk_menu_items_name CHECK (TRIM(name) <> ''),
    CONSTRAINT chk_menu_items_price CHECK (price >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE admins (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username      VARCHAR(50)  NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_admins_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (id, name) VALUES
    (1, 'Paragjella'),
    (2, 'Pjata kryesore'),
    (3, 'Ëmbëlsira'),
    (4, 'Pije');

INSERT INTO menu_items (category_id, name, description, price) VALUES
    (1, 'Sallatë shope', 'Domate, kastravec, spec, qepë dhe djathë i bardhë i grirë.', 3.00),
    (1, 'Byrek me djathë', 'Petë të holla të pjekura në furrë me djathë të freskët.', 2.50),
    (1, 'Supë pule', 'Supë shtëpie me mish pule, perime dhe fide.', 2.20),
    (2, 'Tavë kosi', 'Mish qengji i pjekur në furrë me oriz dhe salcë kosi.', 8.50),
    (2, 'Qofte të shtëpisë', 'Qofte skare me patate të skuqura dhe ajvar.', 6.00),
    (2, 'Rizoto me kërpudha', 'Oriz kremoz me kërpudha stine dhe djathë parmixhan.', 7.00),
    (3, 'Trileçe', 'Pandispanjë e njomur me tri lloje qumështi dhe karamel.', 2.50),
    (3, 'Bakllava', 'Petë me arra dhe sherbet, dy copë për porcion.', 2.80),
    (3, 'Sheqerpare', 'Ëmbëlsirë tradicionale me sherbet limoni, tri copë.', 2.00),
    (4, 'Ujë mineral', 'Shishe 0,5 l, me ose pa gaz.', 1.00),
    (4, 'Lëng portokalli', 'I shtrydhur në moment, gotë 0,3 l.', 2.50),
    (4, 'Kafe espresso', 'Kafe e shkurtë me aromë të fortë.', 1.00);
