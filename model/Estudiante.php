<?php
class Estudiante {
    public $id;
    public $nombre;
    public $email;
    public $carrera;

    public function __construct($id, $nombre, $email, $carrera) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->carrera = $carrera;
    }

    public static function obtenerPorId($id) {
        $estudiantes = [
            1 => new Estudiante(1, "Juan Perez", "juan@uni.edu", "Ingenieria de sistemas"),
            2=> new Estudiante(2, "Pedro Perez","pedro@uni.edu","Ingenieria de sistemas"),
        ]; 

        return $estudiantes[$id] ?? null;
    }
}
?>
