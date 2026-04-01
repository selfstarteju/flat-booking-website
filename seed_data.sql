-- ============================================
-- FlatBooks - Real Life Sample Data Seed
-- Run this AFTER importing database.sql
-- ============================================

USE flat_booking;

-- ============================================
-- 1. OWNERS (password for all: Test@1234)
-- Hash: $2y$10$TKh8H1.PFe0SVVJvXqzV4OO2GHOxCXZz0rZz9jPT2PEwElhZlpkHi
-- ============================================
INSERT INTO users (full_name, email, phone, password, role) VALUES
('Rajesh Sharma',     'rajesh.sharma@gmail.com',   '9876543210', '$2y$10$TKh8H1.PFe0SVVJvXqzV4OO2GHOxCXZz0rZz9jPT2PEwElhZlpkHi', 'owner'),
('Priya Mehta',       'priya.mehta@gmail.com',      '9845012345', '$2y$10$TKh8H1.PFe0SVVJvXqzV4OO2GHOxCXZz0rZz9jPT2PEwElhZlpkHi', 'owner'),
('Suresh Nair',       'suresh.nair@gmail.com',      '9900112233', '$2y$10$TKh8H1.PFe0SVVJvXqzV4OO2GHOxCXZz0rZz9jPT2PEwElhZlpkHi', 'owner'),
('Anita Desai',       'anita.desai@yahoo.com',      '9712345678', '$2y$10$TKh8H1.PFe0SVVJvXqzV4OO2GHOxCXZz0rZz9jPT2PEwElhZlpkHi', 'owner'),
('Vikram Patel',      'vikram.patel@gmail.com',     '9823456789', '$2y$10$TKh8H1.PFe0SVVJvXqzV4OO2GHOxCXZz0rZz9jPT2PEwElhZlpkHi', 'owner'),
('Sunita Reddy',      'sunita.reddy@outlook.com',   '9934567890', '$2y$10$TKh8H1.PFe0SVVJvXqzV4OO2GHOxCXZz0rZz9jPT2PEwElhZlpkHi', 'owner');

-- ============================================
-- 2. TENANTS (password for all: Test@1234)
-- ============================================
INSERT INTO users (full_name, email, phone, password, role) VALUES
('Aashi Gupta',       'aashi.gupta@gmail.com',      '9456789012', '$2y$10$TKh8H1.PFe0SVVJvXqzV4OO2GHOxCXZz0rZz9jPT2PEwElhZlpkHi', 'user'),
('Rohan Verma',       'rohan.verma@gmail.com',      '9567890123', '$2y$10$TKh8H1.PFe0SVVJvXqzV4OO2GHOxCXZz0rZz9jPT2PEwElhZlpkHi', 'user'),
('Neha Singh',        'neha.singh@gmail.com',       '9678901234', '$2y$10$TKh8H1.PFe0SVVJvXqzV4OO2GHOxCXZz0rZz9jPT2PEwElhZlpkHi', 'user'),
('Arjun Malhotra',    'arjun.malhotra@gmail.com',   '9789012345', '$2y$10$TKh8H1.PFe0SVVJvXqzV4OO2GHOxCXZz0rZz9jPT2PEwElhZlpkHi', 'user'),
('Kavya Krishnan',    'kavya.krishnan@gmail.com',   '9890123456', '$2y$10$TKh8H1.PFe0SVVJvXqzV4OO2GHOxCXZz0rZz9jPT2PEwElhZlpkHi', 'user'),
('Manish Joshi',      'manish.joshi@gmail.com',     '9101234567', '$2y$10$TKh8H1.PFe0SVVJvXqzV4OO2GHOxCXZz0rZz9jPT2PEwElhZlpkHi', 'user');

-- ============================================
-- 3. PROPERTIES
-- Owner IDs: Rajesh=1, Priya=2, Suresh=3, Anita=4, Vikram=5, Sunita=6
-- ============================================

-- Rajesh Sharma's Properties (Mumbai)
INSERT INTO properties (owner_id, title, description, price, location, latitude, longitude, bhk_type, amenities, status) VALUES
(1, 'Luxury 2BHK in Bandra West', 
'Experience premium living in the heart of Bandra West, one of Mumbai''s most sought-after neighbourhoods. This spacious 2BHK flat on the 8th floor offers breathtaking sea views. The apartment features Italian marble flooring, a modular kitchen, and premium bathroom fittings. The building has a state-of-the-art gym and swimming pool. Surrounded by top restaurants, cafes, and shopping hubs. Close to Bandra station and Linking Road.', 
55000, 'Bandra West, Mumbai, Maharashtra', 19.05963, 72.83561, '2BHK', 'WiFi, AC, Gym, Swimming Pool, Parking, Security, Lift, Balcony', 'approved'),

(1, 'Cozy Studio Near BKC',
'A modern, fully furnished studio apartment located just 10 minutes from the Bandra-Kurla Complex (BKC) — Mumbai''s biggest commercial hub. Perfect for young professionals. The space is thoughtfully designed to maximize every square foot. Features a fully equipped kitchen, a queen-sized Murphy bed, a smart TV, and high-speed WiFi. The building has 24/7 security and CCTV surveillance. Walking distance from BKC bus depot and metro station.',
25000, 'Kalanagar, BKC, Mumbai, Maharashtra', 19.06521, 72.86854, 'Studio', 'WiFi, AC, TV, Security, Lift', 'approved');

-- Priya Mehta's Properties (Pune)
INSERT INTO properties (owner_id, title, description, price, location, latitude, longitude, bhk_type, amenities, status) VALUES
(2, 'Modern 3BHK in Koregaon Park',
'Elegant 3BHK flat located in the premium Koregaon Park locality of Pune. Known as Pune''s most cosmopolitan area, this apartment is near top restaurants, pubs, the famous Osho Ashram, and Pune airport. The flat is on the 5th floor with a large balcony view. Features include a modular kitchen, wardrobes in all bedrooms, and ample natural light. Suitable for families or groups of working professionals.',
38000, 'Koregaon Park, Pune, Maharashtra', 18.53788, 73.89438, '3BHK', 'WiFi, AC, Washing Machine, Parking, Security, Lift, Balcony', 'approved'),

(2, 'Affordable 1BHK in Wakad',
'Well-maintained 1BHK flat in Wakad — one of Pune''s fastest-growing residential areas. Ideal for a single working professional or a couple. The apartment is on the 3rd floor with a pleasant cross-ventilation. Close to Hinjewadi IT Park (only 5 km away), making it excellent for tech employees. Local grocery stores, banks, and hospitals are within walking distance. Society has 24/7 water supply.',
14000, 'Wakad, Pune, Maharashtra', 18.59892, 73.76089, '1BHK', 'WiFi, AC, Geyser, Parking, Security', 'approved');

-- Suresh Nair's Properties (Bangalore)
INSERT INTO properties (owner_id, title, description, price, location, latitude, longitude, bhk_type, amenities, status) VALUES
(3, 'Spacious 2BHK in Indiranagar',
'Premium 2BHK apartment in the vibrant Indiranagar neighborhood — often called the most stylish area of Bangalore. Indiranagar is home to trendy cafes, upscale restaurants, boutique stores, and the famous 100 Feet Road. This 1,200 sq.ft flat is fully furnished with AC in both bedrooms. Easy access to Indiranagar metro station. Perfect for young professionals working in Koramangala, Whitefield, or MG Road areas.',
32000, 'Indiranagar, Bangalore, Karnataka', 12.97896, 77.64005, '2BHK', 'WiFi, AC, Refrigerator, TV, Washing Machine, Lift, Security, Balcony', 'approved'),

(3, 'IT Professional''s 1BHK in Whitefield',
'Fully furnished 1BHK flat in Whitefield, Bangalore''s major IT corridor. Located just 2 km from ITPL (International Tech Park). The flat comes with high-speed broadband, a mattress, a study desk, and a small dining setup. The society has recreational amenities including a badminton court and jogging track. Regular bus and cab service to major IT parks. Ideal for professionals at Wipro, TCS, Infosys campuses nearby.',
18000, 'Whitefield, Bangalore, Karnataka', 12.96978, 77.74958, '1BHK', 'WiFi, AC, TV, Refrigerator, Geyser, Security, Parking', 'approved'),

(3, 'Luxury 3BHK Villa in Sarjapur Road',
'Exquisite 3BHK independent villa with a private garden on Sarjapur Road — one of Bangalore''s most premium residential corridors. This 2,000+ sq.ft property features two balconies, a large modular kitchen with granite countertops, three attached bathrooms, and a private terrace. The villa compound has dedicated parking for 2 cars. Well-connected to Electronic City, Koramangala, and the Outer Ring Road. A rare gem!',
65000, 'Sarjapur Road, Bangalore, Karnataka', 12.90869, 77.69246, '3BHK', 'WiFi, AC, Washing Machine, Refrigerator, TV, Gym, Parking, Security, Balcony', 'approved');

-- Anita Desai's Properties (Hyderabad)
INSERT INTO properties (owner_id, title, description, price, location, latitude, longitude, bhk_type, amenities, status) VALUES
(4, 'Modern 2BHK in HITEC City',
'Strategically located 2BHK apartment in HITEC City — the tech hub of Hyderabad. This apartment is ideal for IT professionals working at companies in Cyberabad, Madhapur, and Gachibowli. The flat is on the 7th floor of a modern gated community with 4 towers. Amenities include a rooftop pool, gym, and indoor games room. Metro station is just a 5-minute walk away. Hyderabad International Airport is 30 minutes away.',
28000, 'HITEC City, Hyderabad, Telangana', 17.44556, 78.38148, '2BHK', 'WiFi, AC, Gym, Swimming Pool, Parking, Security, Lift, Balcony', 'approved'),

(4, 'Budget Studio in Madhapur',
'An affordable and cozy studio apartment in Madhapur — perfect for single professionals. The studio is fully air-conditioned and comes with a single bed, study table, wardrobe, and a compact kitchenette. The locality has excellent connectivity via the Raidurg metro station. Surrounded by cafes, supermarkets, and restaurants. Society includes 24/7 security and CCTV monitoring.',
13000, 'Madhapur, Hyderabad, Telangana', 17.44872, 78.39143, 'Studio', 'WiFi, AC, TV, Geyser, Security, Lift', 'approved');

-- Vikram Patel's Properties (Delhi/Gurgaon)
INSERT INTO properties (owner_id, title, description, price, location, latitude, longitude, bhk_type, amenities, status) VALUES
(5, 'Premium 2BHK in Cyber City Gurgaon',
'Luxurious, fully furnished 2BHK flat in the heart of Cyber City, Gurgaon. This is Gurgaon''s most premium business district, home to offices of Google, American Express, DLF, and many Fortune 500 companies. The flat is in a high-rise building with a rooftop lounge and pool. Both bedrooms have separate AC units and king-sized beds. Power backup is available 24/7. The IFFCO Chowk metro station is a 10-minute walk.',
45000, 'Cyber City, DLF Phase 2, Gurgaon, Haryana', 28.49527, 77.08855, '2BHK', 'WiFi, AC, Gym, Swimming Pool, Washing Machine, Parking, Security, Lift, Balcony', 'approved'),

(5, 'Affordable 1BHK in South Delhi',
'Well-maintained 1BHK flat in Malviya Nagar, South Delhi — a safe, upscale residential locality. The apartment is on the 2nd floor of a builder floor. The locality is known for its tree-lined streets, excellent connectivity, and proximity to Hauz Khas Village. Close to Malviya Nagar metro station (5 min walk). Local market, banks, and schools are all within walking distance.',
22000, 'Malviya Nagar, New Delhi', 28.52988, 77.20826, '1BHK', 'WiFi, AC, TV, Geyser, Security, Parking', 'approved');

-- Sunita Reddy's Properties (Chennai)
INSERT INTO properties (owner_id, title, description, price, location, latitude, longitude, bhk_type, amenities, status) VALUES
(6, 'Beachside 2BHK in Besant Nagar',
'Wake up to the sound of waves in this beautiful 2BHK apartment in Besant Nagar (Elliots Beach), Chennai. Just a 5-minute walk from the famous Elliot''s Beach, this flat offers a peaceful coastal lifestyle. The apartment features large windows for sea breeze, a well-equipped kitchen, and a cozy living area. The locality has excellent cafes, bakeries, and restaurants. Anna Nagar metro station is accessible via auto in 15 minutes.',
30000, 'Besant Nagar, Chennai, Tamil Nadu', 13.00033, 80.27082, '2BHK', 'WiFi, AC, TV, Washing Machine, Security, Balcony, Parking', 'approved'),

(6, '3BHK Family Home in Anna Nagar',
'Spacious and well-ventilated 3BHK flat in Anna Nagar — one of Chennai''s most established residential colonies. Perfect for families. The apartment is on the ground floor with direct garden access. Semi-furnished with wardrobes in all rooms. The locality has excellent schools (DAV, SBOA), hospitals (Apollo), shopping malls, and the famous Anna Nagar Tower Park nearby. Metro line directly accessible.',
35000, 'Anna Nagar, Chennai, Tamil Nadu', 13.08555, 80.20998, '3BHK', 'WiFi, AC, Refrigerator, Washing Machine, Geyser, Security, Parking, Balcony', 'approved');

-- A few pending ones
INSERT INTO properties (owner_id, title, description, price, location, latitude, longitude, bhk_type, amenities, status) VALUES
(1, 'New 4+BHK Penthouse in Worli',
'An ultra-luxury penthouse under review. Exclusive sea-facing penthouse in Worli with private terrace, jacuzzi, and panoramic Arabian Sea views. Features home automation, a private elevator lobby, and concierge service.',
200000, 'Worli, Mumbai, Maharashtra', 19.01204, 72.81589, '4+BHK', 'WiFi, AC, Gym, Swimming Pool, Parking, Security, Lift, Balcony', 'pending'),

(2, 'Newly Built 2BHK in Hinjewadi',
'Brand new apartment near Hinjewadi Phase 3. Never lived in. Builder OC received. Registry ready. Close to TCS, Infosys, Wipro offices.',
22000, 'Hinjewadi Phase 3, Pune, Maharashtra', 18.57937, 73.72018, '2BHK', 'WiFi, AC, Geyser, Parking, Lift, Security', 'pending');

-- ============================================
-- 4. PROPERTY IMAGES (Realistic Unsplash links)
-- ============================================

-- Property 1: Bandra 2BHK (Mumbai)
INSERT INTO property_images (property_id, image_path) VALUES
(1, 'https://images.unsplash.com/photo-1502672260266-1c1e52408437?auto=format&fit=crop&w=1600&q=80'),
(1, 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1600&q=80'),
(1, 'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1600&q=80');

-- Property 2: BKC Studio (Mumbai)
INSERT INTO property_images (property_id, image_path) VALUES
(2, 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1600&q=80'),
(2, 'https://images.unsplash.com/photo-1536376072261-38c75010e6c9?auto=format&fit=crop&w=1600&q=80');

-- Property 3: Koregaon Park 3BHK (Pune)
INSERT INTO property_images (property_id, image_path) VALUES
(3, 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?auto=format&fit=crop&w=1600&q=80'),
(3, 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=1600&q=80'),
(3, 'https://images.unsplash.com/photo-1565183997392-2f6f122e5912?auto=format&fit=crop&w=1600&q=80');

-- Property 4: Wakad 1BHK (Pune)
INSERT INTO property_images (property_id, image_path) VALUES
(4, 'https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=1600&q=80'),
(4, 'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?auto=format&fit=crop&w=1600&q=80');

-- Property 5: Indiranagar 2BHK (Bangalore)
INSERT INTO property_images (property_id, image_path) VALUES
(5, 'https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?auto=format&fit=crop&w=1600&q=80'),
(5, 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1600&q=80'),
(5, 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80');

-- Property 6: Whitefield 1BHK (Bangalore)
INSERT INTO property_images (property_id, image_path) VALUES
(6, 'https://images.unsplash.com/photo-1560185127-6ed189bf02f4?auto=format&fit=crop&w=1600&q=80'),
(6, 'https://images.unsplash.com/photo-1574362848149-11496d93a7c7?auto=format&fit=crop&w=1600&q=80');

-- Property 7: Sarjapur Villa (Bangalore)
INSERT INTO property_images (property_id, image_path) VALUES
(7, 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1600&q=80'),
(7, 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1600&q=80'),
(7, 'https://images.unsplash.com/photo-1600573472591-ee6b68d14c68?auto=format&fit=crop&w=1600&q=80');

-- Property 8: HITEC City 2BHK (Hyderabad)
INSERT INTO property_images (property_id, image_path) VALUES
(8, 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'),
(8, 'https://images.unsplash.com/photo-1600210492493-0946911123ea?auto=format&fit=crop&w=1600&q=80');

-- Property 9: Madhapur Studio (Hyderabad)
INSERT INTO property_images (property_id, image_path) VALUES
(9, 'https://images.unsplash.com/photo-1576941089067-2de3c901e126?auto=format&fit=crop&w=1600&q=80'),
(9, 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=1600&q=80');

-- Property 10: Cyber City 2BHK (Gurgaon)
INSERT INTO property_images (property_id, image_path) VALUES
(10, 'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1600&q=80'),
(10, 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1600&q=80'),
(10, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80');

-- Property 11: Malviya Nagar 1BHK (Delhi)
INSERT INTO property_images (property_id, image_path) VALUES
(11, 'https://images.unsplash.com/photo-1617806118233-18e1de247200?auto=format&fit=crop&w=1600&q=80'),
(11, 'https://images.unsplash.com/photo-1502005229762-cf1b2da7c5d6?auto=format&fit=crop&w=1600&q=80');

-- Property 12: Besant Nagar 2BHK (Chennai)
INSERT INTO property_images (property_id, image_path) VALUES
(12, 'https://images.unsplash.com/photo-1613977257363-707ba9348227?auto=format&fit=crop&w=1600&q=80'),
(12, 'https://images.unsplash.com/photo-1583608205776-bfd35f0d9f83?auto=format&fit=crop&w=1600&q=80'),
(12, 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=1600&q=80');

-- Property 13: Anna Nagar 3BHK (Chennai)
INSERT INTO property_images (property_id, image_path) VALUES
(13, 'https://images.unsplash.com/photo-1600047509358-9dc75507daeb?auto=format&fit=crop&w=1600&q=80'),
(13, 'https://images.unsplash.com/photo-1624204386084-dd8c05e32226?auto=format&fit=crop&w=1600&q=80');

-- ============================================
-- 5. BOOKINGS (realistic sample bookings)
-- Tenant IDs: Aashi=7, Rohan=8, Neha=9, Arjun=10, Kavya=11, Manish=12
-- ============================================

-- Approved + Paid booking
INSERT INTO bookings (user_id, property_id, owner_id, amount, status, payment_status, booking_date) VALUES
(7,  5,  3, 96000.00, 'approved', 'paid',    '2026-01-10 09:30:00'),  -- Aashi → Indiranagar Bangalore
(8,  10, 5, 135000.00,'approved', 'paid',    '2026-01-20 11:00:00'),  -- Rohan → Cyber City Gurgaon
(9,  3,  2, 114000.00,'approved', 'paid',    '2026-02-05 10:15:00'),  -- Neha → Koregaon Park Pune
(10, 1,  1, 165000.00,'approved', 'pending', '2026-02-15 14:00:00'),  -- Arjun → Bandra Mumbai (approved not paid)
(11, 8,  4, 84000.00, 'approved', 'pending', '2026-03-01 09:00:00'),  -- Kavya → HITEC City Hyderabad
(12, 12, 6, 90000.00, 'approved', 'paid',    '2026-03-10 16:00:00');  -- Manish → Besant Nagar Chennai

-- Pending bookings (awaiting owner action)
INSERT INTO bookings (user_id, property_id, owner_id, amount, status, payment_status, booking_date) VALUES
(7,  13, 6, 105000.00,'pending',  'pending', '2026-03-14 08:30:00'),  -- Aashi → Anna Nagar Chennai
(8,  6,  3, 54000.00, 'pending',  'pending', '2026-03-15 12:45:00'),  -- Rohan → Whitefield Bangalore
(9,  4,  2, 42000.00, 'pending',  'pending', '2026-03-16 10:00:00');  -- Neha → Wakad Pune

-- Rejected booking
INSERT INTO bookings (user_id, property_id, owner_id, amount, status, payment_status, booking_date) VALUES
(10, 2,  1, 75000.00, 'rejected', 'pending', '2026-02-28 11:00:00'),  -- Arjun → BKC Studio (rejected)
(11, 9,  4, 39000.00, 'rejected', 'pending', '2026-02-20 14:30:00');  -- Kavya → Madhapur Studio (rejected)

-- ============================================
-- 6. WISHLIST (saved favorites)
-- ============================================
INSERT INTO wishlist (user_id, property_id) VALUES
(7,  1),   -- Aashi saved Bandra 2BHK
(7,  7),   -- Aashi saved Sarjapur Villa
(8,  1),   -- Rohan saved Bandra 2BHK
(8,  3),   -- Rohan saved Koregaon Park
(8,  12),  -- Rohan saved Besant Nagar
(9,  5),   -- Neha saved Indiranagar
(9,  10),  -- Neha saved Cyber City Gurgaon
(10, 7),   -- Arjun saved Sarjapur Villa
(10, 13),  -- Arjun saved Anna Nagar
(11, 11),  -- Kavya saved Malviya Nagar Delhi
(12, 6),   -- Manish saved Whitefield 1BHK
(12, 8);   -- Manish saved HITEC City
