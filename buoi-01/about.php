<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu bản thân</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 36px 16px;
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(180deg, #fff5f8 0%, #fde8f0 100%);
            color: #2f2430;
            line-height: 1.65;
        }

        .container {
            max-width: 760px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #f5d0df;
            border-radius: 18px;
            padding: 32px;
            box-shadow: 0 12px 30px rgba(190, 65, 115, 0.08);
        }

        .header {
            border-bottom: 2px solid #fce4ee;
            padding-bottom: 18px;
            margin-bottom: 24px;
        }

        .tag {
            display: inline-block;
            background: #ffe0ec;
            color: #9d174d;
            font-size: 13px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 0.4px;
            color: #831843;
        }

        .section {
            background: #fff9fb;
            border: 1px solid #f9e2ec;
            border-radius: 14px;
            padding: 18px 22px;
            margin-bottom: 18px;
        }

        .section:last-child {
            margin-bottom: 0;
        }

        h2 {
            margin: 0 0 12px;
            font-size: 18px;
            color: #9d174d;
        }

        p {
            margin: 6px 0;
        }

        ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        li {
            margin-bottom: 8px;
        }

        li:last-child {
            margin-bottom: 0;
        }

        .label {
            font-weight: 600;
            color: #4a2c3a;
        }

        @media (max-width: 600px) {
            .container {
                padding: 22px 18px;
                border-radius: 14px;
            }

            h1 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <span class="tag">Hồ sơ cá nhân</span>
            <h1>GIỚI THIỆU BẢN THÂN</h1>
        </div>

        <div class="section">
            <h2>Thông tin cá nhân</h2>
            <p><span class="label">Họ và tên:</span> [Đào Kim Ngọc]</p>
            <p><span class="label">Lớp:</span> [D2025 CNTT A]</p>
            <p><span class="label">Ngành học:</span> Công nghệ thông tin</p>
        </div>

        <div class="section">
            <h2>Các dự án đã thực hiện</h2>
            <ul>
                <li>Dự án lập trình web</li>
                <li>Các bài tập thực hành PHP</li>
            </ul>
        </div>

        <div class="section">
            <h2>Mục tiêu học tập</h2>
            <p>Mong muốn nâng cao kiến thức lập trình web
            và phát triển ứng dụng bằng PHP.</p>
        </div>
    </div>
</body>
</html>