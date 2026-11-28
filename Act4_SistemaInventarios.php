<?php

// INTERFAZ
interface Inventariable {
    public function actualizarCantidad($cantidad);
    public function calcularValorInventario();
}

// CLASE ABSTRACTA
abstract class Producto implements Inventariable {
    protected $codigo;
    protected $nombre;
    protected $precio;
    protected $cantidad;

    public function __construct($codigo, $nombre, $precio, $cantidad) {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->cantidad = $cantidad;
    }

    public function getCodigo() {
        return $this->codigo;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getPrecio() {
        return $this->precio;
    }

    public function getCantidad() {
        return $this->cantidad;
    }

    public function actualizarCantidad($cantidad) {
        $this->cantidad = $cantidad;
    }

    public function calcularValorInventario() {
        return $this->precio * $this->cantidad;
    }

    abstract public function obtenerTipo();
    abstract public function obtenerDetallesEspecificos();

    public function mostrarInformacion() {
        return [
            "codigo" => $this->codigo,
            "nombre" => $this->nombre,
            "precio" => $this->precio,
            "cantidad" => $this->cantidad,
            "tipo" => $this->obtenerTipo(),
            "detalles" => $this->obtenerDetallesEspecificos(),
            "valor" => $this->calcularValorInventario()
        ];
    }
}

// CLASE HIJA: ELECTRONICO
class Electronico extends Producto {
    private $garantia;

    public function __construct($codigo, $nombre, $precio, $cantidad, $garantia) {
        parent::__construct($codigo, $nombre, $precio, $cantidad);
        $this->garantia = $garantia;
    }

    public function obtenerTipo() {
        return "Electrónico";
    }

    public function obtenerDetallesEspecificos() {
        return "Garantía: " . $this->garantia;
    }
}

// CLASE HIJA: ALIMENTO
class Alimento extends Producto {
    private $fechaCaducidad;

    public function __construct($codigo, $nombre, $precio, $cantidad, $fechaCaducidad) {
        parent::__construct($codigo, $nombre, $precio, $cantidad);
        $this->fechaCaducidad = $fechaCaducidad;
    }

    public function obtenerTipo() {
        return "Alimento";
    }

    public function obtenerDetallesEspecificos() {
        return "Fecha de caducidad: " . $this->fechaCaducidad;
    }
}

// CLASE HIJA: ROPA
class Ropa extends Producto {
    private $talla;

    public function __construct($codigo, $nombre, $precio, $cantidad, $talla) {
        parent::__construct($codigo, $nombre, $precio, $cantidad);
        $this->talla = $talla;
    }

    public function obtenerTipo() {
        return "Ropa";
    }

    public function obtenerDetallesEspecificos() {
        return "Talla: " . $this->talla;
    }
}

// CLASE INVENTARIO
class Inventario {
    private $productos = [];

    public function agregarProducto(Producto $producto) {
        $this->productos[] = $producto;
    }

    public function obtenerProductos() {
        return $this->productos;
    }

    public function calcularTotal() {
        $total = 0;

        foreach ($this->productos as $producto) {
            $total += $producto->calcularValorInventario();
        }

        return $total;
    }

    public function actualizarProducto($codigo, $nuevaCantidad) {
        foreach ($this->productos as $producto) {
            if ($producto->getCodigo() == $codigo) {
                $producto->actualizarCantidad($nuevaCantidad);
                return true;
            }
        }

        return false;
    }
}

// FUNCIÓN PARA MOSTRAR TEXTO SEGURO
function escapar($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// CREACIÓN DEL INVENTARIO
$inventario = new Inventario();

// CREACIÓN DE PRODUCTOS
$laptop = new Electronico("E001", "Laptop", 12500, 5, "2 años");
$leche = new Alimento("A001", "Leche", 28, 30, "2027-01-15");
$playera = new Ropa("R001", "Playera", 250, 15, "Mediana");

// AGREGAR PRODUCTOS
$inventario->agregarProducto($laptop);
$inventario->agregarProducto($leche);
$inventario->agregarProducto($playera);

// ACTUALIZAR CANTIDAD
$inventario->actualizarProducto("E001", 6);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Inventarios</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f8;
            margin: 0;
            padding: 25px;
        }

        .contenedor {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0002;
        }

        h1, h2 {
            color: #263b5e;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #263b5e;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f4f8;
        }

        .total {
            margin-top: 20px;
            padding: 15px;
            background: #e4f3e8;
            border-radius: 8px;
            font-size: 20px;
            font-weight: bold;
        }

        .conceptos {
            margin-top: 25px;
            padding: 15px;
            background: #eef2fa;
            border-radius: 8px;
        }
    </style>
</head>

<body>
<div class="contenedor">

    <h1>Sistema de Gestión de Inventarios</h1>
    <p>Proyecto desarrollado con programación orientada a objetos en PHP.</p>

    <h2>Lista de productos</h2>

    <table>
        <tr>
            <th>Código</th>
            <th>Nombre</th>
            <th>Tipo</th>
            <th>Detalles</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Valor total</th>
        </tr>

        <?php foreach ($inventario->obtenerProductos() as $producto): ?>
            <?php $info = $producto->mostrarInformacion(); ?>

            <tr>
                <td><?php echo escapar($info["codigo"]); ?></td>
                <td><?php echo escapar($info["nombre"]); ?></td>
                <td><?php echo escapar($info["tipo"]); ?></td>
                <td><?php echo escapar($info["detalles"]); ?></td>
                <td>$<?php echo number_format($info["precio"], 2); ?></td>
                <td><?php echo escapar($info["cantidad"]); ?></td>
                <td>$<?php echo number_format($info["valor"], 2); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="total">
        Valor total del inventario:
        $<?php echo number_format($inventario->calcularTotal(), 2); ?>
    </div>

    <div class="conceptos">
        <h2>Conceptos de programación orientada a objetos</h2>

        <p><strong>Abstracción:</strong> La clase Producto establece las características generales de los productos.</p>

        <p><strong>Herencia:</strong> Las clases Electronico, Alimento y Ropa heredan de Producto.</p>

        <p><strong>Polimorfismo:</strong> Cada clase hija implementa sus propios métodos para mostrar su tipo y detalles.</p>

        <p><strong>Interfaz:</strong> Inventariable establece los métodos que deben implementar los productos.</p>
    </div>

</div>
</body>
</html>
