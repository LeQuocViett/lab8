<?php
            require 'PHPMailer.php';
            require 'SMTP.php';
            require 'Exception.php'; //nhúng thư viện vào để dùng
          $mail = new PHPMailer\PHPMailer\PHPMailer(true);  //true: enables exceptions
            try {
               // $mail->SMTPDebug = 2;  // 0,1,2: chế độ debug. khi mọi cấu hình đều tớt thì chỉnh lại 0 nhé
                $mail->isSMTP();  
                $mail->CharSet  = "utf-8";
                $mail->Host = 'smtp.gmail.com';  //SMTP servers
                $mail->SMTPAuth = true; // Enable authentication
		    $nguoigui = 'vietlq.24itb@vku.udn.vn';
		    $matkhau = 'q s j f p m j q a x c w f n d l';// mật khẩu của tài khoản ngolequanvh@gmail.com
		    $tennguoigui = 'Nhập tên người gửi';
                $mail->Username = $nguoigui; // SMTP username
                $mail->Password = $matkhau;   // SMTP password
                $mail->SMTPSecure = 'ssl';  // encryption TLS/SSL 
                $mail->Port = 465;  // port to connect to                
                $mail->setFrom($nguoigui, $tennguoigui ); 
                $to = "vietle.91106@gmail.com";
                $to_name = "vietle";
                
                $mail->addAddress($to, $to_name); //mail và tên người nhận
               // $mail->addAddress("nlquan@vku.udn.vn","lequan");
                /* $recipients = "test1@test.com,test2@test.com,test3@test.com,test1@test.com";
    $email_array = explode(",",$recipients);*/
                $mail->isHTML(true);  // Set email format to HTML
                $mail->Subject = 'xin chao nhom 10';      
                $noidungthu = "<b>Chào bạn toi la ngolequanit@gmail.com!</b><br>Chúc suc khoe gap nhieu may man!" ;
                $mail->Body = $noidungthu;
               // $mail->AddAttachment("4.jpg","picture");
                $mail->smtpConnect( array(
                    "ssl" => array(
                        "verify_peer" => false,
                        "verify_peer_name" => false,
                        "allow_self_signed" => true
                    )
                ));
                $mail->send();
                echo 'Đã gửi mail xong';
                
            } catch (Exception $e) {
                echo 'Mail không gửi được. Lỗi: ', $mail->ErrorInfo;
            }

?>
