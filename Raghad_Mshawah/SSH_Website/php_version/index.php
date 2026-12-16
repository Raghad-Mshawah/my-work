<?php
// =========================================================================
// ملف PHP بسيط جداً لعرض حلقة البحث التفاعلية حول SSH & SSH Keys
// إعداد الطالبة: رغد مشوح | إشراف: م. عبدالله الحاج عمر
// =========================================================================

// 1. تعريف المتغيرات الأساسية (معلومات البحث)
$title = "حلقة بحث تقنية: SSH & SSH Keys";
$subtitle = "بروتوكول الاتصال الآمن ومفاتيح المصادقة الرقمية";
$student = "رغد مشوح";
$supervisor = "م. عبدالله الحاج عمر";
$date = "2026-12-15";

// 2. مصفوفة (Array) تحتوي على محاور البحث الأساسية لعرضها تلقائياً
$sections = [
    [
        "title" => "1. التعريف (Definition)",
        "desc"  => "SSH هو اختصار لـ Secure Shell (الصدفة الآمنة)، ويعمل افتراضياً على المنفذ 22 لتشفير الاتصال بين الأجهزة. أما SSH Keys فهي زوج من المفاتيح الرقمية (مفتاح عام يُشارك مع الخادم، ومفتاح خاص يبقى سرياً على جهازك)."
    ],
    [
        "title" => "2. الهدف من وجوده (Objectives)",
        "desc"  => "ظهر لحل مشكلة البروتوكولات القديمة غير المشفّرة مثل Telnet، ويهدف إلى تشفير البيانات، التحقق من الهوية، ومنع التنصّت."
    ],
    [
        "title" => "3. آلية العمل (Mechanism)",
        "desc"  => "يعمل كنفق مشفّر: يتم تبادل المفاتيح (Diffie-Hellman)، ثم التحقق من بصمة الخادم في ملف known_hosts، ثم المصادقة بالمفتاح الخاص دون إرساله عبر الشبكة."
    ],
    [
        "title" => "4. التجربة العملية وحل مشكلة المنفذ 22",
        "desc"  => "تم إنشاء مفتاح Ed25519 وربطه بحساب GitHub. وعند ظهور خطأ حجب المنفذ 22 (Connection timed out)، تم حل المشكلة بالاتصال عبر المنفذ 443 والعنوان ssh.github.com."
    ]
];

// 3. مصفوفة للمقارنة بين البروتوكولات
$protocols = [
    ["name" => "SSH",    "security" => "مشفّر بالكامل (عالي الأمان)", "use" => "إدارة الخوادم والاتصال بـ GitHub"],
    ["name" => "Telnet", "security" => "غير مشفّر (نص واضح)",        "use" => "بروتوكول قديم غير آمن"],
    ["name" => "SFTP",   "security" => "مشفّر بالكامل (فوق SSH)",    "use" => "نقل الملفات بأمان"],
    ["name" => "RDP",    "security" => "يدعم التشفير",               "use" => "التحكم بواجهة سطح المكتب الرسومية"]
];

// 4. كود بسيط لمعالجة الاختبار التفاعلي عند إرسال النموذج (POST)
$quiz_result = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["port_answer"])) {
    $answer = $_POST["port_answer"];
    if ($answer == "22") {
        $quiz_result = "✅ إجابة صحيحة! المنفذ 22 هو المنفذ الافتراضي لبروتوكول SSH.";
    } else {
        $quiz_result = "❌ إجابة خاطئة! المنفذ الصحيح هو 22.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <header>
        <span class="badge">نسخة PHP مبسّطة</span>
        <h1><?php echo $title; ?></h1>
        <p><?php echo $subtitle; ?></p>
        <div class="meta">
            <span>إعداد الطالبة: <strong><?php echo $student; ?></strong></span> |
            <span>إشراف: <strong><?php echo $supervisor; ?></strong></span> |
            <span>التاريخ: <strong><?php echo $date; ?></strong></span>
        </div>
    </header>

    <!-- عرض محاور البحث باستخدام حلقة التكرار foreach -->
    <h2>محاور البحث الأساسية</h2>
    <?php foreach ($sections as $item): ?>
        <div class="card">
            <h3><?php echo $item["title"]; ?></h3>
            <p><?php echo $item["desc"]; ?></p>
        </div>
    <?php endforeach; ?>

    <!-- جدول المقارنة -->
    <h2>مقارنة SSH بالبدائل</h2>
    <table>
        <tr>
            <th>البروتوكول</th>
            <th>مستوى الأمان</th>
            <th>الاستخدام</th>
        </tr>
        <?php foreach ($protocols as $p): ?>
            <tr>
                <td><strong><?php echo $p["name"]; ?></strong></td>
                <td><?php echo $p["security"]; ?></td>
                <td><?php echo $p["use"]; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <!-- اختبار تفاعلي بلغة PHP -->
    <div class="quiz-box">
        <h2>اختبر معلوماتك (تفاعل بـ PHP)</h2>
        <form method="POST" action="">
            <p>ما هو المنفذ (Port) الافتراضي لبروتوكول SSH؟</p>
            <label><input type="radio" name="port_answer" value="80" required> المنفذ 80</label><br>
            <label><input type="radio" name="port_answer" value="22"> المنفذ 22</label><br>
            <label><input type="radio" name="port_answer" value="21"> المنفذ 21</label><br><br>
            <button type="submit">تحقق من الإجابة</button>
        </form>

        <?php if ($quiz_result != ""): ?>
            <p class="result"><?php echo $quiz_result; ?></p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
