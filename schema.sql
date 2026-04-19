CREATE TABLE network_admin_applications (
    app_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    certifications VARCHAR(150) NOT NULL, -- e.g., CCNA, CompTIA Network+
    years_experience INT NOT NULL,
    preferred_vendor VARCHAR(50) NOT NULL, -- e.g., Cisco, Juniper, Fortinet
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);