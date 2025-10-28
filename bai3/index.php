<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Gửi Email hàng loạt bằng PHPMailer</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">📧 Gửi Email Hàng Loạt Cho Khách Hàng</h2>

    <form action="" enctype="multipart/form-data" method="POST">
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

        <button type="submit" class="btn btn-success">Gửi email cho tất cả khách hàng</button>
    </form>
</div>

<script>
    CKEDITOR.replace('editor');
</script>
</body>
</html>