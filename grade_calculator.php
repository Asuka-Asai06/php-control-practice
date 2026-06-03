<?php
//生徒の成績データ
$students = [
    ["name" => "田中太郎", "score" => 85],
    ["name" => "佐藤花子", "score" => 92],
    ["name" => "鈴木一郎", "score" => 78],
    ["name" => "高橋美咲", "score" => 65],
    ["name" => "伊藤健太", "score" => 58],
];

//点数に応じた成績判定
function getGrade($score) {
    if ($score >= 90) {
        return ["grade" => "A", "status" => "優秀"];
    } elseif ($score >= 80) {
        return ["grade" => "B", "status" => "良好"];
    } elseif ($score >= 70) {
        return ["grade" => "C", "status" => "普通"];
    } elseif ($score >= 60) {
        return ["grade" => "D", "status" => "要努力"];
    } else {
        return ["grade" => "F", "status" => "不合格"];
    }
    }

foreach ($students as $student) {
    $name = $student["name"];
    $score = $student["score"];
    $grade = getGrade($score);
}

//合格・不合格数をカウント
$pass_count = 0;
$fail_count = 0;

foreach ($students as $student) {
    if ($student["score"] >= 60) {
        $pass_count++;
    } else {
        $fail_count++;
    }
}

//平均点の計算
$total_score = 0;
foreach ($students as $student) {
    $total_score += $student["score"];
}
$average = $total_score / count($students);
?>

<h1>成績判定システム</h1>
<h2>【個別成績】</h2>
<?php
foreach ($students as $student) {
    $result = getGrade($student["score"]);
    echo $student["name"] . ": " . $student["score"] . "点 - 評価" . $result["grade"] . "<br>";
}
?>

<h2>【統計情報】</h2>
<?php
echo "合格者数:" . $pass_count . "人<br>";
echo "不合格者数:" . $fail_count . "人<br>";
echo "平均点:". $average ."点<br>";