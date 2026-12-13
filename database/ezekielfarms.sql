/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted section: Reviewing relational table design, primary/foreign-key relationships, constraints, and starter data consistency.
 */

SET FOREIGN_KEY_CHECKS = 0;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE ez_brands (
    brand_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    brand_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE ez_categories (
    cat_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cat_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE ez_customer (
    customer_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL UNIQUE,
    customer_pass VARCHAR(255) NOT NULL,
    customer_country VARCHAR(50) NOT NULL,
    customer_city VARCHAR(50) NOT NULL,
    customer_contact VARCHAR(20) NOT NULL,
    customer_address VARCHAR(255) NOT NULL,
    customer_image VARCHAR(255) DEFAULT NULL,
    user_role TINYINT UNSIGNED NOT NULL DEFAULT 2,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE ez_products (
    product_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_cat INT UNSIGNED NOT NULL,
    product_brand INT UNSIGNED NOT NULL,
    product_title VARCHAR(200) NOT NULL,
    product_price DECIMAL(10,2) NOT NULL,
    product_desc TEXT,
    product_image VARCHAR(255) DEFAULT NULL,
    product_keywords VARCHAR(255) DEFAULT NULL,
    product_stock INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_cat) REFERENCES ez_categories(cat_id),
    FOREIGN KEY (product_brand) REFERENCES ez_brands(brand_id)
) ENGINE=InnoDB;

CREATE TABLE ez_cart (
    c_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    p_id INT UNSIGNED NOT NULL,
    ip_add VARCHAR(45) NOT NULL,
    customer_id INT UNSIGNED DEFAULT NULL,
    qty INT UNSIGNED NOT NULL DEFAULT 1,
    UNIQUE KEY cart_item (p_id, ip_add),
    FOREIGN KEY (p_id) REFERENCES ez_products(product_id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES ez_customer(customer_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE ez_orders (
    order_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED DEFAULT NULL,
    invoice_no INT UNSIGNED NOT NULL UNIQUE,
    order_date DATE NOT NULL,
    order_status ENUM('pending','paid','delivered','cancelled') NOT NULL DEFAULT 'pending',
    payment_method ENUM('paystack','cash_on_delivery') NOT NULL,
    payment_reference VARCHAR(100) DEFAULT NULL UNIQUE,
    total_amount DECIMAL(10,2) NOT NULL,
    delivery_address VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES ez_customer(customer_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE ez_orderdetails (
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    qty INT UNSIGNED NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (order_id, product_id),
    FOREIGN KEY (order_id) REFERENCES ez_orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES ez_products(product_id)
) ENGINE=InnoDB;

CREATE TABLE ez_login_attempts (
    attempt_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    attempted_at DATETIME NOT NULL,
    KEY idx_login_email (email, attempted_at),
    KEY idx_login_ip (ip_address, attempted_at)
) ENGINE=InnoDB;

CREATE TABLE ez_animals (
    animal_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tag_code VARCHAR(30) NOT NULL UNIQUE,
    animal_cat INT UNSIGNED NOT NULL,
    breed VARCHAR(80) DEFAULT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 0,
    housing VARCHAR(80) DEFAULT NULL,
    acquired_date DATE NOT NULL,
    status ENUM('active','closed') NOT NULL DEFAULT 'active',
    notes TEXT,
    FOREIGN KEY (animal_cat) REFERENCES ez_categories(cat_id)
) ENGINE=InnoDB;

CREATE TABLE ez_animal_movements (
    movement_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    animal_id INT UNSIGNED NOT NULL,
    movement_type ENUM('birth','purchase','sale','death','adjustment_in','adjustment_out') NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    movement_date DATE NOT NULL,
    note VARCHAR(255) DEFAULT NULL,
    recorded_by INT UNSIGNED DEFAULT NULL,
    FOREIGN KEY (animal_id) REFERENCES ez_animals(animal_id),
    FOREIGN KEY (recorded_by) REFERENCES ez_customer(customer_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE ez_health_records (
    health_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    animal_id INT UNSIGNED NOT NULL,
    record_date DATE NOT NULL,
    avg_weight_kg DECIMAL(6,2) DEFAULT NULL,
    health_condition ENUM('healthy','fair','poor') NOT NULL,
    observations TEXT,
    FOREIGN KEY (animal_id) REFERENCES ez_animals(animal_id)
) ENGINE=InnoDB;

CREATE TABLE ez_sick_cases (
    sick_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    animal_id INT UNSIGNED NOT NULL,
    affected_count INT UNSIGNED NOT NULL,
    reported_date DATE NOT NULL,
    symptoms TEXT NOT NULL,
    diagnosis VARCHAR(255) DEFAULT NULL,
    status ENUM('under_treatment','isolated','recovered','deceased') NOT NULL DEFAULT 'under_treatment',
    FOREIGN KEY (animal_id) REFERENCES ez_animals(animal_id)
) ENGINE=InnoDB;

CREATE TABLE ez_treatments (
    treatment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sick_id INT UNSIGNED NOT NULL,
    treatment_date DATE NOT NULL,
    medication VARCHAR(150) NOT NULL,
    dosage VARCHAR(100) NOT NULL,
    administered_by VARCHAR(100) NOT NULL,
    notes TEXT,
    FOREIGN KEY (sick_id) REFERENCES ez_sick_cases(sick_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE ez_vaccinations (
    vaccination_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    animal_id INT UNSIGNED NOT NULL,
    vaccine_name VARCHAR(120) NOT NULL,
    scheduled_date DATE NOT NULL,
    administered_date DATE DEFAULT NULL,
    status ENUM('scheduled','completed','missed') NOT NULL DEFAULT 'scheduled',
    notes TEXT,
    FOREIGN KEY (animal_id) REFERENCES ez_animals(animal_id)
) ENGINE=InnoDB;

CREATE TABLE ez_farm_tasks (
    task_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    details TEXT,
    assigned_to VARCHAR(100) DEFAULT NULL,
    due_date DATE NOT NULL,
    status ENUM('pending','in_progress','done') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB;

INSERT INTO ez_categories (cat_name) VALUES ('Chickens'), ('Guinea Fowls'), ('Rabbits'), ('Eggs');

INSERT INTO ez_brands (brand_name) VALUES ('Broiler'), ('Layer'), ('Local Breed'), ('Guinea Fowl'), ('New Zealand White');

INSERT INTO ez_customer (customer_name, customer_email, customer_pass, customer_country, customer_city, customer_contact, customer_address, user_role)
VALUES ('Farm Admin', 'admin@ezekielpoultry.com', '$2y$10$uYchsAyiLqmS7NRm9zUmgOMOGq22aOcZtlr00AIhiAyf9DXiFYdYq', 'Ghana', 'Accra', '0240000000', 'Ezekiel Poultry Farm', 1);

INSERT INTO ez_products (product_cat, product_brand, product_title, product_price, product_desc, product_keywords, product_stock) VALUES
(1, 1, 'Live Broiler Chicken', 95.00, 'Healthy broiler chicken, ready for the table.', 'chicken broiler meat live', 40),
(1, 2, 'Point of Lay Layer', 70.00, 'Layer chicken at point of lay.', 'chicken layer egg lay', 30),
(2, 4, 'Live Guinea Fowl', 85.00, 'Mature guinea fowl.', 'guinea fowl live', 25),
(3, 5, 'Rabbit', 120.00, 'Healthy rabbit for breeding or meat.', 'rabbit breeding meat', 15),
(4, 2, 'Fresh Eggs (Crate of 30)', 55.00, 'Farm fresh eggs, one crate of 30.', 'eggs fresh crate', 60);
