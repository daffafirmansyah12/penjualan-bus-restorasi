USE bus_db;
ALTER TABLE pembayaran
  ADD metode VARCHAR(20) NOT NULL DEFAULT 'bca' AFTER jumlah_bayar,
  ADD catatan VARCHAR(255) DEFAULT NULL;
