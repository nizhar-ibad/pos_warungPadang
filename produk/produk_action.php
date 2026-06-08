<?php

include '../connection.php';


if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];
    if ($aksi == 'insert') {
        $nama = $_POST['nama_produk'];
        $harga = $_POST['harga'];
        $deskripsi = $_POST['deskripsi'];
        $stok = $_POST['stok'];
        $category = $_POST['id_category'];
        $image = $_FILES['image'];
        if ($image) {

            $targetFolder = "image_produk/";
            $filename = basename($image['name']);
            $targetFileFolder = $targetFolder . $filename;

            if (move_uploaded_file($image['tmp_name'], $targetFileFolder)) {
                echo $filename;
            } else {
                echo "image gagal diupload";
            }

            insertProduk($conn, $nama, $harga, $deskripsi, $stok, $category, $filename);
        } else {
            insertProduk($conn, $nama, $harga, $deskripsi, $stok, $category, '');
        }
    } else if ($aksi == 'edit') {
        $id = $_GET['id'];
        $data = showDataEditProduk($conn, $id)->fetch_assoc();
    } else if ($aksi == 'update') {
        $id = $_POST['id'];
        $nama = $_POST['nama_produk'];
        $harga = $_POST['harga'];
        $deskripsi = $_POST['deskripsi'];
        $stock = $_POST['stok'];
        $category = $_POST['id_category'];
        $image = $_FILES['image'];

        if ($image) {

            $targetFolder = "image_produk/";
            $filename = basename($image['name']);
            $targetFileFolder = $targetFolder . $filename;

            if (move_uploaded_file($image['tmp_name'], $targetFileFolder)) {
                echo $filename;
            } else {
                echo "image gagal diupload";
            }

            updateProduk($conn, $id, $nama, $harga, $deskripsi, $stock, $category, $filename);
        } else {
            updateProduk($conn, $id, $nama, $harga, $deskripsi, $stock, $category, '');
        }
    } else if ($aksi == 'delete') {
        $id = $_GET['id'];
        deleteProduk($conn, $id);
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


function insertProduk($conn, $nama, $harga, $deskripsi, $stok, $category, $image)
{
    $query = "insert into produk (nama,harga,deskripsi,stok,id_category,image) values ('$nama','$harga', '$deskripsi', '$stok', '$category','$image')";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Menambahkan produk";
    }
}

function showDataEditProduk($conn, $id)
{
    $query = "select * from produk where id = $id";
    $result = $conn->execute_query($query);
    return $result;
}

function updateProduk($conn, $id, $nama, $harga, $deskripsi, $stok, $category, $image)
{
    $query = '';
    if ($image == '') {
        $query = "update produk set nama = '$nama', harga = '$harga', deskripsi = '$deskripsi', stok = '$stok', id_category = '$category' where id = $id";
    } else {
        $query = "update produk set nama = '$nama', harga = '$harga', deskripsi = '$deskripsi', stok = '$stok', image = '$image', id_category = '$category' where id = $id";
    }

    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Mengupdate data";
    }
}
function deleteProduk($conn, $id)
{

    $query = "delete from produk where id = $id";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Menghapus Role";
    }
}
