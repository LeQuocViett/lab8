<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Gửi Email bằng PHPMailer</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- Thêm CKEditor (trình soạn thảo văn bản) -->
    <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">📧 Gửi Email với PHPMailer</h2>

    <form action="mail.php" enctype="multipart/form-data" method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">Địa chỉ Email người nhận</label>
            <input type="text" class="form-control" name="email" placeholder="Nhập email người nhận..." required>
        </div>

        <div class="mb-3">
            <label for="tieude" class="form-label">Tiêu đề Email</label>
            <input type="text" class="form-control" name="tieude" placeholder="Nhập tiêu đề..." required>
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">Nội dung Email</label>
            <textarea name="content" id="editor" class="form-control" rows="6" placeholder="Nhập nội dung..."></textarea>
        </div>

        <div class="mb-3">
            <label for="file" class="form-label">Tệp đính kèm (tùy chọn)</label>
            <input type="file" class="form-control" name="file">
        </div>

        <button type="submit" class="btn btn-primary">Gửi</button>
    </form>
</div>

<script>
    CKEDITOR.replace('editor');
</script>
</body>
</html>
