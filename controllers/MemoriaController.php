<?php
require_once __DIR__ . '/../models/MemoriaModel.php';

class MemoriaController {
    private MemoriaModel $model;
    public function __construct() { $this->model = new MemoriaModel(); }

    public function index(): void {
        $pageTitle    = 'Juego de Memoria';
        $pageSubtitle = 'Encuentra todos los pares para ganar';
        $nivel        = $_GET['nivel'] ?? 'facil';
        $tablero      = $this->model->generarTablero($nivel);
        $niveles      = MemoriaModel::NIVELES;

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/memoria/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }
}
