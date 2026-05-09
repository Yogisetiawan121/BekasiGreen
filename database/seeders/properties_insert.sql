-- =============================================
-- Bekasi Green - Properties SQL Insert Template
-- =============================================
-- Run this SQL in phpMyAdmin on your `bekasi_green` database
-- to add sample properties to the explore page.
--
-- IMAGE NOTE: Place your property images in: public/images/
-- Then reference just the filename (e.g., 'my-house.jpg')
-- =============================================

-- Sample Property 1: Eco-Townhouse
INSERT INTO `properties` (
    `title`, `slug`, `description`, `address`, `district`, `city`,
    `price`, `property_type`, `bedrooms`, `bathrooms`, `carports`,
    `land_area`, `building_area`, `image`, `image_2`, `image_3`,
    `eco_badge`, `is_new_launch`, `is_featured`,
    `agent_name`, `agent_title`, `status`, `created_at`, `updated_at`
) VALUES (
    'Verdant Oasis Residence',
    'verdant-oasis-residence',
    'A stunning eco-certified townhouse featuring solar-ready infrastructure, rainwater harvesting systems, and passive cooling architecture. Located in the heart of Cikarang with easy access to green corridors and community gardens.',
    'Jl. Boulevard Hijau No. 12, Kota Harapan Indah',
    'Cikarang',
    'Bekasi',
    3500000000.00,
    'eco-townhouse',
    4,
    3,
    2,
    240,
    180,
    'hero.png',
    'interior.png',
    'water.png',
    'platinum-rated',
    1,
    1,
    'Budi Santoso',
    'Senior Eco-Property Consultant',
    'available',
    NOW(),
    NOW()
);

-- Sample Property 2: Green Apartment
INSERT INTO `properties` (
    `title`, `slug`, `description`, `address`, `district`, `city`,
    `price`, `property_type`, `bedrooms`, `bathrooms`, `carports`,
    `land_area`, `building_area`, `image`, `image_2`, `image_3`,
    `eco_badge`, `is_new_launch`, `is_featured`,
    `agent_name`, `agent_title`, `status`, `created_at`, `updated_at`
) VALUES (
    'SkyGarden Lofts',
    'skygarden-lofts',
    'Modern green apartment with rooftop garden access, energy-efficient appliances, and smart home integration. Each unit features floor-to-ceiling windows for maximum natural lighting.',
    'Jl. Raya Kalimalang No. 45, Tower B',
    'Rawalumbu',
    'Bekasi',
    895000000.00,
    'green-apartment',
    2,
    1,
    1,
    NULL,
    85,
    'solar.png',
    'interior.png',
    'water.png',
    'solar-ready',
    0,
    0,
    'Sari Dewi',
    'Green Living Specialist',
    'available',
    NOW(),
    NOW()
);

-- =============================================
-- TEMPLATE: Copy and modify this to add more properties
-- =============================================
-- INSERT INTO `properties` (
--     `title`, `slug`, `description`, `address`, `district`, `city`,
--     `price`, `property_type`, `bedrooms`, `bathrooms`, `carports`,
--     `land_area`, `building_area`, `image`, `image_2`, `image_3`,
--     `eco_badge`, `is_new_launch`, `is_featured`,
--     `agent_name`, `agent_title`, `status`, `created_at`, `updated_at`
-- ) VALUES (
--     'Your Property Title',           -- title
--     'your-property-title',           -- slug (must be unique, use lowercase-dashes)
--     'Description of the property',   -- description
--     'Full street address',           -- address
--     'Kecamatan Name',                -- district (e.g., Cikarang, Rawalumbu, Bekasi Barat, Pondok Gede)
--     'Bekasi',                        -- city
--     1500000000.00,                   -- price in IDR (no dots, use decimal)
--     'eco-townhouse',                 -- property_type: eco-townhouse | green-apartment | solar-villa
--     3,                               -- bedrooms
--     2,                               -- bathrooms
--     1,                               -- carports
--     200,                             -- land_area in sqm (NULL if apartment)
--     150,                             -- building_area in sqm
--     'your-image.jpg',                -- image (main - place in public/images/)
--     'your-image-2.jpg',              -- image_2 (gallery - optional, NULL if none)
--     'your-image-3.jpg',              -- image_3 (gallery - optional, NULL if none)
--     'eco-certified',                 -- eco_badge: platinum-rated | solar-ready | eco-certified | NULL
--     0,                               -- is_new_launch: 1 = yes, 0 = no
--     0,                               -- is_featured: 1 = yes, 0 = no
--     'Agent Name',                    -- agent_name
--     'Agent Title',                   -- agent_title
--     'available',                     -- status: available | sold | reserved
--     NOW(),                           -- created_at
--     NOW()                            -- updated_at
-- );
