<!DOCTYPE html>
<html>
<head>
    <title>Esercizio 9</title>
</head>
<body>

    <form method="post">
        <table>
            <tr>
                <td>
                    <fieldset>
                        <legend>Dati di registrazione</legend>
                        <table>
                            <tr>
                                <td>Nome</td>
                                <td><input type="text" name="nome"></td>
                            </tr>
                            <tr>
                                <td>Cognome</td>
                                <td><input type="text" name="cognome"></td>
                            </tr>
                            <tr>
                                <td>Luogo di nascita</td>
                                <td><input type="text" name="luogo"></td>
                            </tr>
                            <tr>
                                <td>Data di nascita</td>
                                <td><input type="text" name="data"></td>
                            </tr>
                            <tr>
                                <td>Sesso</td>
                                <td>
                                    <input type="radio" name="sesso" value="Maschio"> Maschio
                                    <input type="radio" name="sesso" value="Femmina"> Femmina
                                </td>
                            </tr>
                        </table>
                    </fieldset>
                </td>

                <td>
                    <fieldset>
                        <legend>Dati di residenza</legend>
                        <table>
                            <tr>
                                <td>Indirizzo</td>
                                <td><input type="text" name="indirizzo"></td>
                            </tr>
                            <tr>
                                <td>Numero</td>
                                <td><input type="text" name="numero"></td>
                            </tr>
                            <tr>
                                <td>CAP</td>
                                <td><input type="text" name="cap"></td>
                            </tr>
                            <tr>
                                <td>Città</td>
                                <td><input type="text" name="citta"></td>
                            </tr>
                            <tr>
                                <td>Provincia</td>
                                <td><input type="text" name="provincia"></td>
                            </tr>
                        </table>
                    </fieldset>
                </td>
            </tr>
        </table>
        <br>
        <input type="submit" name="invia" value="Invia dati">
    </form>

    <?php
    // Tecnica postback: controlla se il pulsante è stato premuto
    if (isset($_POST['invia'])) {
        echo "<h3>Dati inseriti:</h3>";
        echo "<table border='1'>";
        echo "<tr><td><b>Nome:</b></td><td>" . $_POST['nome'] . "</td></tr>";
        echo "<tr><td><b>Cognome:</b></td><td>" . $_POST['cognome'] . "</td></tr>";
        echo "<tr><td><b>Luogo di nascita:</b></td><td>" . $_POST['luogo'] . "</td></tr>";
        echo "<tr><td><b>Data di nascita:</b></td><td>" . $_POST['data'] . "</td></tr>";
        echo "<tr><td><b>Sesso:</b></td><td>" . ($_POST['sesso'] ?? '') . "</td></tr>";
        echo "<tr><td><b>Indirizzo:</b></td><td>" . $_POST['indirizzo'] . "</td></tr>";
        echo "<tr><td><b>Numero:</b></td><td>" . $_POST['numero'] . "</td></tr>";
        echo "<tr><td><b>CAP:</b></td><td>" . $_POST['cap'] . "</td></tr>";
        echo "<tr><td><b>Città:</b></td><td>" . $_POST['citta'] . "</td></tr>";
        echo "<tr><td><b>Provincia:</b></td><td>" . $_POST['provincia'] . "</td></tr>";
        echo "</table>";
    }
    ?>

</body>
</html>