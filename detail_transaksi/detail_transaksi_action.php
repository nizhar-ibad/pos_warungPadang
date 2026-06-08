<?php

include '../connection.php';


if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];
    if ($aksi == 'insert') {
        $id_transaksi = $_POST['id_transaksi'];
        $id_product = $_POST['id_produk'];
        $jumlah = $_POST['jumlah'];
        $total_jumlah = $_POST['total_jumlah'];
        insertDetailTransaksi($conn, $id_transaksi, $id_product, $jumlah, $total_jumlah);
    } else if ($aksi == 'edit') {
        $id = $_GET['id'];
        $data = showDataEditDetailTransaksi($conn, $id)->fetch_assoc();
    } else if ($aksi == 'update') {
        $id = $_POST['id'];
        $id_transaksi = $_POST['id_transaksi'];
        $id_product = $_POST['id_produk'];
        $jumlah = $_POST['jumlah'];
        $total_jumlah = $_POST['total_jumlah'];
        updateDetailTransaksi($conn, $id, $id_transaksi, $id_product, $jumlah, $total_jumlah);
    } else if ($aksi == 'delete') {
        $id = $_GET['id'];
        deleteDetailTransaksi($conn, $id);
    }
}

function readDetailTransaksi($con)
{
    $query = "select detail_tansaksi.*, produk.nama as nama_produk from detail_tansaksi join produk on detail_tansaksi.id_produk = produk.id";
    $result = $con->execute_query($query);
    return $result;
}

function insertDetailTransaksi($con, $id_transaksi, $id_produk, $jumlah, $total_jumlah)
{
    $query = "insert into detail_tansaksi (id_transaksi, id_produk, jumlah, total_jumlah) values ('$id_transaksi', '$id_produk', '$jumlah', '$total_jumlah')";
    $result = $con->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Menambahkan Detail Transaksi";
    }
}

function showDataEditDetailTransaksi($con, $id)
{
    $query = "select * from detail_tansaksi where id = $id";
    $result = $con->execute_query($query);
    return $result;
}

function updateDetailTransaksi($con, $id, $id_transaksi, $id_produk, $jumlah, $total_jumlah)
{
    $query = "update detail_tansaksi set id_transaksi = '$id_transaksi', id_produk = '$id_produk', jumlah = '$jumlah', total_jumlah = '$total_jumlah' where id = $id";
    $result = $con->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Mengupdate Detail Transaksi";
    }
}

function deleteDetailTransaksi($con, $id)
{
    $query = "delete from detail_tansaksi where id = $id";
    $result = $con->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Menghapus Detail Transaksi";
    }
}

function showDataTransaksi($con)
{
    $query = "select * from transaksi";
    $result = $con->execute_query($query);
    return $result;
}

function showDataProduk($con)
{
    $query = "select * from produk";
    $result = $con->execute_query($query);
    return $result;
}