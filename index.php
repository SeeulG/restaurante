<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Restaurante La bella airosa</title>
</head>
<body>

<h1>Restaurante “La bella airosa”</h1>
<h2>Haz tu reservación</h2>

<form action="guardar.php" method="POST">
    <table border="0">

        <tr>
            <td>Nombre:</td>
            <td><input type="text" name="nombre" required></td>
        </tr>

        <tr>
            <td>Correo electrónico:</td>
            <td><input type="email" name="correo" required></td>
        </tr>

        <tr>
            <td>Teléfono:</td>
            <td><input type="tel" name="telefono"></td>
        </tr>

        <tr>
            <td>Fecha de reserva:</td>
            <td><input type="date" name="fecha"></td>
        </tr>

        <tr>
            <td>Franja Horaria:</td>
            <td>
                <select name="horario">
                    <option>13:00 - 14:00</option>
                    <option>14:00 - 15:00</option>
                    <option>15:00 - 16:00</option>
                </select>
            </td>
        </tr>

        <tr>
            <td>Comensales (min 1, max 10):</td>
            <td><input type="number" name="comensales" min="1" max="10"></td>
        </tr>

        <tr>
            <td>Color del mantel:</td>
            <td><input type="color" name="color"></td>
        </tr>

        <tr>
            <td>Demandas especiales:</td>
            <td>
                <textarea name="demandas" rows="4" cols="30" placeholder="alergias, tronas, ..."></textarea>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <input type="submit" value="Enviar">
            </td>
        </tr>

    </table>
</form>

</body>
</html>