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

// Trả về class CSS cho nhãn phân loại
function getBadgeClass(string $rank): string
{
    return match ($rank) {
        'Giỏi'       => 'badge-gioi',
        'Khá'        => 'badge-kha',
        'Trung bình' => 'badge-tb',
        default      => 'badge-yeu',
    };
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý điểm học phần sinh viên</title>
    <style>
        :root {
            --bg-page: #fff8fa;
            --bg-card: #ffffff;
            --pink-soft: #fde8ef;
            --pink-border: #f7cad8;
            --pink-accent: #e05a87;
            --pink-accent-hover: #c94572;
            --text-main: #2d2329;
            --text-muted: #75626b;
            --border-light: #f2dce4;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 32px 16px;
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
            background: linear-gradient(180deg, #fff5f8 0%, var(--bg-page) 100%);
            color: var(--text-main);
            line-height: 1.5;
        }

        .container {
            max-width: 1020px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .page-header {
            background: var(--bg-card);
            border: 1px solid var(--pink-border);
            border-radius: 16px;
            padding: 22px 26px;
            box-shadow: 0 8px 24px rgba(224, 90, 135, 0.06);
        }

        .page-header h1 {
            margin: 0 0 6px;
            font-size: 24px;
            color: var(--pink-accent);
        }

        .page-header p {
            margin: 0;
            color: var(--text-muted);
            font-size: 14px;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-light);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 8px 24px rgba(45, 35, 41, 0.04);
        }

        .card-title {
            margin: 0 0 16px;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .step-pill {
            background: var(--pink-soft);
            color: var(--pink-accent);
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .table-wrap {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid var(--border-light);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 680px;
        }

        th, td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid var(--border-light);
            font-size: 14px;
        }

        th {
            background: var(--pink-soft);
            color: #6b2740;
            font-weight: 600;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #fff9fb;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .score-strong {
            font-weight: 700;
            color: var(--pink-accent);
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-gioi {
            background: #e6f7ed;
            color: #1e7e46;
        }

        .badge-kha {
            background: #e8f1ff;
            color: #2557a7;
        }

        .badge-tb {
            background: #fff6e5;
            color: #9a6700;
        }

        .badge-yeu {
            background: #ffe8ec;
            color: #b4233c;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
        }

        input[type="text"] {
            padding: 10px 12px;
            border: 1px solid #e3c6d0;
            border-radius: 10px;
            font-size: 14px;
            color: var(--text-main);
            background: #fffdfd;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: var(--pink-accent);
            box-shadow: 0 0 0 3px rgba(224, 90, 135, 0.15);
        }

        .btn-submit {
            margin-top: 6px;
            padding: 11px 22px;
            border: none;
            border-radius: 10px;
            background: var(--pink-accent);
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-submit:hover {
            background: var(--pink-accent-hover);
        }

        .btn-submit:active {
            transform: scale(0.99);
        }

        .alert {
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-error {
            background: #fff0f3;
            border: 1px solid #f5b8c5;
            color: #9e1b34;
        }

        .alert-error ul {
            margin: 6px 0 0;
            padding-left: 20px;
        }

        .result-card {
            margin-top: 20px;
            background: #fff6f9;
            border: 1px solid var(--pink-border);
            border-radius: 14px;
            padding: 18px 20px;
        }

        .result-card h3 {
            margin: 0 0 12px;
            font-size: 16px;
            color: var(--pink-accent);
        }

        .result-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: center;
            font-size: 14px;
        }

        @media (max-width: 640px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .card, .page-header {
                padding: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="page-header">
            <h1>Bảng Điểm &amp; Phân Loại Sinh Viên</h1>
            <p>Công thức điểm tổng kết: <strong>A11 (30%) + A12 (30%) + A2 (40%)</strong> — Phân loại: Giỏi (&ge; 8.0), Khá (&ge; 6.5), Trung bình (&ge; 5.0).</p>
        </header>

        <section class="card">
            <h2 class="card-title">
                <span class="step-pill">Yêu cầu 1</span>
                Danh sách 5 sinh viên
            </h2>

            <div class="table-wrap">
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
                                $badgeClass = getBadgeClass($rank);
                            ?>
                            <tr>
                                <td><?= $stt++ ?></td>
                                <td><?= e($student['name']) ?></td>
                                <td><?= e($student['class']) ?></td>
                                <td><?= number_format((float)$student['a11'], 2) ?></td>
                                <td><?= number_format((float)$student['a12'], 2) ?></td>
                                <td><?= number_format((float)$student['a2'], 2) ?></td>
                                <td class="score-strong"><?= number_format($avg, 2) ?></td>
                                <td><span class="badge <?= $badgeClass ?>"><?= e($rank) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <h2 class="card-title">
                <span class="step-pill">Yêu cầu 2</span>
                Nhập thông tin &amp; đánh giá sinh viên
            </h2>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <strong>Vui lòng kiểm tra lại dữ liệu nhập vào:</strong>
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="" novalidate>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Tên sinh viên</label>
                        <input type="text" id="name" name="name" placeholder="Ví dụ: Nguyễn Văn An" value="<?= e($formInput['name']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="class">Lớp</label>
                        <input type="text" id="class" name="class" placeholder="Ví dụ: CNTT01" value="<?= e($formInput['class']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="a11">Điểm A11 (30%)</label>
                        <input type="text" id="a11" name="a11" placeholder="0 - 10" value="<?= e($formInput['a11']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="a12">Điểm A12 (30%)</label>
                        <input type="text" id="a12" name="a12" placeholder="0 - 10" value="<?= e($formInput['a12']) ?>">
                    </div>

                    <div class="form-group full-width">
                        <label for="a2">Điểm A2 (40%)</label>
                        <input type="text" id="a2" name="a2" placeholder="0 - 10" value="<?= e($formInput['a2']) ?>">
                    </div>

                    <div class="form-group full-width">
                        <button type="submit" class="btn-submit">Tính điểm &amp; Phân loại</button>
                    </div>
                </div>
            </form>

            <?php if ($submittedResult !== null): ?>
                <?php $resBadge = getBadgeClass($submittedResult['classification']); ?>
                <div class="result-card">
                    <h3>Kết quả sinh viên vừa nhập</h3>
                    <div class="result-meta">
                        <div><strong>Tên sinh viên:</strong> <?= e($submittedResult['name']) ?></div>
                        <div><strong>Lớp:</strong> <?= e($submittedResult['class']) ?></div>
                        <div><strong>Điểm tổng kết:</strong> <span class="score-strong"><?= number_format($submittedResult['final_score'], 2) ?></span></div>
                        <div>
                            <strong>Phân loại:</strong>
                            <span class="badge <?= $resBadge ?>"><?= e($submittedResult['classification']) ?></span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>