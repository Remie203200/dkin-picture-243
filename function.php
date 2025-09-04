<?php
session_start();
include('./config/config.php');

function verification_user($email, $password)
{
    try {

        $connexion = $GLOBALS['connexion'];
        $sql = "SELECT*FROM admin WhERE adresse_mail=? AND password=?";
        $sql = $connexion->prepare($sql);
        $sql->execute([$email, $password]);

        //nous recuperons toute la ligne de notre requette dans la variable user.
        $user = $sql->fetch();

        if ($user) {
            $_SESSION['admin_id'] = $user['admin_id'];
            $_SESSION['adresse_mail'] = $user['adresse_mail'];

            return true;
        }
    } catch (Exception $exception) {
        echo $exception;
        return false;
    }
}


//verification de la session de l'utilisateur

function verification_session()
{

    if (!isset($_SESSION['admin_id']) && !isset($_SESSION['adresse_mail'])) {
        header('Location: login.php');
    }

    function count_in_table($table)
    {
        try {
            $connexion = $GLOBALS['connexion'];
            $sql = "SELECT COUNT(*) from " . $table;
            $sql = $connexion->prepare($sql);
            $sql->execute();
            $nbre = $sql->fetch();
            return $nbre;
   
        } catch (Exception $exception) {
            echo  $exception;
            return null;
        }
    }
}

function insert_in_table($table, $cols = [], $vals = [])
{

    $number_of_cols = count($cols);
    if (!($number_of_cols >= 1)) {
        return;
    }

    $number_of_vals = count($vals);
    if (!($number_of_vals >= 1)) {
        return;
    }

    if (!($number_of_vals == $number_of_cols)) {
        return;
    }

    $sql_part_col = "INSERT INTO " . $table . " ( ";
    $sql_part_val = "VALUES ( ";

    foreach ($cols as $column) {
        $sql_part_col .= $column . ",";
        $sql_part_val .= "?,";
    }

    // remove last extra comas and append closing parentheses
    $sql_part_col = substr_replace($sql_part_col, "", strlen($sql_part_col) - 1) . ")";
    $sql_part_val = substr_replace($sql_part_val, "", strlen($sql_part_val) - 1) . ")";

    $sql_syntax = $sql_part_col . " " . $sql_part_val;

    //echo $sql_syntax ;
    //return;

    // execute the generated sql;
    $conn = $GLOBALS['connexion'];
    $sql = $conn->prepare($sql_syntax);
    $sql->execute($vals);
    $count = $sql->rowCount();

    // Return result of execution
    if ($count > 0) {
        return true;
    } else {
        return false;
    }
}

function recuperer_evenements(){
    try {
        $connexion = $GLOBALS['connexion'];
        $sql = "SELECT * FROM evenement";
        $sql = $connexion->prepare($sql);
        $sql->execute();
        $resultats = $sql->fetchall();
        return $resultats ;
    } catch (Exception $exception) {
        echo $exception;
        return;
    }
}

function recuperer_clients(){
    try {
        $connexion = $GLOBALS['connexion'];
        $sql = "SELECT * FROM client";
        $sql = $connexion->prepare($sql);
        $sql->execute();
        $resultats = $sql->fetchall();
        return $resultats ;
    } catch (Exception $exception) {
        echo $exception;
        return null;
    }
}