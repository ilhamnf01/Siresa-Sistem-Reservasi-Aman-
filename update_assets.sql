-- Update script to replace old assets with new hotel room types
USE siresa;

-- Clear existing assets and reservations (optional - remove if you want to keep reservations)
-- DELETE FROM reservations;
-- DELETE FROM assets;

-- Reset auto increment if needed
-- ALTER TABLE assets AUTO_INCREMENT = 1;

-- Insert new hotel room assets
INSERT INTO assets (nama_asset, tipe, harga_per_slot) VALUES
('Kamar Deluxe dengan 1 Tempat Tidur King', 'Hotel', 350000.00),
('Kamar Deluxe dengan 2 Tempat Tidur Single', 'Hotel', 350000.00),
('Kamar Deluxe Executive dengan 1 Tempat Tidur King', 'Hotel', 250000.00),
('Kamar Deluxe Executive dengan 2 Tempat Tidur Single', 'Hotel', 250000.00)
ON DUPLICATE KEY UPDATE 
    nama_asset = VALUES(nama_asset),
    tipe = VALUES(tipe),
    harga_per_slot = VALUES(harga_per_slot);

-- If you want to REPLACE old assets entirely, run this instead:
-- TRUNCATE TABLE reservations;
-- TRUNCATE TABLE assets;
-- INSERT INTO assets (nama_asset, tipe, harga_per_slot) VALUES
-- ('Kamar Deluxe dengan 1 Tempat Tidur King', 'Hotel', 350000.00),
-- ('Kamar Deluxe dengan 2 Tempat Tidur Single', 'Hotel', 350000.00),
-- ('Kamar Deluxe Executive dengan 1 Tempat Tidur King', 'Hotel', 250000.00),
-- ('Kamar Deluxe Executive dengan 2 Tempat Tidur Single', 'Hotel', 250000.00);

