# Juego de Memoria — PHP MVC

Juego de cartas de memoria (Memory/Concentration) con tablero de 4×4, contador de movimientos y temporizador.

## Características

- Tablero de 4×4 con 8 pares de cartas
- Contador de movimientos e intentos
- Temporizador en vivo
- Animación de volteo de cartas
- Pantalla de victoria con estadísticas de la partida
- Niveles de dificultad (4×4, 4×6)

## Stack

- PHP 8.x (sin frameworks)
- Arquitectura MVC
- Bootstrap 5.3 + Bootstrap Icons (CDN)
- JavaScript (lógica del juego en el cliente)

---

## Requisitos

### PHP 8.x

#### Windows
1. Descarga [XAMPP](https://www.apachefriends.org/) o [PHP standalone](https://windows.php.net/download/)
2. Con XAMPP: inicia el panel de control y activa Apache
3. Con PHP standalone: agrégalo al `PATH` del sistema

#### Linux (Ubuntu/Debian)
```bash
sudo apt update
sudo apt install php8.3 -y
php --version
```

#### macOS
```bash
brew install php
php --version
```

---

## Instalación y ejecución

```bash
# 1. Clona el repositorio
git clone https://github.com/juli366/php-mvc-juego-memoria.git
cd php-mvc-juego-memoria

# 2. Inicia el servidor de desarrollo
php -S localhost:8008

# 3. Abre en el navegador
# http://localhost:8008
```

> **Nota:** Esta aplicación no requiere base de datos.

## Estructura del proyecto

```
php-mvc-juego-memoria/
├── index.php                  # Front controller / router
├── controllers/
│   └── MemoriaController.php
├── models/
│   └── MemoriaModel.php
└── views/
    ├── layout/
    │   ├── header.php
    │   └── footer.php
    └── memoria/
        └── index.php
```
