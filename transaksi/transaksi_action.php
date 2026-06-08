<?php

include '../connection.php';


if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];
    if ($aksi == 'insert') {
        $id_user = $_POST['id_user'];
        $total_pembelian = $_POST['total_pembelian'];
        $tgl_transaksi= $_POST['tgl_transaksi'];        
        insertTransaksi($conn,$id_user,$total_pembelian,$tgl_transaksi);
    } else if ($aksi == 'edit') {
        $id = $_GET['id'];
        $data = showDataEditTransaksi($conn, $id)->fetch_assoc();
    } else if ($aksi == 'update') {
        $id = $_POST['id'];
        $id_user= $_POST['id_user'];
        $total_pembelian = $_POST['total_pembelian'];
        $tgl_transaksi = $_POST['tgl_transaksi'];
        updateTransaksi($conn, $id, $id_user, $total_pembelian, $tgl_transaksi);
    } else if ($aksi == 'delete') {
        $id = $_GET['id'];
        deleteTransaksi($conn, $id);
    }
}

function readTransaksi($conn)
{
    $query = "select transaksi.*,user.nama as nama_user from transaksi join user on transaksi.id_user = user.id";
    $result = $conn->execute_query($query);
    return $result;
}

function insertTransaksi($conn,$id_user, $total_pembelian, $tgl_transaksi )
{
    $query = "insert into transaksi(id_user, total_pembelian, tgl_transaksi) values ($id_user, $total_pembelian, $tgl_transaksi)";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Menambahkan transaksi";
    }
}

function showDataEditTransaksi($conn, $id)
{
    $query = "select * from transaksi where id = $id";
    $result = $conn->execute_query($query);
    return $result;
}

function updateTransaksi($conn, $id, $id_user, $total_pembelian, $tgl_transaksi)
{
    $query = "update transaksi set id_user = '$id_user',total_pembelian = '$total_pembelian', tgl_transaksi = '$tgl_transaksi' where id = $id";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Mengupdate Category";
    }
}

function deleteTransaksi($conn, $id)
{
    $query = "delete from transaksi where id = $id";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Menghapus transaksi";
    }
}
function showDataUser($conn){
  $query = "select * from user ";
  $result = $conn->execute_query($query);
  return $result;
}