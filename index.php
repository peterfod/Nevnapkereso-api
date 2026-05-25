<!DOCTYPE html>
<html lang="hu">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Névnapok</title>
</head>

<body>

    <form method="get">
        <label for="ho">Hónap:</label>
        <input type="text" id="ho" name="ho" value="4"><br><br>
        <label for="nap">Nap:</label>
        <input type="text" id="nap" name="nap" value="18"><br><br>
        <label for="nev">Név:</label>
        <input type="text" id="nev" name="nev" value="Pál"><br><br>
        <input type="submit" value="Küldés">
    </form>

    <?php
    define('DB_SERVER', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'nevnap');

    $conn = mysqli_connect(DB_SERVER, DB_USER, DB_PASS, DB_NAME);

    if (!$conn) {
        exit("Connection failed: " . mysqli_connect_error());
    }

    mysqli_set_charset($conn, "utf8mb4");

    $obj = new stdClass();

    // Név alapján keresés (elsőbbsége van)
    if (isset($_GET['nev']) && $_GET['nev'] != "") {
        $nev = mysqli_real_escape_string($conn, $_GET['nev']);
        
        $sql = "SELECT * FROM nevnap WHERE nev1 = ? OR nev2 = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $nev, $nev);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        $rowcount = mysqli_num_rows($result);
        
        if ($rowcount > 0) {
            $tomb = array();
            while ($row = mysqli_fetch_assoc($result)) {
                $tomb[] = array(
                    'datum'   => $row['ho'] . '.' . $row['nap'],
                    'nevnap1' => $row['nev1'],
                    'nevnap2' => $row['nev2']
                );
            }
            $obj->nevnap = $tomb;
        } else {
            $obj = array('hiba' => 'nincs találat', 'uzenet' => "A(z) '$nev' név nem található a névnaptárban");
        }
        mysqli_stmt_close($stmt);
    }
    // Dátum alapján keresés
    elseif (isset($_GET['ho']) && isset($_GET['nap']) && $_GET['ho'] != "" && $_GET['nap'] != "") {
        $ho = (int)$_GET['ho'];
        $nap = (int)$_GET['nap'];
        
        // Dátum érvényességének ellenőrzése (1-12 hónap, 1-31 nap)
        if ($ho >= 1 && $ho <= 12 && $nap >= 1 && $nap <= 31) {
            $sql = "SELECT * FROM nevnap WHERE ho = ? AND nap = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ii", $ho, $nap);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            $rowcount = mysqli_num_rows($result);
            
            if ($rowcount > 0) {
                $row = mysqli_fetch_assoc($result);
                $obj->nevnap = array(
                    array(
                        'datum'   => $row['ho'] . '.' . $row['nap'],
                        'nevnap1' => $row['nev1'],
                        'nevnap2' => $row['nev2']
                    )
                );
            } else {
                $obj = array('hiba' => 'hibás dátum', 'uzenet' => "Nincs névnap ezen a napon: $ho.$nap");
            }
            mysqli_stmt_close($stmt);
        } else {
            $obj = array('hiba' => 'érvénytelen dátum', 'uzenet' => "A hónapnak 1-12, a napnak 1-31 között kell lennie");
        }
    }
    // Ha nincs egyik paraméter sem megadva
    else {
        $obj = array('info' => 'nincs paraméter', 'uzenet' => 'Kérlek adj meg nevet vagy dátumot!');
    }

    echo '<h1>JSON</h1>';
    $json = json_encode($obj, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    print_r($json);

    echo '<h1>JSON dekódolva</h1>';
    $adatok = json_decode($json);
    echo '<pre>';
    print_r($adatok);
    echo '</pre>';

    // JSON fájl létrehozása
    $fp = fopen('results1.json', 'w');
    fwrite($fp, $json);
    fclose($fp);
    
    mysqli_close($conn);
    ?>
</body>

</html>