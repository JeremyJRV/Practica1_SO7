<html>
<head>
    <title>
        Ejemplo de variable
    </title>
</head>
<body>
    <h1>Ejemplo de funciones para variables</h1>
    Primer ejemplo de codigo PHP wmbedido dentro de HTML<br>
    <?php
    $ed = 42; 
    $nom = "Juan";
    if (is_integer($ed) && is_string($nom))
        print("$nom tiene $ed")
    ?>
</body>
</html>