CREATE TABLE customers (

    id INT AUTO_INCREMENT PRIMARY KEY,

    customer_code VARCHAR(20) NOT NULL UNIQUE,

    company_name VARCHAR(150) NOT NULL,

    contact_person VARCHAR(150),

    phone VARCHAR(20),

    email VARCHAR(100),

    address TEXT,

    city VARCHAR(100),

    customer_type ENUM('Walk-in','Regular','Premium') DEFAULT 'Walk-in',

    credit_limit DECIMAL(15,2) DEFAULT 0,

    status ENUM('Active','Inactive') DEFAULT 'Active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

CREATE TABLE production_assets (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    asset_code VARCHAR(20) UNIQUE NOT NULL, 
    asset_name VARCHAR(100) NOT NULL, 
    asset_type ENUM('Block Machine','Mixer','Generator','Water Pump','Vehicle') NOT NULL, 
    status ENUM('Running','Maintenance','Idle') DEFAULT 'Running',
    capacity_per_day INT DEFAULT NULL, 
    purchase_date DATE NULL, 
    notes TEXT NULL, 
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
);



CREATE TABLE production_sessions (

    id INT AUTO_INCREMENT PRIMARY KEY,

    session_code VARCHAR(20) UNIQUE NOT NULL,

    asset_id INT NOT NULL,

    session_date DATE NOT NULL,

    shift ENUM(
        'Morning',
        'Afternoon',
        'Night'
    ) DEFAULT 'Morning',

    operator_name VARCHAR(100) NOT NULL,

    product_type ENUM(
        '9 Inch',
        '6 Inch',
        'Interlock',
        'Kerbstone',
        'Custom'
    ) NOT NULL,

    mix_type ENUM(
        'Standard',
        'Granite',
        'Custom'
    ) DEFAULT 'Standard',

    start_time DATETIME NOT NULL,

    end_time DATETIME DEFAULT NULL,

    status ENUM(
        'Running',
        'Completed',
        'Cancelled'
    ) DEFAULT 'Running',

    remarks TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (asset_id)
        REFERENCES production_assets(id)

);


CREATE TABLE production_outputs (

    id INT AUTO_INCREMENT PRIMARY KEY,

    session_id INT NOT NULL,

    quantity_produced INT NOT NULL,

    quantity_damaged INT DEFAULT 0,

    quantity_good INT NOT NULL,

    damage_percentage DECIMAL(5,2) NOT NULL,

    efficiency_percentage DECIMAL(5,2) DEFAULT NULL,

    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (session_id)
        REFERENCES production_sessions(id)
        ON DELETE CASCADE

);