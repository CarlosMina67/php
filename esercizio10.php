<!DOCTYPE html>
<head>

    <title>Esercizio 10</title>
</head>
<body>
    <form method = "post">
        Seleziona il Sistema Operativo che preferisci <br>
        <select name="so" size ="8">
            <option value="Windows XP">Windows XP </option>
            <option value="Windows 7">Windows 7 </option>
            <option value="Windows 8">Windows 8 </option>
            <option value="Linux Ubuntu">Linux Ubuntu </option>
            <option value="Windows Fedora">Windows Fedora </option>
            <option value="MAC OS">MAC OS </option>
            <option value="altro...">Altro... </option>
        </select>
        <br><br>
        <input type="reset" value="Cancella">
        <br>
        <input type="submit" name="invia" value="Invia la scelta">

    </form>

    <?php
    if (isset($_POST['invia'])){
        echo "<p> Hai selezionato: <b>" . ($_POST['so'] ?? 'Nessuna scelta') . "</b></p>";

    }
    ?>

</body>
</html>