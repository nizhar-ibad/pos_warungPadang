<?php

include '../connection.php';


if(isset($_GET['aksi'])){
    $aksi = $_GET['aksi'];
    if($aksi == "register"){
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $no_hp = $_POST['no_hp'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        register($conn, $nama, $alamat, $no_hp, $username, $password);
    } elseif($aksi == "login"){
        $username = $_POST['username'];
        $password = $_POST['password'];
        login($conn, $username, $password);
    } elseif($aksi == "logout"){
        logout();
    }
}

function cekIdCostumer($conn){
    $query = "SELECT * FROM role WHERE nama = 'Costumer'";
    $result = $conn->execute_query($query);
    $row = $result->fetch_assoc();

    if(!$row){
        die("Role Costumer tidak ditemukan di tabel role");
    }

    return $row['id'];
}

function register($conn, $nama, $alamat, $no_hp, $username, $password){
    $id_role = cekIdCostumer($conn);
    $query = "INSERT INTO user (nama, alamat, no_hp, username, password, id_role) VALUES ('$nama', '$alamat', '$no_hp', '$username', '$password', '$id_role')";
    $result = $conn->execute_query($query);
    if($result){
        session_start();
        $_SESSION['id_user'] = $conn->insert_id;
        $_SESSION['nama'] = $nama;
        $_SESSION['role'] = 'Costumer';
        header("Location: ../costumer/index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}

function login($conn, $username, $password){
    $query = "SELECT * FROM user WHERE username='$username' AND password='$password'";
    $result = $conn->execute_query($query)->fetch_assoc();

    if($result){

        session_start();

        $_SESSION['id_user'] = $result['id'];
        $_SESSION['nama'] = $result['nama'];
        $_SESSION['role'] = $result['id_role'];

        if($result['id_role'] == 1){
            header("Location: ../produk/index.php");
            exit;
        }

        if($result['id_role'] == 2){
            header("Location: ../costumer/index.php");
            exit;
        }

        echo "Role tidak dikenali";

    } else {
        echo "Username atau password salah";
    }
}

function logout(){
    session_destroy();
    header("Location: ../autenthication/login.php");
}




?>