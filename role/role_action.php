<?php

include '../connection.php';
if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];

    if ($aksi == 'insert') {
        $nama = $_POST['nama_role'];
        insertRole($conn, $nama);
    } else if ($aksi == 'edit') {
        
    }  else if ($aksi == 'update') {
        
    }  else if ($aksi == 'delete') {
       deleterole($conn, $_GET['id']);
    }
}

function readrole($conn)
{
    $query = "SELECT * FROM role";
    $result = $conn->execute_query($query);
    return $result;
}


function insertRole($conn, $nama)
{
    $query = "insert into role (nama) values ('$nama')";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Data gagal diinsert";
    }
}
function showDataEditrole($conn, $id)
{
    $query = "select * from role where id='$id'";
    $result = $conn->execute_query($query);
    return $result->fetch_assoc();
}
function updaterole($conn,$nama) {
    $conn->execute_query("
        UPDATE role SET
            nama=$nama;
    ");
    header("Location: index.php");
}
function deleterole($conn, $id)
{
    $query = "delete from role where id ='$id'";
    $result = $conn->execute_query($query);
    if ($result) {
        header("Location: index.php");
    } else {
        echo "One click. Total silence";
    }
}
