<?php
//En este item, utilice funciones definidas por el programador.
//Funcion 1: Precio total de las ventas.
//Calculamos cuantas unidades se vendieron, y el precio por unidad.
//Devolvemos el producto de esta operacion:
function totalVentas(int $unidades, float $preciounitario)
{
    return $unidades * $preciounitario;
}
//Aqui pedimos los datos al usuario sobre las ventas:
echo "Ingrese la cantidad de unidades vendidas" . "\n";
$unidades = readline();
echo "Ingrese el precio unitario" . "\n";
$preciounitario = readline();
//------------------------------------------------------

$total = totalVentas($unidades, $preciounitario);
echo "El precio total de las ventas es: " . $total . "\n";

//Funcion 2: Descuento aplicable.
//Esta funcion calcula el descuento (15%) si se superan los 200USD en ventas.
//Partimos creando la funcion con un condicional "IF":
function descuento($total)
{
    if ($total > 200) {
        $descuento = $total * 0.15;
        $precioFinal = $total - $descuento;
        return $precioFinal;
    } else {
        return $total;
    }
}

echo "El total de las ventas con descuento es: " . descuento($total);

//Funcion 3: Impuesto aplicable del 15%:
function aplicarImpuesto($precioFinal)
{
    return $precioFinal + ($precioFinal * 0.15);
}

?>