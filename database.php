<?php

function connectToDatabase(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $database = new mysqli('127.0.0.1', 'root', '', 'portfolio_db', 3307);
    $database->set_charset('utf8mb4');

    return $database;
}
