<?php

header('Content-Type: application/json; charset=utf-8');

$honev = array("", "január", "február", "március", "április", "május", "június", "július", "augusztus", "szeptember", "október", "november", "december");

//include( "../../../mysql/kapcs_sql.php" );
$agy = mysqli_connect('localhost', 'root', '', 'nevnap');
if (isset($_GET['nev'])) {
    $nev = iconv("UTF-8", "ISO-8859-2", $_GET['nev']);
    $sorok  = mysqli_query($agy, "SELECT * FROM nevnap WHERE nev1='$nev' OR nev2='$nev' ");

    while ($sor = mysqli_fetch_array($sorok)) {
        $nev1 = iconv("ISO-8859-2", "UTF-8", $sor['nev1']);
        $nev2 = iconv("ISO-8859-2", "UTF-8", $sor['nev2']);
        $ho   = $sor['ho'];
        $nap  = $sor['nap'];
        $nevnapok[] = array('datum' => $honev[$ho] . " " . $nap . ".", 'nevnap1' => $nev1, 'nevnap2' => $nev2);
    }

    $tomb = array('nevnap' => $nevnapok);
} else {
    if (isset($_GET['nap']))   $nap = $_GET['nap'];
    else $nap = date("m-d");
    $datum = strtotime(date("Y-") . $nap);

    if ($datum == false) {
        $tomb = array('hiba' => "Hibás bemeneti dátumformátum!");
        $json = json_encode($tomb, JSON_UNESCAPED_UNICODE);
        die($json);
    }

    $ho  = date("n", $datum);
    $nap = date("j", $datum);

    $sor  = mysqli_fetch_array(mysqli_query($agy, "SELECT * FROM nevnap WHERE ho='$ho' AND nap='$nap' "));
    $nev1 = iconv("ISO-8859-2", "UTF-8", $sor['nev1']);
    $nev2 = iconv("ISO-8859-2", "UTF-8", $sor['nev2']);

    $nevnapok[] = array('datum' => $honev[$ho] . " " . $nap . ".", 'nevnap1' => $nev1, 'nevnap2' => $nev2);

    $tomb = array('nevnap' => $nevnapok);
}

mysqli_close($agy);

$json = json_encode($tomb, JSON_UNESCAPED_UNICODE);

print $json;
