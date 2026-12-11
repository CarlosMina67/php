<!DOCTYPE html>
<html>
<head>
    <title>Esercizio 10</title>
</head>
<body>

    <form method="post">
        Seleziona il S.O. che preferisci <br>
        <select name="so" size="8">
            <option value="Windows XP">Windows XP</option>
            <option value="Windows 7">Windows 7</option>
            <option value="Windows 8">Windows 8</option>
            <option value="Linux Ubuntu">Linux Ubuntu</option>
            <option value="Linux Fedora">Linux Fedora</option>
            <option value="MAC OS">MAC OS</option>
            <option value="Altro...">Altro...</option>
        </select>
        <br><br>
        <input type="reset" value="Cancella">
        <br>
        <input type="submit" name="invia" value="Invia la scelta">
    </form>

    <?php
    if (isset($_POST['invia'])) {
        $scelta = $_POST['so'] ?? '';

        if ($scelta == "Altro...") {
            echo "<br>";
            echo "<form method='post'>";
            echo "Altro?<br>";
            echo "<select name='so_altro' size='4'>";
            echo "<option value='Windows 9'>Windows 9</option>";
            echo "<option value='Linux Gentoo'>Linux Gentoo</option>";
            echo "<option value='Linux Red Hat'>Linux Red Hat</option>";
            echo "<option value='Solaris'>Solaris</option>";
            echo "</select> ";
            echo "<input type='reset' value='Cancella'> ";
            echo "<input type='submit' name='invia_altro' value='Invia la scelta'>";
            echo "</form>";
        } else {
            echo "<p>Hai selezionato: <b>" . ($scelta ?: 'Nessuna scelta') . "</b></p>";
        }
    }

    if (isset($_POST['invia_altro'])) {
        echo "<p>Hai selezionato: <b>" . ($_POST['so_altro'] ?? 'Nessuna scelta') . "</b></p>";
    }
    ?>

</body>
</html>