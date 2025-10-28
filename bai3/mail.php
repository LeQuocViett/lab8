<?php
require '../src/PHPMailer.php';
require '../src/SMTP.php';
require '../src/Exception.php';


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Kết nối database
$conn = new mysqli("localhost", "root", "", "quanlyemail");
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Khi người dùng nhấn Gửi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Lấy danh sách email từ bảng User
    $sql = "SELECT hoten, email FROM User WHERE email IS NOT NULL AND email <> ''";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $mail = new PHPMailer(true);

        try {
            // ==== Cấu hình SMTP Gmail ====
            $mail->isSMTP();
            $mail->CharSet = "utf-8";
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;

            $nguoigui = 'vietlq.24itb@vku.udn.vn'; // Gmail của bạn
            $matkhau = 'kdlj zmjl nkbp pgld'; // Mật khẩu ứng dụng (16 ký tự liền nhau, KHÔNG có dấu cách)
            $tennguoigui = 'vietle'; // Tên hiển thị người gửi

            $mail->Username = $nguoigui;
            $mail->Password = $matkhau;
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;

            $mail->setFrom($nguoigui, $tennguoigui);
            $mail->isHTML(true);
            $mail->Subject = $_POST['tieude'];
            $noidung = $_POST['content'];

            // Nếu có file đính kèm
            if (isset($_FILES['file']['name']) && $_FILES['file']['error'] == 0) {
                $uploadfile = tempnam(sys_get_temp_dir(), sha1($_FILES['file']['name']));
                if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadfile)) {
                    $mail->addAttachment($uploadfile, $_FILES['file']['name']);
                }
            }

            // Gửi cho từng người trong bảng User
            while ($row = $result->fetch_assoc()) {
                $to_email = $row['email'];
                $to_name = $row['hoten'];

                $mail->addAddress($to_email, $to_name);
            }

            $mail->Body = $noidung;

            if ($mail->send()) {
                echo "<div class='alert alert-success mt-3 text-center'>✅ Gửi email thành công cho tất cả khách hàng!</div>";
            } else {
                echo "<div class='alert alert-danger mt-3 text-center'>❌ Không thể gửi email.</div>";
            }

        } catch (Exception $e) {
            echo "<div class='alert alert-danger mt-3 text-center'>Lỗi: " . $mail->ErrorInfo . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning mt-3 text-center'>⚠️ Không có khách hàng nào trong cơ sở dữ liệu!</div>";
    }
}

$conn->close();
?>