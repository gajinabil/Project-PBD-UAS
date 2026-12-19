-- Restore database routines and triggers used by PengadaanController and
-- PenerimaanController. Select the application database before running.
-- This drops/recreates only the named routines and triggers; back up first.

DELIMITER $$

DROP TRIGGER IF EXISTS trg_detail_pengadaan_before_insert$$
DROP TRIGGER IF EXISTS trg_detail_pengadaan_before_update$$
DROP TRIGGER IF EXISTS trg_detail_pengadaan_after_insert$$
DROP TRIGGER IF EXISTS trg_detail_pengadaan_after_update$$
DROP TRIGGER IF EXISTS trg_detail_pengadaan_after_delete$$
DROP TRIGGER IF EXISTS trg_detail_penerimaan_before_insert$$
DROP TRIGGER IF EXISTS trg_detail_penerimaan_after_insert$$

DROP PROCEDURE IF EXISTS tambah_pengadaan$$
DROP PROCEDURE IF EXISTS tambah_detail_pengadaan$$
DROP PROCEDURE IF EXISTS tampil_detail_pengadaan$$
DROP PROCEDURE IF EXISTS hapus_detail_pengadaan$$
DROP PROCEDURE IF EXISTS hapus_pengadaan$$
DROP PROCEDURE IF EXISTS sp_hitung_ulang_pengadaan$$
DROP PROCEDURE IF EXISTS sp_tambah_penerimaan$$
DROP PROCEDURE IF EXISTS sp_tambah_detail_penerimaan$$
DROP PROCEDURE IF EXISTS sp_perbarui_status_pengadaan_dari_penerimaan$$
DROP PROCEDURE IF EXISTS sp_catat_kartu_stok$$
DROP PROCEDURE IF EXISTS sp_validasi_jumlah$$

DROP FUNCTION IF EXISTS Fn_Hitung_Subtotal$$
DROP FUNCTION IF EXISTS Fn_Hitung_Ppn$$
DROP FUNCTION IF EXISTS Fn_Stok_Terakhir$$
DROP FUNCTION IF EXISTS Fn_Id_Satuan_Barang$$

CREATE FUNCTION Fn_Hitung_Subtotal(p_harga INT, p_jumlah INT)
RETURNS INT
DETERMINISTIC
CONTAINS SQL
BEGIN
    RETURN p_harga * p_jumlah;
END$$

CREATE FUNCTION Fn_Hitung_Ppn(p_subtotal INT)
RETURNS INT
DETERMINISTIC
CONTAINS SQL
BEGIN
    RETURN ROUND(p_subtotal * 0.11);
END$$

CREATE FUNCTION Fn_Stok_Terakhir(p_idbarang INT)
RETURNS INT
NOT DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_stock INT;

    SET v_stock = (
        SELECT stock
        FROM kartu_stok
        WHERE idbarang = p_idbarang
        ORDER BY idkartu_stok DESC
        LIMIT 1
    );

    RETURN IFNULL(v_stock, 0);
END$$

CREATE FUNCTION Fn_Id_Satuan_Barang(p_idbarang INT)
RETURNS INT
NOT DETERMINISTIC
READS SQL DATA
BEGIN
    RETURN (
        SELECT idsatuan
        FROM barang
        WHERE idbarang = p_idbarang
    );
END$$

CREATE PROCEDURE sp_validasi_jumlah(IN p_jumlah INT)
BEGIN
    IF p_jumlah <= 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Jumlah harus lebih dari 0';
    END IF;
END$$

CREATE PROCEDURE tambah_pengadaan(IN p_user INT, IN p_vendor INT)
BEGIN
    INSERT INTO pengadaan
        (`timestamp`, user_iduser, status, vendor_idvendor, subtotal_nilai, ppn, total_nilai)
    VALUES
        (NOW(), p_user, '0', p_vendor, 0, 0, 0);
END$$

CREATE PROCEDURE tambah_detail_pengadaan(
    IN p_jumlah INT,
    IN p_idbarang INT,
    IN p_idpengadaan BIGINT
)
BEGIN
    DECLARE v_harga INT;

    IF NOT EXISTS (
        SELECT 1
        FROM pengadaan
        WHERE idpengadaan = p_idpengadaan
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Pengadaan tidak ditemukan';
    END IF;

    SET v_harga = (
        SELECT harga
        FROM barang
        WHERE idbarang = p_idbarang
    );

    IF v_harga IS NULL THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Barang tidak ditemukan atau harga belum diisi';
    END IF;

    INSERT INTO detail_pengadaan (harga_satuan, jumlah, idbarang, idpengadaan)
    VALUES (v_harga, p_jumlah, p_idbarang, p_idpengadaan);
END$$

CREATE PROCEDURE tampil_detail_pengadaan(IN p_idpengadaan BIGINT)
BEGIN
    SELECT
        d.iddetail_pengadaan,
        d.idbarang,
        b.nama AS nama_barang,
        s.nama_satuan,
        d.harga_satuan,
        d.jumlah,
        d.sub_total
    FROM detail_pengadaan d
    JOIN barang b ON d.idbarang = b.idbarang
    JOIN satuan s ON b.idsatuan = s.idsatuan
    WHERE d.idpengadaan = p_idpengadaan
    ORDER BY d.iddetail_pengadaan;
END$$

CREATE PROCEDURE hapus_detail_pengadaan(IN p_iddetail BIGINT)
BEGIN
    DELETE FROM detail_pengadaan
    WHERE iddetail_pengadaan = p_iddetail;
END$$

CREATE PROCEDURE hapus_pengadaan(IN p_idpengadaan BIGINT)
BEGIN
    IF EXISTS (
        SELECT 1
        FROM penerimaan
        WHERE idpengadaan = p_idpengadaan
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Pengadaan sudah memiliki penerimaan, tidak bisa dihapus';
    END IF;

    DELETE FROM detail_pengadaan
    WHERE idpengadaan = p_idpengadaan;

    DELETE FROM pengadaan
    WHERE idpengadaan = p_idpengadaan;
END$$

    CREATE PROCEDURE sp_hitung_ulang_pengadaan(IN p_idpengadaan BIGINT)
    BEGIN
        DECLARE v_subtotal INT DEFAULT 0;
        DECLARE v_ppn INT DEFAULT 0;

        SET v_subtotal = (
            SELECT IFNULL(SUM(sub_total), 0)
            FROM detail_pengadaan
            WHERE idpengadaan = p_idpengadaan
        );

        SET v_ppn = Fn_Hitung_Ppn(v_subtotal);

        UPDATE pengadaan
        SET subtotal_nilai = v_subtotal,
            ppn = v_ppn,
            total_nilai = v_subtotal + v_ppn
        WHERE idpengadaan = p_idpengadaan;
    END$$

CREATE PROCEDURE sp_tambah_penerimaan(
    IN p_idpengadaan BIGINT,
    IN p_iduser INT
)
BEGIN
    DECLARE v_kunci BIGINT DEFAULT NULL;

    SELECT idpengadaan
    INTO v_kunci
    FROM pengadaan
    WHERE idpengadaan = p_idpengadaan
    FOR UPDATE;

    IF v_kunci IS NULL THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Pengadaan tidak ditemukan';
    END IF;

    INSERT INTO penerimaan (created_at, status, idpengadaan, iduser)
    VALUES (NOW(), '0', p_idpengadaan, p_iduser);
END$$

CREATE PROCEDURE sp_tambah_detail_penerimaan(
    IN p_idpenerimaan BIGINT,
    IN p_idbarang INT,
    IN p_jumlah INT
)
BEGIN
    DECLARE v_idpengadaan BIGINT DEFAULT NULL;
    DECLARE v_harga INT DEFAULT NULL;
    DECLARE v_jumlah_pesan INT DEFAULT 0;
    DECLARE v_jumlah_diterima INT DEFAULT 0;

    IF p_jumlah IS NULL THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Jumlah penerimaan harus diisi';
    END IF;

    CALL sp_validasi_jumlah(p_jumlah);

    SELECT idpengadaan
    INTO v_idpengadaan
    FROM penerimaan
    WHERE idpenerimaan = p_idpenerimaan;

    IF v_idpengadaan IS NULL THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Penerimaan tidak ditemukan';
    END IF;

    SELECT harga_satuan
    INTO v_harga
    FROM detail_pengadaan
    WHERE idpengadaan = v_idpengadaan
      AND idbarang = p_idbarang
    LIMIT 1;

    IF v_harga IS NULL THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Barang tidak ada dalam pengadaan ini';
    END IF;

    SELECT COALESCE(SUM(jumlah), 0)
    INTO v_jumlah_pesan
    FROM detail_pengadaan
    WHERE idpengadaan = v_idpengadaan
      AND idbarang = p_idbarang;

    SELECT COALESCE(SUM(dp.jumlah_terima), 0)
    INTO v_jumlah_diterima
    FROM detail_penerimaan dp
    JOIN penerimaan p ON p.idpenerimaan = dp.idpenerimaan
    WHERE p.idpengadaan = v_idpengadaan
      AND dp.barang_idbarang = p_idbarang;

    IF p_jumlah > (v_jumlah_pesan - v_jumlah_diterima) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Jumlah penerimaan melebihi sisa pesanan';
    END IF;

    INSERT INTO detail_penerimaan
        (idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima)
    VALUES
        (p_idpenerimaan, p_idbarang, p_jumlah, v_harga);
END$$

CREATE PROCEDURE sp_perbarui_status_pengadaan_dari_penerimaan(
    IN p_idpenerimaan BIGINT
)
BEGIN
    DECLARE v_idpengadaan BIGINT;
    DECLARE v_belum_lengkap INT DEFAULT 0;

    SET v_idpengadaan = (
        SELECT idpengadaan
        FROM penerimaan
        WHERE idpenerimaan = p_idpenerimaan
    );

    SET v_belum_lengkap = (
        SELECT COUNT(*)
        FROM (
            SELECT idbarang, SUM(jumlah) AS dipesan
            FROM detail_pengadaan
            WHERE idpengadaan = v_idpengadaan
            GROUP BY idbarang
        ) o
        LEFT JOIN (
            SELECT
                dp.barang_idbarang AS idbarang,
                SUM(dp.jumlah_terima) AS diterima
            FROM detail_penerimaan dp
            JOIN penerimaan p ON p.idpenerimaan = dp.idpenerimaan
            WHERE p.idpengadaan = v_idpengadaan
            GROUP BY dp.barang_idbarang
        ) t ON t.idbarang = o.idbarang
        WHERE IFNULL(t.diterima, 0) < o.dipesan
    );

    UPDATE pengadaan
    SET status = IF(v_belum_lengkap = 0, '1', '0')
    WHERE idpengadaan = v_idpengadaan;
END$$

CREATE PROCEDURE sp_catat_kartu_stok(
    IN p_idbarang INT,
    IN p_jenis CHAR(1),
    IN p_jumlah INT
)
BEGIN
    DECLARE v_stok_lama INT;
    DECLARE v_id_satuan INT;

    SET v_stok_lama = Fn_Stok_Terakhir(p_idbarang);
    SET v_id_satuan = Fn_Id_Satuan_Barang(p_idbarang);

    IF p_jenis = 'M' THEN
        INSERT INTO kartu_stok
            (jenis_transaksi, masuk, keluar, stock, created_at, idsatuan, idbarang)
        VALUES
            ('M', p_jumlah, 0, v_stok_lama + p_jumlah, NOW(), v_id_satuan, p_idbarang);
    ELSE
        INSERT INTO kartu_stok
            (jenis_transaksi, masuk, keluar, stock, created_at, idsatuan, idbarang)
        VALUES
            ('K', 0, p_jumlah, v_stok_lama - p_jumlah, NOW(), v_id_satuan, p_idbarang);
    END IF;
END$$

CREATE TRIGGER trg_detail_pengadaan_before_insert
BEFORE INSERT ON detail_pengadaan
FOR EACH ROW
BEGIN
    CALL sp_validasi_jumlah(NEW.jumlah);
    SET NEW.sub_total = Fn_Hitung_Subtotal(NEW.harga_satuan, NEW.jumlah);
END$$

CREATE TRIGGER trg_detail_pengadaan_before_update
BEFORE UPDATE ON detail_pengadaan
FOR EACH ROW
BEGIN
    CALL sp_validasi_jumlah(NEW.jumlah);
    SET NEW.sub_total = Fn_Hitung_Subtotal(NEW.harga_satuan, NEW.jumlah);
END$$

CREATE TRIGGER trg_detail_pengadaan_after_insert
AFTER INSERT ON detail_pengadaan
FOR EACH ROW
BEGIN
    CALL sp_hitung_ulang_pengadaan(NEW.idpengadaan);
END$$

CREATE TRIGGER trg_detail_pengadaan_after_update
AFTER UPDATE ON detail_pengadaan
FOR EACH ROW
BEGIN
    CALL sp_hitung_ulang_pengadaan(NEW.idpengadaan);
END$$

CREATE TRIGGER trg_detail_pengadaan_after_delete
AFTER DELETE ON detail_pengadaan
FOR EACH ROW
BEGIN
    CALL sp_hitung_ulang_pengadaan(OLD.idpengadaan);
END$$

CREATE TRIGGER trg_detail_penerimaan_before_insert
BEFORE INSERT ON detail_penerimaan
FOR EACH ROW
BEGIN
    CALL sp_validasi_jumlah(NEW.jumlah_terima);
    SET NEW.sub_total_terima = Fn_Hitung_Subtotal(
        NEW.harga_satuan_terima,
        NEW.jumlah_terima
    );
END$$

CREATE TRIGGER trg_detail_penerimaan_after_insert
AFTER INSERT ON detail_penerimaan
FOR EACH ROW
BEGIN
    CALL sp_catat_kartu_stok(
        NEW.barang_idbarang,
        'M',
        NEW.jumlah_terima
    );

    CALL sp_perbarui_status_pengadaan_dari_penerimaan(
        NEW.idpenerimaan
    );
END$$

DELIMITER ;
