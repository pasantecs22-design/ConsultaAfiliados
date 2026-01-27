<?php

class AfiliadoModel extends Conectar
{

    /**
     * metodo para listar afiliado por matricula en la base de datos
     */
    public function get_afiliado_matricula($searchValue)
    {
        $searchValue = is_string($searchValue) ? trim($searchValue) : $searchValue;
        if ($searchValue === null || $searchValue === '') {
            return [];
        }
        $connect = parent::conexion();
        parent::set_names();
        $query = "SELECT nombre, nit, matricula, estado_afiliacion, correo, tipo_organizacion, identificacion
                  FROM tm_afiliados_ccc
                  WHERE matricula = ? OR identificacion = ? OR nit = ?
                  LIMIT 1";
        $query = $connect->prepare($query);
        $query->bindValue(1, $searchValue);
        $query->bindValue(2, $searchValue);
        $query->bindValue(3, $searchValue);


        $query->execute();

        return $answer = $query->fetchAll();
    }
    /**
     * metodo para truncar la tabla afiliados
     */
    public function truncafiliadosccc()
    {
        $allowTruncate = get_env_value('ALLOW_TRUNCATE_AFL', 'false');
        if (strtolower($allowTruncate) !== 'true') {
            throw new RuntimeException("Operacion no autorizada.");
        }
        $connect = parent::conexion();
        parent::set_names();
        $query = "TRUNCATE TABLE tm_afiliados_ccc";
        $query = $connect->prepare($query);
        $query->execute();
    }

    /**
     * insertar datos de nuevos afilaidos
     */
    public function insertar_afiliado($expedientes)
    {
        $connect = parent::conexion();
        parent::set_names();
        $query = "INSERT INTO tm_afiliados_ccc (id_afiliado, matricula, proponente, nombre, identificacion, nit, tipo_organizacion, estado_afiliacion, direccion, telefono, municipio, correo, ciiu1, ciiu2, ciiu3, estado, fecha_creacion, fecha_modificacion) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, NOW(), NOW())";
        $stmt = $connect->prepare($query);
        $connect->beginTransaction();
        try {
            foreach ($expedientes as $expediente) {
                $stmt->bindValue(1, $expediente['matricula']);
                $stmt->bindValue(2, $expediente['proponente']);
                $stmt->bindValue(3, $expediente['nombre']);
                $stmt->bindValue(4, $expediente['identificacion']);
                $stmt->bindValue(5, $expediente['nit']);
                $stmt->bindValue(6, $expediente['organizaciontextual']);
                $stmt->bindValue(7, $expediente['afiliadotextual']);
                $stmt->bindValue(8, $expediente['direccion']);
                $stmt->bindValue(9, $expediente['telefono']);
                $stmt->bindValue(10, $expediente['municipiotextual']);
                $stmt->bindValue(11, $expediente['emailcomercial']);
                $stmt->bindValue(12, $expediente['ciiu1']);
                $stmt->bindValue(13, $expediente['ciiu2']);
                $stmt->bindValue(14, $expediente['ciiu3']);
                $stmt->execute();
            }
            $connect->commit();
        } catch (Exception $e) {
            $connect->rollBack();
            throw $e;
        }
    }
}
