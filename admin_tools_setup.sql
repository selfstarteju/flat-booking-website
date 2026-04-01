-- ============================================
-- FlatBooks Admin Tools - Additional Tables
-- Run this after database.sql
-- ============================================

USE flat_booking;

-- Site Settings Table
CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Default Settings
INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_name',          'FlatBooks'),
('site_tagline',       'Find Your Perfect Flat'),
('contact_email',      'support@flatbooks.com'),
('contact_phone',      '+91 98765 43210'),
('contact_address',    '123 FlatBooks Tower, Cyber City, Mumbai 400001'),
('facebook_url',       'https://facebook.com/flatbooks'),
('instagram_url',      'https://instagram.com/flatbooks'),
('twitter_url',        'https://twitter.com/flatbooks'),
('linkedin_url',       'https://linkedin.com/company/flatbooks'),
('maintenance_mode',   '0'),
('allow_registration', '1'),
('max_images_per_property', '10'),
('currency_symbol',    '₹'),
('site_logo_text',     'FlatBooks'),
('footer_text',        'Your premier platform to discover, book, and list amazing flats.')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Contact Messages Table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Sample Messages
INSERT INTO contact_messages (name, email, subject, message, is_read, created_at) VALUES
('Ramesh Kapoor', 'ramesh.kapoor@gmail.com', 'Booking Issue', 'I am unable to complete payment for my approved booking. The Pay Now button does not respond. Please assist.', 0, '2026-03-15 10:30:00'),
('Divya Menon', 'divya.menon@gmail.com', 'Property Listing Query', 'I want to list my 2BHK flat in Kochi. How long does the approval process take?', 0, '2026-03-16 14:00:00'),
('Ajay Tiwari', 'ajay.tiwari@yahoo.com', 'Refund Request', 'My booking was rejected after I paid. I would like a refund of the security deposit amount.', 0, '2026-03-17 08:45:00'),
('Sarina Mathur', 'sarina.mathur@gmail.com', 'Great Experience!', 'Just wanted to say FlatBooks is incredible. Found my apartment in 2 days. Keep it up!', 1, '2026-03-14 16:20:00'),
('Kiran Bose', 'kiran.bose@outlook.com', 'Partnership Inquiry', 'We are a real estate agency in Kolkata interested in listing properties on your platform in bulk.', 1, '2026-03-13 11:15:00');
