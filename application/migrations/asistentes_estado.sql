UPDATE asistentes
SET ingreso = 'no'
WHERE BINARY ingreso = '0';

ALTER TABLE asistentes
    ADD CONSTRAINT asistentes_ingreso_valido CHECK (BINARY ingreso IN ('si', 'no'));
