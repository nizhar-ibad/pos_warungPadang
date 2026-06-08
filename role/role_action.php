<?php

include '../connection.php';
if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];

    if ($aksi == 'insert') {
        $nama = $_POST['nama_role'];
        insertRole($conn, $nama);
    } else if ($aksi == 'edit') {
        $id = $_GET['id'];
        $data = showDataEditRole($conn, $id)->fetch_assoc();
    }else if ($aksi == 'update') {
        $id = $_POST['id'];
        $nama = $_POST['nama_role'];
        updateRole($conn, $id, $nama);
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
    $query = "select * from role where id = $id";
    $result = $conn->execute_query($query);
    return $result;
}
function updateRole($conn, $id, $nama)
{
    $query = "update role set nama = '$nama' where id = $id";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Mengupdate Role";
    }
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
