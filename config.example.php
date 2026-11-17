<?php

if ($_SERVER['HTTP_HOST'] === 'localhost:8000') {
    $servername = "127.0.0.1";
    $username   = "root";
    $password   = "PUT_LOCAL_PASSWORD_HERE";
    $dbname     = "bridge_local";
} else {
    $servername = "localhost";
    $username   = "PUT_PRODUCTION_USERNAME_HERE";
    $password   = "PUT_PRODUCTION_PASSWORD_HERE";
    $dbname     = "PUT_PRODUCTION_DATABASE_HERE";
}
