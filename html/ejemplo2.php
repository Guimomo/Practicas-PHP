<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo "Mi Sitio Web"; ?></title>
    <style>
        .producto { border: 1px solid #ddd; padding: 10px; margin: 10px; }
        .precio { color: green; font-weight: bold; }
        .agotado { color: red; }
    </style>
</head>
<body>
    <?php
    // Datos estáticos
    $sitio = [
        'nombre' => 'TechStore',
        'slogan' => 'La mejor tecnología',
        'año' => 2024
    ];
    
    $productos = [
        [
            'id' => 1,
            'nombre' => 'Laptop HP',
            'precio' => 1200.00,
            'stock' => 5,
            'imagen' => 'laptop.jpg',
            'destacado' => true
        ],
        [
            'id' => 2,
            'nombre' => 'Mouse Logitech',
            'precio' => 25.50,
            'stock' => 0,
            'imagen' => 'mouse.jpg',
            'destacado' => false
        ],
        [
            'id' => 3,
            'nombre' => 'Teclado Mecánico',
            'precio' => 85.00,
            'stock' => 12,
            'imagen' => 'teclado.jpg',
            'destacado' => true
        ]
    ];
    ?>
    
    <header>
        <h1><?php echo $sitio['nombre']; ?></h1>
        <p><?php echo $sitio['slogan']; ?></p>
    </header>
    
    <main>
        <h2>Nuestros Productos</h2>
        
        <?php foreach ($productos as $producto): ?>
            <div class="producto">
                <h3><?= $producto['nombre'] ?></h3>
                
                <?php if ($producto['destacado']): ?>
                    <span style="background: gold; padding: 2px 5px;">Destacado</span>
                <?php endif; ?>
                
                <p class="precio">$<?= number_format($producto['precio'], 2) ?></p>
                
                <?php if ($producto['stock'] > 0): ?>
                    <p>Stock disponible: <?= $producto['stock'] ?> unidades</p>
                    <button>Agregar al carrito</button>
                <?php else: ?>
                    <p class="agotado">Producto agotado</p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </main>
    
    <footer>
        <p>&copy; <?= $sitio['año'] ?> <?= $sitio['nombre'] ?>. Todos los derechos reservados.</p>
    </footer>
</body>
</html>