<?php
require_once __DIR__ . '/../model/Estudiante.php';

class EstudianteController {

    public function mostrar($id) {
        $estudiante = Estudiante::obtenerPorId($id);

        if ($estudiante) {
            include __DIR__ . '/../view/estudiantes/perfil.php';
        } else {
            echo "<h2>Estudiante no encontrado</h2>";
        }
    }
}
?>
