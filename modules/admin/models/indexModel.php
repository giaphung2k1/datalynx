<?php

function checkAccount($username)
{
    global $conn;
    $sql = "SELECT * FROM `users` WHERE `username` = '$username'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        return true;
    } else {
        return false;
    }
}

function updatePassword($username, $password)
{
    global $conn;
    $sql = "UPDATE `users` SET `password` = '$password' WHERE `username` = '$username'";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        return true;
    } else {
        return false;
    }
}

function getPassword($username)
{
    global $conn;
    $sql = "SELECT `password` FROM `users` WHERE `username` = '" . mysqli_real_escape_string($conn, $username) . "'";
    return db_fetch_row($sql);
}

function getDataContact($start_date = '', $end_date = '')
{
    global $conn;
    $sql = "SELECT * FROM `info_contact` WHERE 1 = 1";
    if ($start_date != '') {
        $sql .= " AND `created_at` >= '" . $start_date . " 00:00:00'";
    }
    if ($end_date != '') {
        $sql .= " AND `created_at` <= '" . $end_date . " 23:59:59'";
    }
    return db_fetch_array($sql);
}

function getDataTrialReg($start_date = '', $end_date = '')
{
    global $conn;
    $sql = "SELECT * FROM `trialreg` WHERE 1 = 1";
    if ($start_date != '') {
        $sql .= " AND `created_at` >= '" . $start_date . " 00:00:00'";
    }
    if ($end_date != '') {
        $sql .= " AND `created_at` <= '" . $end_date . " 23:59:59'";
    }
    return db_fetch_array($sql);
}

function getDataDmaas($start_date = '', $end_date = ''){
    global $conn;
    $sql = "SELECT * FROM `dmaas_qt` WHERE 1 = 1";
    if ($start_date != '') {
        $sql .= " AND `created_date` >= '" . $start_date . " 00:00:00'";
    }
    if ($end_date != '') {
        $sql .= " AND `created_date` <= '" . $end_date . " 23:59:59'";
    }
    return db_fetch_array($sql);
}

