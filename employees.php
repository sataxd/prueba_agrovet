<?php
class Employees {
    private $conn;
    private $table_name = "employees";

    public $id;
    public $fullname;
    public $paternal_surname;
    public $maternal_surname;
    public $type_document;
    public $number_document;
    public $gender;
    public $date_birth;
    public $id_department;
    public $id_province;
    public $id_district;
    public $address_home;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Verificar si el número de documento ya existe
    public function documentoExiste() {
        $query = "SELECT id FROM " . $this->table_name . " WHERE number_document = :number_document";
        
        if($this->id) {
            $query .= " AND id != :id";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":number_document", $this->number_document);

        if($this->id) {
            $stmt->bindParam(":id", $this->id);
        }

        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }

    // Validar formato del documento
    public function validarDocumento() {
        switch($this->type_document) {
            case 'DNI':
                return preg_match('/^\d{8}$/', $this->number_document);
            case 'RUC':
                return preg_match('/^\d{11}$/', $this->number_document);
            case 'Pasaporte':
                return preg_match('/^\d{12}$/', $this->number_document);
            default:
                return false;
        }
    }

    // Validar mayor de edad (considerando 2025)
    public function esMayorEdad() {
        $date_birth = new DateTime($this->date_birth);
        $hoy = new DateTime(); // Considerando año 2025
        $edad = $date_birth->diff($hoy)->y;
        return $edad >= 18;
    }

    // Crear trabajador
    public function crear() {
        // Validaciones
        if($this->documentoExiste()) {
            throw new Exception("El número de documento ya existe en el sistema.");
        }
        
        if(!$this->validarDocumento()) {
            throw new Exception("El formato del número de documento no es válido para el tipo seleccionado.");
        }
        
        if(!$this->esMayorEdad()) {
            throw new Exception("El trabajador debe ser mayor de edad (18 años o más).");
        }

        $query = "INSERT INTO " . $this->table_name . " 
                SET fullname=:fullname, paternal_surname=:paternal_surname, 
                maternal_surname=:maternal_surname, type_document=:type_document, 
                number_document=:number_document, gender=:gender, 
                date_birth=:date_birth, id_department=:id_department, 
                id_province=:id_province, id_district=:id_district, address_home=:address_home";

        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->fullname = htmlspecialchars(strip_tags($this->fullname));
        $this->paternal_surname = htmlspecialchars(strip_tags($this->paternal_surname));
        $this->maternal_surname = htmlspecialchars(strip_tags($this->maternal_surname));
        $this->number_document = htmlspecialchars(strip_tags($this->number_document));
        $this->address_home = htmlspecialchars(strip_tags($this->address_home));

        // Bind parameters
        $stmt->bindParam(":fullname", $this->fullname);
        $stmt->bindParam(":paternal_surname", $this->paternal_surname);
        $stmt->bindParam(":maternal_surname", $this->maternal_surname);
        $stmt->bindParam(":type_document", $this->type_document);
        $stmt->bindParam(":number_document", $this->number_document);
        $stmt->bindParam(":gender", $this->gender);
        $stmt->bindParam(":date_birth", $this->date_birth);
        $stmt->bindParam(":id_department", $this->id_department);
        $stmt->bindParam(":id_province", $this->id_province);
        $stmt->bindParam(":id_district", $this->id_district);
        $stmt->bindParam(":address_home", $this->address_home);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Leer todos los trabajadores
    public function leer() {
        $query = "SELECT t.*, d.name AS department, p.name AS province, dis.name AS district  
                  FROM " . $this->table_name . " t
                  LEFT JOIN department d ON t.id_department = d.id
                  LEFT JOIN province p ON t.id_province = p.id
                  LEFT JOIN district dis ON t.id_district = dis.id
                  ORDER BY t.id ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Leer un solo trabajador
    public function leerUno() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->fullname = $row['fullname'];
            $this->paternal_surname = $row['paternal_surname'];
            $this->maternal_surname = $row['maternal_surname'];
            $this->type_document = $row['type_document'];
            $this->number_document = $row['number_document'];
            $this->gender = $row['gender'];
            $this->date_birth = $row['date_birth'];
            $this->id_department = $row['id_department'];
            $this->id_province = $row['id_province'];
            $this->id_district = $row['id_district'];
            $this->address_home = $row['address_home'];
            return true;
        }
        return false;
    }

    // Actualizar trabajador
    public function actualizar() {
        // Validaciones
        if($this->documentoExiste()) {
            throw new Exception("El número de documento ya existe en el sistema.");
        }
        
        if(!$this->validarDocumento()) {
            throw new Exception("El formato del número de documento no es válido para el tipo seleccionado.");
        }
        
        if(!$this->esMayorEdad()) {
            throw new Exception("El trabajador debe ser mayor de edad (18 años o más).");
        }

        $query = "UPDATE " . $this->table_name . " 
                SET fullname=:fullname, paternal_surname=:paternal_surname, 
                maternal_surname=:maternal_surname, type_document=:type_document, 
                number_document=:number_document, gender=:gender, 
                date_birth=:date_birth, id_department=:id_department, 
                id_province=:id_province, id_district=:id_district, address_home=:address_home
                WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->fullname = htmlspecialchars(strip_tags($this->fullname));
        $this->paternal_surname = htmlspecialchars(strip_tags($this->paternal_surname));
        $this->maternal_surname = htmlspecialchars(strip_tags($this->maternal_surname));
        $this->number_document = htmlspecialchars(strip_tags($this->number_document));
        $this->address_home = htmlspecialchars(strip_tags($this->address_home));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind parameters
        $stmt->bindParam(":fullname", $this->fullname);
        $stmt->bindParam(":paternal_surname", $this->paternal_surname);
        $stmt->bindParam(":maternal_surname", $this->maternal_surname);
        $stmt->bindParam(":type_document", $this->type_document);
        $stmt->bindParam(":number_document", $this->number_document);
        $stmt->bindParam(":gender", $this->gender);
        $stmt->bindParam(":date_birth", $this->date_birth);
        $stmt->bindParam(":id_department", $this->id_department);
        $stmt->bindParam(":id_province", $this->id_province);
        $stmt->bindParam(":id_district", $this->id_district);
        $stmt->bindParam(":address_home", $this->address_home);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Eliminar trabajador
    public function eliminar() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Obtener departamentos
    public function obtenerDepartamentos() {
        $query = "SELECT * FROM department ORDER BY name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Obtener provincias por departamento
    public function obtenerProvincias($id_department) {
        $query = "SELECT * FROM province WHERE id_department = :id_department ORDER BY name";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_department", $id_department);
        $stmt->execute();
        return $stmt;
    }

    // Obtener distritos por provincia
    public function obtenerDistritos($id_province) {
        $query = "SELECT * FROM district WHERE id_province = :id_province ORDER BY name";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_province", $id_province);
        $stmt->execute();
        return $stmt;
    }
}
?>