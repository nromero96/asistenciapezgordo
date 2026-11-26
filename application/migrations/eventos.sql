CREATE TABLE IF NOT EXISTS eventos (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(150) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO eventos (id, nombre)
VALUES (1, 'Asistencias anteriores')
ON DUPLICATE KEY UPDATE id = id;

ALTER TABLE asistentes
    ADD COLUMN evento_id INT UNSIGNED NOT NULL DEFAULT 1,
    ADD INDEX asistentes_evento_id (evento_id, id),
    ADD CONSTRAINT asistentes_evento_fk FOREIGN KEY (evento_id) REFERENCES eventos (id);

ALTER TABLE asistentes ALTER COLUMN evento_id DROP DEFAULT;
