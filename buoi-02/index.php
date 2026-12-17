<?php
// 1. Tạo mảng 5 sinh viên với name, class, a11 (30%), a12 (30%), a2 (40%)
$students = [
    [
        'name'  => 'Nguyễn Minh Anh',
        'class' => 'CNTT01',
        'a11'   => 8.5,
        'a12'   => 8.0,
        'a2'    => 9.0
    ],
    [
        'name'  => 'Trần Hoàng Nam',
        'class' => 'CNTT01',
        'a11'   => 6.5,
        'a12'   => 7.0,
        'a2'    => 6.5
    ],
    [
        'name'  => 'Lê Thị Thu Hà',
        'class' => 'CNTT02',
        'a11'   => 5.0,
        'a12'   => 5.5,
        'a2'    => 5.0
    ],
    [
        'name'  => 'Phạm Quốc Bảo',
        'class' => 'CNTT02',
        'a11'   => 4.0,
        'a12'   => 3.5,
        'a2'    => 4.5
    ],
    [
        'name'  => 'Đỗ Ngọc Lan',
        'class' => 'CNTT03',
        'a11'   => 9.0,
        'a12'   => 8.5,
        'a2'    => 8.0
    ]
];

// 2. Hàm tính điểm tổng kết học phần: A11 (30%) + A12 (30%) + A2 (40%)
function calculateFinalScore(float $a11, float $a12, float $a2): float
{
    return ($a11 * 0.3) + ($a12 * 0.3) + ($a2 * 0.4);
}

// 3. Hàm phân loại kết quả theo quy tắc đề bài
function classifyStudent(float $score): string
{
    if ($score >= 8.0) {
        return 'Giỏi';
    } elseif ($score >= 6.5) {
        return 'Khá';
    } elseif ($score >= 5.0) {
        return 'Trung bình';
    } else {
        return 'Chưa đạt';
    }
}

// Helper mã hóa HTML an toàn
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// 4. Xử lý và validate dữ liệu từ Form (Yêu cầu 2)
$formInput = [
    'name'  => '',
    'class' => '',
    'a11'   => '',
    'a12'   => '',
    'a2'    => ''
];
$errors = [];
$submittedResult = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formInput['name']  = trim($_POST['name'] ?? '');
    $formInput['class'] = trim($_POST['class'] ?? '');
    $formInput['a11']   = trim($_POST['a11'] ?? '');
    $formInput['a12']   = trim($_POST['a12'] ?? '');
    $formInput['a2']    = trim($_POST['a2'] ?? '');

    if ($formInput['name'] === '') {
        $errors[] = 'Vui lòng nhập tên sinh viên.';
    }

    if ($formInput['class'] === '') {
        $errors[] = 'Vui lòng nhập lớp của sinh viên.';
    }

    $scoreFields = [
        'a11' => 'Điểm A11',
        'a12' => 'Điểm A12',
        'a2'  => 'Điểm A2'
    ];

    foreach ($scoreFields as $key => $label) {
        $raw = $formInput[$key];
        if ($raw === '') {
            $errors[] = "Vui lòng nhập {$label}.";
        } elseif (!is_numeric($raw)) {
            $errors[] = "{$label} phải là một số hợp lệ.";
        } else {
            $num = (float)$raw;
            if ($num < 0 || $num > 10) {
                $errors[] = "{$label} phải nằm trong khoảng từ 0 đến 10.";
            }
        }
    }

    if (empty($errors)) {
        $finalScore = calculateFinalScore(
            (float)$formInput['a11'],
            (float)$formInput['a12'],
            (float)$formInput['a2']
        );
        $classification = classifyStudent($finalScore);

        $submittedResult = [
            'name'           => $formInput['name'],
            'class'          => $formInput['class'],
            'final_score'    => $finalScore,
            'classification' => $classification
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm học phần sinh viên</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
            line-height: 1.5;
        }
        h2 {
            margin-top: 28px;
        }
        table {
            border-collapse: collapse;
            width: 85%;
            margin-bottom: 24px;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .form-box {
            width: 460px;
            padding: 16px;
            border: 1px solid #ccc;
            background: #fafafa;
        }
        .form-group {
            margin-bottom: 12px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 4px;
        }
        .form-group input {
            width: 100%;
            padding: 7px 9px;
            box-sizing: border-box;
        }
        button {
            padding: 8px 16px;
            cursor: pointer;
        }
        .error-box {
            width: 460px;
            padding: 12px 16px;
            margin-bottom: 14px;
            border: 1px solid #d9534f;
            background: #fdf2f2;
            color: #a94442;
        }
        .result-box {
            width: 460px;
            padding: 14px 16px;
            margin-top: 14px;
            border: 1px solid #4cae4c;
            background: #f2fbf2;
            color: #2b542c;
        }
    </style>
</head>
<body>

    <!-- YÊU CẦU 1: In ra thông tin của 5 sinh viên -->
    <h2>Yêu cầu 1: Danh sách 5 sinh viên</h2>
    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Tên sinh viên</th>
                <th>Lớp</th>
                <th>A11 (30%)</th>
                <th>A12 (30%)</th>
                <th>A2 (40%)</th>
                <th>Điểm tổng kết</th>
                <th>Phân loại</th>
            </tr>
        </thead>
        <tbody>
            <?php $stt = 1; ?>
            <?php foreach ($students as $student): ?>
                <?php
                    $avg = calculateFinalScore(
                        (float)$student['a11'],
                        (float)$student['a12'],
                        (float)$student['a2']
                    );
                    $rank = classifyStudent($avg);
                ?>
                <tr>
                    <td><?= $stt++ ?></td>
                    <td><?= e($student['name']) ?></td>
                    <td><?= e($student['class']) ?></td>
                    <td><?= number_format((float)$student['a11'], 2) ?></td>
                    <td><?= number_format((float)$student['a12'], 2) ?></td>
                    <td><?= number_format((float)$student['a2'], 2) ?></td>
                    <td><?= number_format($avg, 2) ?></td>
                    <td><?= e($rank) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- YÊU CẦU 2: Form nhập, validate và in tên, điểm tổng kết, phân loại -->
    <h2>Yêu cầu 2: Nhập thông tin sinh viên</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <strong>Lỗi dữ liệu nhập vào:</strong>
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="" class="form-box" novalidate>
        <div class="form-group">
            <label for="name">Tên sinh viên:</label>
            <input type="text" id="name" name="name" value="<?= e($formInput['name']) ?>">
        </div>

        <div class="form-group">
            <label for="class">Lớp:</label>
            <input type="text" id="class" name="class" value="<?= e($formInput['class']) ?>">
        </div>

        <div class="form-group">
            <label for="a11">Điểm A11 (30%):</label>
            <input type="text" id="a11" name="a11" value="<?= e($formInput['a11']) ?>">
        </div>

        <div class="form-group">
            <label for="a12">Điểm A12 (30%):</label>
            <input type="text" id="a12" name="a12" value="<?= e($formInput['a12']) ?>">
        </div>

        <div class="form-group">
            <label for="a2">Điểm A2 (40%):</label>
            <input type="text" id="a2" name="a2" value="<?= e($formInput['a2']) ?>">
        </div>

        <button type="submit">Tính điểm &amp; Phân loại</button>
    </form>

    <?php if ($submittedResult !== null): ?>
        <div class="result-box">
            <h3>Kết quả đánh giá sinh viên</h3>
            <p><strong>Tên sinh viên:</strong> <?= e($submittedResult['name']) ?></p>
            <p><strong>Điểm tổng kết:</strong> <?= number_format($submittedResult['final_score'], 2) ?></p>
            <p><strong>Phân loại:</strong> <?= e($submittedResult['classification']) ?></p>
        </div>
    <?php endif; ?>

</body>
</html>