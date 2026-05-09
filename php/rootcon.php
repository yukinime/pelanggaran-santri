<?php
class con {
    function login($con, $username, $password){
        // Cek admin
        $sql = mysqli_fetch_array(mysqli_query($con,"SELECT * FROM admin WHERE username='$username' AND password='$password'"));
        if($sql != NULL){
            session_start(); $_SESSION['c_admin'] = $sql['c_admin'];
            header('location:../admin/');
            exit;
        }

        // Cek guru
        $sql = mysqli_fetch_array(mysqli_query($con,"SELECT * FROM guru WHERE username='$username' AND password='$password'"));
        if($sql != NULL){
            session_start(); $_SESSION['c_guru'] = $sql['c_guru'];
            header('location:../guru/');
            exit;
        }

        // Cek orangtua
        $sql = mysqli_fetch_array(mysqli_query($con,"SELECT * FROM orangtua WHERE username='$username' AND password='$password'"));
        if($sql != NULL){
            session_start(); $_SESSION['c_orangtua'] = $sql['c_orangtua'];
            header('location:../walimurid/');
            exit;
        }

        // Jika tidak ada yang cocok
        session_start(); $_SESSION['pesan']="gagal";
        header('location:../login');
        exit;
    }

    function logout(){
        session_start();
        unset($_SESSION['c_admin'], $_SESSION['c_guru'], $_SESSION['c_orangtua'], $_SESSION['pesan']);
        session_destroy();
        header('location:../login');
        exit;
    }
}
