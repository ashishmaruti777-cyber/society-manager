<?php
/**
 * Initial schema migration: creates all core tables with FKs, indexes, timestamps.
 * Run with: php database/migrate.php
 */
return function (): void {
    $pdo = Database::getConnection();

    $pdo->exec("
    CREATE TABLE IF NOT EXISTS roles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(60) NOT NULL UNIQUE,
        slug VARCHAR(60) NOT NULL UNIQUE,
        description TEXT,
        is_super_admin TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS permissions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        module VARCHAR(60) NOT NULL,
        name VARCHAR(80) NOT NULL,
        `key` VARCHAR(120) NOT NULL UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS role_permissions (
        role_id INT NOT NULL,
        permission_id INT NOT NULL,
        PRIMARY KEY (role_id, permission_id),
        FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
        FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS societies (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        address TEXT,
        city VARCHAR(100),
        state VARCHAR(100),
        pincode VARCHAR(20),
        contact_email VARCHAR(150),
        contact_phone VARCHAR(30),
        registration_no VARCHAR(60),
        logo VARCHAR(255),
        settings JSON,
        status TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS blocks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        name VARCHAR(60) NOT NULL,
        type ENUM('block','tower') DEFAULT 'block',
        total_floors INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
        INDEX (society_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS floors (
        id INT AUTO_INCREMENT PRIMARY KEY,
        block_id INT NOT NULL,
        floor_number INT NOT NULL,
        name VARCHAR(40),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        FOREIGN KEY (block_id) REFERENCES blocks(id) ON DELETE CASCADE,
        INDEX (block_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS flats (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        block_id INT NOT NULL,
        floor_id INT NULL,
        flat_number VARCHAR(30) NOT NULL,
        type VARCHAR(40),
        area_sqft DECIMAL(10,2) DEFAULT 0,
        status ENUM('vacant','occupied','maintenance') DEFAULT 'vacant',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
        FOREIGN KEY (block_id) REFERENCES blocks(id) ON DELETE CASCADE,
        FOREIGN KEY (floor_id) REFERENCES floors(id) ON DELETE SET NULL,
        UNIQUE KEY (society_id, flat_number),
        INDEX (block_id), INDEX (society_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NULL,
        role_id INT NOT NULL,
        name VARCHAR(120) NOT NULL,
        email VARCHAR(150) NOT NULL UNIQUE,
        phone VARCHAR(30),
        password VARCHAR(255) NOT NULL,
        twofa_secret VARCHAR(60) NULL,
        is_super_admin TINYINT(1) DEFAULT 0,
        status ENUM('active','inactive','blocked') DEFAULT 'active',
        last_login DATETIME NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        FOREIGN KEY (role_id) REFERENCES roles(id),
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE SET NULL,
        INDEX (role_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS residents (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NULL,
        society_id INT NOT NULL,
        flat_id INT NULL,
        type ENUM('owner','tenant') NOT NULL,
        name VARCHAR(120) NOT NULL,
        email VARCHAR(150),
        phone VARCHAR(30),
        occupation VARCHAR(100),
        move_in_date DATE NULL,
        emergency_contact_name VARCHAR(120),
        emergency_contact_phone VARCHAR(30),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
        FOREIGN KEY (flat_id) REFERENCES flats(id) ON DELETE SET NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
        INDEX (society_id), INDEX (flat_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS family_members (
        id INT AUTO_INCREMENT PRIMARY KEY,
        resident_id INT NOT NULL,
        name VARCHAR(120) NOT NULL,
        relation VARCHAR(40),
        age INT,
        phone VARCHAR(30),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        FOREIGN KEY (resident_id) REFERENCES residents(id) ON DELETE CASCADE,
        INDEX (resident_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS staff (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        user_id INT NULL,
        name VARCHAR(120) NOT NULL,
        role VARCHAR(80),
        phone VARCHAR(30),
        salary DECIMAL(10,2) DEFAULT 0,
        join_date DATE,
        status ENUM('active','inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
        INDEX (society_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS staff_attendance (
        id INT AUTO_INCREMENT PRIMARY KEY,
        staff_id INT NOT NULL,
        date DATE NOT NULL,
        status ENUM('present','absent','leave') DEFAULT 'present',
        check_in TIME NULL,
        check_out TIME NULL,
        FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE,
        UNIQUE KEY (staff_id, date),
        INDEX (staff_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS staff_leaves (
        id INT AUTO_INCREMENT PRIMARY KEY,
        staff_id INT NOT NULL,
        start_date DATE,
        end_date DATE,
        reason TEXT,
        status ENUM('pending','approved','rejected') DEFAULT 'pending',
        FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE,
        INDEX (staff_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS visitors (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        name VARCHAR(120) NOT NULL,
        phone VARCHAR(30),
        purpose VARCHAR(100),
        flat_id INT NULL,
        visitor_type ENUM('guest','delivery','cab','vendor','other') DEFAULT 'guest',
        photo VARCHAR(255),
        qr_code VARCHAR(255),
        entry_time DATETIME DEFAULT CURRENT_TIMESTAMP,
        exit_time DATETIME NULL,
        status ENUM('inside','exited') DEFAULT 'inside',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
        FOREIGN KEY (flat_id) REFERENCES flats(id) ON DELETE SET NULL,
        INDEX (society_id), INDEX (status), INDEX (entry_time)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS vehicles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        resident_id INT NULL,
        flat_id INT NULL,
        vehicle_number VARCHAR(30) NOT NULL,
        type ENUM('car','bike','other') DEFAULT 'car',
        parking_slot VARCHAR(30),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
        FOREIGN KEY (flat_id) REFERENCES flats(id) ON DELETE SET NULL,
        INDEX (society_id), UNIQUE KEY (vehicle_number)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS parking (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        slot VARCHAR(30) NOT NULL,
        type ENUM('resident','guest') DEFAULT 'resident',
        flat_id INT NULL,
        status ENUM('free','allocated','reserved') DEFAULT 'free',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
        INDEX (society_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS complaint_categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        name VARCHAR(80) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS complaints (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        flat_id INT NULL,
        resident_id INT NULL,
        category_id INT NULL,
        title VARCHAR(150) NOT NULL,
        description TEXT,
        priority ENUM('low','medium','high','urgent') DEFAULT 'medium',
        status ENUM('open','in_progress','resolved','closed') DEFAULT 'open',
        assigned_to INT NULL,
        rating INT NULL,
        feedback TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
        FOREIGN KEY (category_id) REFERENCES complaint_categories(id) ON DELETE SET NULL,
        INDEX (society_id), INDEX (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS maintenance_bills (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        flat_id INT NOT NULL,
        billing_month VARCHAR(7) NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        late_fee DECIMAL(10,2) DEFAULT 0,
        due_date DATE,
        status ENUM('pending','paid','partial','overdue') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
        FOREIGN KEY (flat_id) REFERENCES flats(id) ON DELETE CASCADE,
        UNIQUE KEY (flat_id, billing_month),
        INDEX (society_id), INDEX (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS payments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        bill_id INT NULL,
        resident_id INT NULL,
        amount DECIMAL(10,2) NOT NULL,
        method ENUM('cash','card','upi','netbanking','cheque') DEFAULT 'cash',
        transaction_ref VARCHAR(100),
        receipt_no VARCHAR(60),
        paid_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
        FOREIGN KEY (bill_id) REFERENCES maintenance_bills(id) ON DELETE SET NULL,
        INDEX (society_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS vendors (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        name VARCHAR(120) NOT NULL,
        service VARCHAR(100),
        phone VARCHAR(30),
        email VARCHAR(150),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS expenses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        category VARCHAR(80),
        vendor_id INT NULL,
        amount DECIMAL(10,2) NOT NULL,
        description TEXT,
        expense_date DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
        FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON DELETE SET NULL,
        INDEX (society_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS notices (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        title VARCHAR(150) NOT NULL,
        body TEXT,
        type ENUM('notice','circular','announcement','event','poll') DEFAULT 'notice',
        published_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        expires_at DATETIME NULL,
        created_by INT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
        INDEX (society_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        facility VARCHAR(60) NOT NULL,
        resident_id INT NULL,
        flat_id INT NULL,
        booking_date DATE,
        start_time TIME,
        end_time TIME,
        amount DECIMAL(10,2) DEFAULT 0,
        status ENUM('pending','confirmed','cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
        INDEX (society_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS documents (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        category VARCHAR(60),
        title VARCHAR(150),
        file_path VARCHAR(255),
        uploaded_by INT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
        INDEX (society_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NOT NULL,
        user_id INT NULL,
        channel ENUM('email','sms','whatsapp','push') DEFAULT 'push',
        message TEXT,
        status ENUM('pending','sent','failed') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (society_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        society_id INT NULL,
        `key` VARCHAR(80) NOT NULL,
        value TEXT,
        UNIQUE KEY (society_id, `key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS login_history (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(150),
        ip VARCHAR(45),
        success TINYINT(1) DEFAULT 0,
        created_at DATETIME
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS otp_tokens (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(150),
        otp VARCHAR(255),
        used TINYINT(1) DEFAULT 0,
        expires_at DATETIME,
        created_at DATETIME
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS audit_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NULL,
        action VARCHAR(60),
        entity VARCHAR(60),
        entity_id INT NULL,
        description TEXT,
        ip VARCHAR(45),
        created_at DATETIME,
        INDEX (user_id), INDEX (entity)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    echo "Schema migrated successfully.\n";
};
