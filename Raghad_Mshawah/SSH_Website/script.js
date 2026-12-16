// =====================================================
// أكواد التفاعل الخاصة بموقع SSH & SSH Keys
// =====================================================

// 1. بيانات خطوات تأسيس اتصال SSH
const sshSteps = [
    {
        channel: "⬅️ طلب اتصال TCP على المنفذ 22 ➡️",
        text: "<strong>1. بدء الاتصال:</strong> يبدأ المستخدم الاتصال عبر برنامج عميل SSH بتحديد عنوان الخادم واسم المستخدم."
    },
    {
        channel: "🔄 تبادل الخوارزميات (Diffie-Hellman) 🔄",
        text: "<strong>2. تبادل المفاتيح:</strong> يتفق الطرفان على الخوارزميات ويولّدان مفتاح جلسة مشترك دون إرساله عبر الشبكة."
    },
    {
        channel: "🪪 إرسال بصمة الخادم (Host Key) ⬅️",
        text: "<strong>3. التحقق من هوية الخادم:</strong> يرسل الخادم مفتاحه العام ويقارنه العميل بملف <code>known_hosts</code> لمنع انتحال الهوية."
    },
    {
        channel: "🔐 قناة مشفّرة بالكامل + رمز MAC 🔐",
        text: "<strong>4. تشفير القناة:</strong> تُشفَّر كل البيانات المتبادلة بمفتاح الجلسة ويُضاف رمز تحقق لاكتشاف أي تلاعب."
    },
    {
        channel: "✍️ توقيع رقمي بالمفتاح الخاص ➡️",
        text: "<strong>5. مصادقة المستخدم:</strong> يوقّع العميل بيانات الجلسة بمفتاحه الخاص ويتحقق الخادم منه عبر <code>authorized_keys</code>."
    },
    {
        channel: "✅ تم فتح الجلسة الآمنة بنجاح ✅",
        text: "<strong>6. بدء الجلسة:</strong> بعد نجاح المصادقة، يُسمح للمستخدم بتنفيذ الأوامر أو نقل الملفات بأمان."
    }
];

function showStep(index) {
    const tabs = document.querySelectorAll('.step-tab');
    tabs.forEach((tab, i) => {
        tab.classList.toggle('active', i === index);
    });
    document.getElementById('flowChannel').innerHTML = sshSteps[index].channel;
    document.getElementById('flowExplanation').innerHTML = sshSteps[index].text;
}

// 2. محاكي أوامر PowerShell للتجربة العملية
const terminalSteps = {
    1: `PS C:\\Users\\Lenovo> ssh-keygen -t ed25519 -C "ssh-demo-laptop"
Generating public/private ed25519 key pair.
Enter file in which to save the key (C:\\Users\\Lenovo/.ssh/id_ed25519):
Enter passphrase (empty for no passphrase):
Enter same passphrase again:
Your identification has been saved in C:\\Users\\Lenovo/.ssh/id_ed25519
Your public key has been saved in C:\\Users\\Lenovo/.ssh/id_ed25519.pub
The key fingerprint is:
SHA256:W10DIWTjvs19iB3d/FQf1ltIE2DPx98a3hcJC6msH7E ssh-demo-laptop
The key's randomart image is:
+--[ED25519 256]--+
|      .= o.o.+.  |
|     o o o.+ +.  |
|      .  oo.++=  |
|     ....o.++.X  |
|      S+o ..++=  |
|     +.*oo . *.  |
|     ..=E+ . o + |
+----[SHA256]-----+`,

    2: `PS C:\\Users\\Lenovo> Get-Content ~\\.ssh\\id_ed25519.pub | clip
# تم نسخ المفتاح العام إلى الحافظة بنجاح لإضافته إلى حساب GitHub.`,

    3: `PS C:\\Users\\Lenovo> ssh -T git@github.com
ssh: connect to host github.com port 22: Connection timed out
# النتيجة: المنفذ 22 محجوب في الشبكة الحالية!`,

    4: `PS C:\\Users\\Lenovo> ssh -T -p 443 git@ssh.github.com
Enter passphrase for key 'C:\\Users\\Lenovo/.ssh/id_ed25519':
Hi Raghad-Mshawah! You've successfully authenticated, but GitHub does not provide shell access.`,

    5: `PS C:\\Users\\Lenovo> @"
Host github.com
    Hostname ssh.github.com
    Port 443
    User git
"@ | Out-File -Encoding ascii ~\\.ssh\\config

PS C:\\Users\\Lenovo> ssh -T git@github.com
Hi Raghad-Mshawah! You've successfully authenticated, but GitHub does not provide shell access.`
};

function playTerminal(stepNum) {
    document.getElementById('terminalOut').textContent = terminalSteps[stepNum];
}

// 3. نسخ الأوامر البرمجية
function copyCode(elementId) {
    const text = document.getElementById(elementId).textContent;
    navigator.clipboard.writeText(text);
    alert("تم نسخ الأمر بنجاح!");
}

// 4. البحث الفوري في جدول المقارنة
function searchProtocols() {
    const query = document.getElementById('searchBox').value.toLowerCase();
    const rows = document.querySelectorAll('#protoTable tbody tr');
    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
    });
}

// 5. التحقق من إجابات الاختبار
function answerQuiz(btn, isRight) {
    const group = btn.parentElement;
    group.querySelectorAll('button').forEach(b => b.classList.remove('correct', 'wrong'));
    btn.classList.add(isRight ? 'correct' : 'wrong');
}
