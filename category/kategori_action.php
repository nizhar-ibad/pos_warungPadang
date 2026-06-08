<?php

include '../connection.php';


if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];
    if ($aksi == 'insert') {
        $nama = $_POST['nama_kategori'];
        insertCategory($conn, $nama);
    } else if ($aksi == 'edit') {
        $id = $_GET['id'];
        $data = showDataEditCategory($conn, $id)->fetch_assoc();
    } else if ($aksi == 'update') {
        $id = $_POST['id'];
        $nama = $_POST['nama_kategori'];
        updateCategory($conn, $id, $nama);
    } else if ($aksi == 'delete') {
        $id = $_GET['id'];
        deleteCategory($conn, $id);
    }
}

function readCategory($conn)
{
    $query = "select * from category";
    $result = $conn->execute_query($query);
    return $result;
}

function insertCategory($conn, $nama)
{
    $query = "insert into category (nama) values ('$nama')";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Menambahkan Category";
    }
}

function showDataEditCategory($conn, $id)
{
    $query = "select * from category where id = $id";
    $result = $conn->execute_query($query);
    return $result;
}

function updateCategory($conn, $id, $nama)
{
    $query = "update category set nama = '$nama' where id = $id";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Mengupdate Category";
    }
}

function deleteCategory($conn, $id)
{
    $query = "delete from category where id = $id";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Menghapus Role";
    }
}