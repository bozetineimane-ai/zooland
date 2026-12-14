<?php
require_once(__DIR__ . "/../myparam.inc.php");

function db_connect()
{
    $conn = oci_connect(MYUSER, MYPASS, MYHOST, 'AL32UTF8');

    if (!$conn) {
        $e = oci_error();
        die("Erreur connexion Oracle : " . htmlentities($e['message']));
    }

    return $conn;
}
?>
