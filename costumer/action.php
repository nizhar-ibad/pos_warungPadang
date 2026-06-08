<?php

include '../connection.php';
if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];
    if ($aksi == 'insertProdukToKeranjang') {
        $id_user = $_GET['id_user'];
        $id_produk = $_GET['id_produk'];
        insertProdukToKeranjang($conn, $id_user, $id_produk);
    } else if ($aksi == 'deleteDataKeranjang') {
        $id_user = $_GET['id_user'];
        $id_produk = $_GET['id_produk'];
        deleteDataKeranjang($conn, $id_user, $id_produk);
    } else if ($aksi == 'deleteAllDataKeranjang') {  
        $id_user = $_GET['id_user'];
        deleteAllDataKeranjang($conn, $id_user);
    }else if($aksi == 'checkOut'){
        $id_user = $_GET['id_user'];
        checkOut($conn, $id_user);
    }
}








function readProduk($conn)
{
    $query = "select produk.id, produk.nama, produk.harga,produk.deskripsi,produk.image, produk.stok, category.nama as nama_category from produk join category on produk.id_category = category.id";
    $result = $conn->execute_query($query);
    return $result;
}

function showDataCategory($conn)
{
    $query = 'select * from category';
    $result = $conn->execute_query($query);
    return $result;
}
function insertProdukToKeranjang($conn, $id_user, $id_produk)
{
    $query = "insert into keranjang (id_user,id_produk) values ('$id_user','$id_produk')";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal inser";
    }
}
function showDataKeranjang($conn, $id_user)
{
    $query = "select keranjang.id_produk, produk.nama AS nama_produk, produk.harga, produk.image, COUNT(*) AS qty
              FROM keranjang
              JOIN produk ON keranjang.id_produk = produk.id
              WHERE keranjang.id_user = '$id_user'
              GROUP BY keranjang.id_produk, produk.nama, produk.harga, produk.image";;
    $result = $conn->execute_query($query);
    return $result;
}


function deleteDataKeranjang($conn, $id_user, $id_produk)
{
    $query = "delete from keranjang where id_user='$id_user' and id_produk='$id_produk' limit 1";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal delete";
    }
}
function deleteAllDataKeranjang($conn, $id_user)
{
    $query = "delete from keranjang where id_user='$id_user'";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal delete";
    }
}
function showTotalKeranjang($conn, $id_user)
{
    $query = "select SUM(produk.harga) AS total FROM keranjang JOIN produk ON keranjang.id_produk = produk.id WHERE keranjang.id_user = '$id_user'";
    $result = $conn->execute_query($query);
    return $result->fetch_assoc();
}
function checkOut($conn, $id_user){
    $resultCekKeranjang = showDataKeranjang($conn, $id_user);

    if($resultCekKeranjang->num_rows > 0){
        // create to table transaction
        $total_pembelian = showTotalKeranjang($conn, $id_user);
        $tgl_pembelian = date('Y-m-d H:i:s');
        $queryInsertTransaction = "insert into transaksi (id_user, total_pembelian, tgl_transaksi) values ('$id_user', '$total_pembelian[total]', '$tgl_pembelian')";
        $resultInsertTransaction = $conn->execute_query($queryInsertTransaction);

        if($resultInsertTransaction){
            $id_transaksi = $conn->insert_id;

            // create to table transaction detail
            while($rowCart = $resultCekKeranjang->fetch_assoc()){
                $id_produk = $rowCart['id_produk'];
                $jumlah = $rowCart['qty'];
                $total_jumlah = $rowCart['harga'] * $jumlah;
                $queryInsertTransactionDetail = "insert into detail_tansaksi (id_transaksi, id_produk, jumlah, total_jumlah) values ('$id_transaksi', '$id_produk', '$jumlah', '$total_jumlah')";
                $resultInsertTransactionDetail = $conn->execute_query($queryInsertTransactionDetail);
            }

            // delete data cart
            deleteAllDataKeranjang($conn, $id_user);
            header('Location: index.php');
        }else{
            echo "Gagal Check Out";
        }
    }

}