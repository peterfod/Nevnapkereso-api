<!DOCTYPE html>
<html lang="hu">

<head>
    <!-- <meta http-equiv="Content-Type" content="application/json; charset=utf-8"> -->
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

    // $sql = "SELECT * FROM nevnap";
    // $result = mysqli_query($conn, $sql);
    // while ($row = mysqli_fetch_assoc($result)) {
    //     echo "$row[nev1]<br>";
    // }

    //  http://localhost/apinevnap/?ho=6&nap=29
    //  http://localhost/apinevnap/?nev=Pál


    if ($_GET['nev'] != "") {
        $sql = "SELECT * FROM nevnap WHERE nev1 = '$_GET[nev]' OR nev2 = '$_GET[nev]'";
        $result = mysqli_query($conn, $sql);
        $rowcount = mysqli_num_rows($result);

        $obj = new stdClass;
        while ($row = mysqli_fetch_assoc($result)) {
            $tomb[] = array(

                'datum'        => $row['ho'] . '.' . $row['nap'],
                'nevnap1'      => $row['nev1'],
                'nevnap2'      => $row['nev2']
            );
        };
        $obj->nevnap = $tomb;
    } else {
        $sql = "SELECT * FROM nevnap WHERE ho = '$_GET[ho]' AND nap = '$_GET[nap]'";
        $result = mysqli_query($conn, $sql);
        $rowcount = mysqli_num_rows($result);

        $obj = new stdClass;
        if ($rowcount != 0) {
            $row = mysqli_fetch_assoc($result);
            $obj->nevnap = array(
                array(
                    'datum'        => $row['ho'] . '.' . $row['nap'],
                    'nevnap1'      => $row['nev1'],
                    'nevnap2'      => $row['nev2']
                )
            );
        } else {
            $obj = array('hiba' => "hibás dátum",  'uzenet' => "hibás dátum");
        }
    }


    echo '<h1>JSON</h1>';
    $json = json_encode($obj, JSON_UNESCAPED_UNICODE);
    print_r($json);


    echo '<h1>JSON dekódolva</h1>';
    $adatok = json_decode($json);
    echo '<pre>';
    print_r($adatok);
    echo '</pre>';

    //create json file 
    $fp = fopen('results1.json', 'w');
    fwrite($fp, $json);
    fclose($fp);
    ?>
</body>

</html>