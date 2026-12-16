<?php
// =========================================================
// ملف PHP بسيط جداً لعرض ملخص البحث واختبار تفاعلي صغير
// إعداد الطالبة: رغد مشوح | إشراف: م. عبدالله الحاج عمر
// =========================================================

// 1. متغيرات بسيطة لبيانات البحث
$research_title = "حلقة بحث تقنية: SSH & SSH Keys";
$student_name   = "رغد مشوح";
$supervisor     = "م. عبدالله الحاج عمر";
$delivery_date  = "2026-12-15";

// 2. مصفوفة بسيطة لأهم 3 نقاط في البحث
$highlights = [
    "SSH (Secure Shell): بروتوكول اتصال مشفّر يعمل افتراضياً على المنفذ 22.",
    "SSH Keys: زوج من المفاتيح الرقمية (مفتاح عام يُشارك مع الخادم، ومفتاح خاص يبقى سرياً على جهازك).",
    "حل مشكلة حجب المنفذ 22: الاتصال بـ GitHub عبر المنفذ 443 باستخدام العنوان ssh.github.com."
];

// 3. معالجة سؤال تفاعلي بسيط عند إرسال النموذج
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_port = $_POST["port"];
    if ($user_port == "22") {
        $message = "✅ إجابة صحيحة! المنفذ 22 هو المنفذ الافتراضي لـ SSH.";
    } else {
        $message = "❌ حاول مرة أخرى! المنفذ الافتراضي هو 22.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?php echo $research_title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="panel">
            <div class="section-header">
                <span class="sec-num">PHP</span>
                <h2><?php echo $research_title; ?></h2>
            </div>
            <p><strong>إعداد الطالبة:</strong> <?php echo $student_name; ?> | <strong>إشراف:</strong> <?php echo $supervisor; ?> | <strong>التاريخ:</strong> <?php echo $delivery_date; ?></p>

            <h3 class="sub-heading">أبرز خلاصات البحث:</h3>
            <ul class="styled-list">
                <?php foreach ($highlights as $point): ?>
                    <li><?php echo $point; ?></li>
                <?php endforeach; ?>
            </ul>

            <div class="quiz-container">
                <h3>اختبار سريع بلغة PHP</h3>
                <form method="POST">
                    <label>ما هو رقم المنفذ الافتراضي لبروتوكول SSH؟</label><br><br>
                    <input type="text" name="port" class="search-bar" placeholder="اكتب رقم المنفذ هنا..." required>
                    <button type="submit" class="copy-btn">تحقق</button>
                </form>
                <?php if ($message != ""): ?>
                    <p style="margin-top: 12px; color: #00e5ff; font-weight: bold;"><?php echo $message; ?></p>
                <?php endif; ?>
            </div>

            <p style="margin-top: 20px;"><a href="index.html" style="color: #38bdf8;">⬅️ العودة إلى الصفحة الرئيسية (index.html)</a></p>
        </div>
    </div>
</body>
</html>
