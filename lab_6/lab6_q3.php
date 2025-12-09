<!DOCTYPE html>
<html>
<head>
    <title>Lab 6 Q3</title>
</head>
<body>

<?php
function calculateArea($width, $height) {
    return $width * $height;
}

$w = 10; 
$h = 5;

$area = calculateArea($w, $h);

echo "<h3>Area of Rectangle</h3>";
echo "Width: $w<br>";
echo "Height: $h<br>";
echo "Area: $area";
?>

</body>
</html>
