-- -----------------------------------------------------
-- Database: `db_pelanggaran`
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Table `db_pelanggaran`.`students`
-- -----------------------------------------------------
CREATE TABLE `students` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nis` VARCHAR(20) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `kelas` VARCHAR(20) NOT NULL,
  `jurusan` VARCHAR(50) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `nis_UNIQUE` (`nis` ASC))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `db_pelanggaran`.`violations`
-- -----------------------------------------------------
CREATE TABLE `violations` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_pelanggaran` VARCHAR(100) NOT NULL,
  `poin` INT(11) NOT NULL DEFAULT 0,
  `deskripsi` TEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `db_pelanggaran`.`users`
-- -----------------------------------------------------
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'siswa') NOT NULL DEFAULT 'siswa',
  `student_id` INT(11) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `username_UNIQUE` (`username` ASC),
  INDEX `fk_users_students_idx` (`student_id` ASC),
  CONSTRAINT `fk_users_students`
    FOREIGN KEY (`student_id`)
    REFERENCES `db_pelanggaran`.`students` (`id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `db_pelanggaran`.`student_violations`
-- -----------------------------------------------------
CREATE TABLE `student_violations` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `student_id` INT(11) NOT NULL,
  `violation_id` INT(11) NOT NULL,
  `tanggal_pelanggaran` DATE NOT NULL,
  `waktu_pelanggaran` TIME NULL,
  `pelapor` VARCHAR(100) NULL,
  `keterangan` TEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `fk_student_violations_students1_idx` (`student_id` ASC),
  INDEX `fk_student_violations_violations1_idx` (`violation_id` ASC),
  CONSTRAINT `fk_student_violations_students1`
    FOREIGN KEY (`student_id`)
    REFERENCES `db_pelanggaran`.`students` (`id`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_student_violations_violations1`
    FOREIGN KEY (`violation_id`)
    REFERENCES `db_pelanggaran`.`violations` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;