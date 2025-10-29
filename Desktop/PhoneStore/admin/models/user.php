<?php
require_once 'connectdb.php'; // Gọi file kết nối

function checkuser($email, $password)
{
    $conn = connectdb();
    $password = md5($password); // mã hóa đúng với DB
    $sql = "SELECT * FROM tbl_nguoidung WHERE email = ? AND mat_khau = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email, $password]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['vai_tro'] : -1;
}

function getuserinfo($email, $password)
{
    $conn = connectdb();
    $password = md5($password);
    $sql = "SELECT * FROM tbl_nguoidung WHERE email = ? AND mat_khau = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email, $password]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getuserinfobyid($iduser)
{
    $conn = connectdb();
    $sql = "SELECT * FROM tbl_nguoidung WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$iduser]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_all_user($role)
{
    try {
        $conn = connectdb();
        $sql = "SELECT * FROM tbl_nguoidung WHERE vai_tro = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$role]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Lỗi: " . $e->getMessage();
        return [];
    }
}

function delete_user($iduser)
{
    try {
        $conn = connectdb();
        $sql = "DELETE FROM tbl_nguoidung WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$iduser]);
        return true;
    } catch (PDOException $e) {
        echo "Lỗi: " . $e->getMessage();
        return false;
    }
}

function updateuser($iduser, $urlavatar, $name, $email, $phonenumber, $address)
{
    try {
        $conn = connectdb();
        $sql = "UPDATE tbl_nguoidung 
                SET hinh_anh = ?, ho_ten = ?, email = ?, sodienthoai = ?, diachi = ? 
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$urlavatar, $name, $email, $phonenumber, $address, $iduser]);
        return true;
    } catch (PDOException $e) {
        echo "Lỗi: " . $e->getMessage();
        return false;
    }
}

function insertnewuser($urlavatar, $name, $email, $phonenumber, $address, $password)
{
    try {
        $conn = connectdb();
        $password = md5($password);
        $sql = "INSERT INTO tbl_nguoidung (ho_ten, diachi, email, sodienthoai, mat_khau, vai_tro, hinh_anh) 
                VALUES (?, ?, ?, ?, ?, 3, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$name, $address, $email, $phonenumber, $password, $urlavatar]);
        return true;
    } catch (PDOException $e) {
        echo "Lỗi: " . $e->getMessage();
        return false;
    }
}

function insertnewadmin($urlavatar, $name, $email, $phonenumber, $address, $password)
{
    try {
        $conn = connectdb();
        $password = md5($password);
        $sql = "INSERT INTO tbl_nguoidung (ho_ten, diachi, email, sodienthoai, mat_khau, vai_tro, hinh_anh) 
                VALUES (?, ?, ?, ?, ?, 1, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$name, $address, $email, $phonenumber, $password, $urlavatar]);
        return true;
    } catch (PDOException $e) {
        echo "Lỗi: " . $e->getMessage();
        return false;
    }
}

function updatepass($iduser, $newpass)
{
    try {
        $conn = connectdb();
        $newpass = md5($newpass);
        $sql = "UPDATE tbl_nguoidung SET mat_khau = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$newpass, $iduser]);
        return true;
    } catch (PDOException $e) {
        echo "Lỗi: " . $e->getMessage();
        return false;
    }
}
