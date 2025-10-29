<?php

function checkUser($email, $password) {
    $conn = connectdb();

    $email = trim($email);
    $hashedPassword = md5(trim($password));

    $sql = "SELECT * FROM tbl_nguoidung WHERE email = ? AND mat_khau = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email, $hashedPassword]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    return $user ? 1 : -1;
}



function getUserInfo($email, $password) {
    $conn = connectdb();

    $email = trim($email);
    $hashedPassword = md5(trim($password));

    $sql = "SELECT * FROM tbl_nguoidung WHERE email = ? AND mat_khau = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email, $hashedPassword]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}


function check_email_exists($email) {
    $conn = connectdb();
    $sql = "SELECT * FROM tbl_nguoidung WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return count($result) > 0;
}

function insertUser($name, $homeaddress, $phonenumber, $username, $email, $hashedPassword) {
    $conn = connectdb();
    $sql = "INSERT INTO tbl_nguoidung (ho_ten, diachi, sodienthoai, user, email, mat_khau)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$name, $homeaddress, $phonenumber, $username, $email, $hashedPassword]);
    return true;
}

function add_user($name, $email, $hashedPassword) {
    $conn = connectdb();
    $sql = "INSERT INTO tbl_nguoidung (ho_ten, diachi, sodienthoai, email, mat_khau)
            VALUES (?, '', '', ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$name, $email, $hashedPassword]);
    return true;
}

function getUserById($iduser) {
    $conn = connectdb();
    $stmt = $conn->prepare("SELECT * FROM tbl_nguoidung WHERE id = ?");
    $stmt->execute([$iduser]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function updateUserInfo($iduser, $avatar, $name, $email, $phonenumber, $address) {
    $conn = connectdb();
    $sql = "UPDATE tbl_nguoidung SET avatar = ?, ho_ten = ?, email = ?, sodienthoai = ?, diachi = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$avatar, $name, $email, $phonenumber, $address, $iduser]);
    return true;
}

function findIdByUsername($username) {
    $conn = connectdb();
    $stmt = $conn->prepare("SELECT id FROM tbl_nguoidung WHERE user = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    return $user ? $user['id'] : false;
}

function updatePasswordById($iduser, $newHashedPass) {
    $conn = connectdb();
    $sql = "UPDATE tbl_nguoidung SET mat_khau = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$newHashedPass, $iduser]);
    return true;
}

function update_shipping_address($iduser, $province_id, $district_id, $ward_id, $detail_address) {
    $conn = connectdb();
    $sql = "UPDATE tbl_shipping SET province_id = ?, district_id = ?, ward_id = ?, detail_address = ? WHERE id_user = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$province_id, $district_id, $ward_id, $detail_address, $iduser]);
    return true;
}

function is_existing_shipping_address($iduser) {
    $conn = connectdb();
    $stmt = $conn->prepare("SELECT count(*) as user_shipping FROM tbl_shipping WHERE id_user = ?");
    $stmt->execute([$iduser]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['user_shipping'] > 0;
}

function insert_shipping_address($id_user, $province_id, $district_id, $ward_id, $detail_address) {
    $conn = connectdb();
    $sql = "INSERT INTO tbl_shipping (id_user, province_id, district_id, ward_id, detail_address)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id_user, $province_id, $district_id, $ward_id, $detail_address]);
    return true;
}
