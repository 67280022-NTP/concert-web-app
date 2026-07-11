<?php
// Real server-side handling for the contact form. On POST we validate the
// fields, and (in production) would email the support team / insert into a
// `support_messages` table. Here it's appended to a local log file so the
// flow can be demonstrated end-to-end without external services.
$formStatus = null; // 'success' | 'error' | null
$formError  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
        $formStatus = 'error';
        $formError  = 'กรุณากรอกข้อมูลให้ครบทุกช่อง';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formStatus = 'error';
        $formError  = 'รูปแบบอีเมลไม่ถูกต้อง';
    } else {
        $entry = sprintf(
            "[%s] %s <%s>: %s\n",
            date('Y-m-d H:i:s'),
            $name,
            $email,
            str_replace(["\r", "\n"], ' ', $message)
        );
        @file_put_contents(__DIR__ . '/contact-messages.log', $entry, FILE_APPEND | LOCK_EX);
        $formStatus = 'success';
    }
}
?>
<!DOCTYPE html>
<html lang="th" class="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FAQ & ติดต่อเรา — Neon Festival</title>
<link rel="stylesheet" href="styles.css">
<style>
  @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Anuphan:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap');
  body{ font-family:'Outfit','Anuphan',sans-serif; background:#090514; }
  .mono{ font-family:'JetBrains Mono',monospace; }
  .glass{ background:rgba(19,13,38,.85); backdrop-filter:blur(20px); border:1px solid rgba(255,0,127,.15); }
  details > summary{ list-style:none; cursor:pointer; }
  details > summary::-webkit-details-marker{ display:none; }
  details[open] .chev{ transform:rotate(180deg); }
</style>
</head>
<body class="text-white">

<header class="sticky top-0 z-50 border-b border-neon-pink/20 bg-neon-darkBg/85 backdrop-blur-xl">
  <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
    <a href="landing.php" class="flex items-center gap-2.5">
      <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-neon-pink to-neon-blue flex items-center justify-center font-black text-sm text-black">N</div>
      <span class="text-sm font-black tracking-widest uppercase">Neon Festival</span>
    </a>
    <a href="landing.php" class="text-xs font-bold text-neon-blue hover:underline flex items-center gap-1"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-chevron-left"
  xmlns="http://www.w3.org/2000/svg"
  width="24"
  height="24"
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="2"
  stroke-linecap="round"
  stroke-linejoin="round"
>
  <path d="m15 18-6-6 6-6" />
</svg>
 กลับหน้าแรก</a>
  </div>
</header>

<section class="relative overflow-hidden border-b border-neon-pink/20">
  <div class="absolute inset-0" style="background:radial-gradient(circle at 20% 20%, rgba(255,0,127,.18) 0%, transparent 45%), radial-gradient(circle at 80% 70%, rgba(0,240,255,.14) 0%, transparent 45%);"></div>
  <div class="relative max-w-5xl mx-auto px-6 py-16 text-center">
    <span class="mono text-[11px] tracking-[0.3em] text-neon-yellow font-bold uppercase">Help Center</span>
    <h1 class="text-4xl md:text-5xl font-black mt-3">คำถามที่พบบ่อย &amp; ติดต่อเรา</h1>
    <p class="text-zinc-400 text-sm mt-3 max-w-lg mx-auto">ทุกสิ่งที่ควรรู้ก่อนจอง ก่อนเข้างาน และวิธีติดต่อทีมงานหากเจอปัญหา</p>
  </div>
</section>

<main class="max-w-5xl mx-auto px-6 py-16 grid md:grid-cols-[1fr_320px] gap-12">
  <!-- FAQ -->
  <section>
    <h2 class="text-xs font-black tracking-[0.3em] text-neon-blue uppercase mb-5">คำถามที่พบบ่อย</h2>
    <div class="space-y-3" id="faq-list">

      <details class="glass rounded-2xl px-5 py-4 group" open>
        <summary class="flex items-center justify-between font-bold text-sm">
          ต้องชำระเงินภายในเวลาเท่าไหร่หลังเลือกที่นั่ง?
          <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-chevron-down"
  xmlns="http://www.w3.org/2000/svg"
  width="24"
  height="24"
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="2"
  stroke-linecap="round"
  stroke-linejoin="round"
>
  <path d="m6 9 6 6 6-6" />
</svg>

        </summary>
        <p class="text-[13px] text-zinc-400 mt-3 leading-relaxed">ระบบจะให้เวลาชำระเงิน 5 นาทีหลังยืนยันเลือกที่นั่ง หากเกินเวลาที่กำหนด ที่นั่งจะถูกปล่อยคืนให้ผู้อื่นจองต่อโดยอัตโนมัติ</p>
      </details>

      <details class="glass rounded-2xl px-5 py-4 group">
        <summary class="flex items-center justify-between font-bold text-sm">
          โอนบัตรให้เพื่อนได้ไหม?
          <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-chevron-down"
  xmlns="http://www.w3.org/2000/svg"
  width="24"
  height="24"
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="2"
  stroke-linecap="round"
  stroke-linejoin="round"
>
  <path d="m6 9 6 6 6-6" />
</svg>

        </summary>
        <p class="text-[13px] text-zinc-400 mt-3 leading-relaxed">ได้ ไปที่แท็บ "ตั๋วของฉัน" เลือกบัตรที่ต้องการโอน แล้วกรอกเบอร์มือถือหรืออีเมลของผู้รับ ระบบจะส่งคำขอยืนยันไปยังผู้รับทันที</p>
      </details>

      <details class="glass rounded-2xl px-5 py-4 group">
        <summary class="flex items-center justify-between font-bold text-sm">
          ช่องทางชำระเงินมีอะไรบ้าง?
          <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-chevron-down"
  xmlns="http://www.w3.org/2000/svg"
  width="24"
  height="24"
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="2"
  stroke-linecap="round"
  stroke-linejoin="round"
>
  <path d="m6 9 6 6 6-6" />
</svg>

        </summary>
        <p class="text-[13px] text-zinc-400 mt-3 leading-relaxed">รองรับ PromptPay QR, บัตรเครดิต/เดบิต และวอลเล็ตในแอป โดย PromptPay เป็นช่องทางที่แนะนำเนื่องจากยืนยันผลไวที่สุด</p>
      </details>

      <details class="glass rounded-2xl px-5 py-4 group">
        <summary class="flex items-center justify-between font-bold text-sm">
          เข้างานต้องแสดงอะไรที่หน้าประตู?
          <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-chevron-down"
  xmlns="http://www.w3.org/2000/svg"
  width="24"
  height="24"
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="2"
  stroke-linecap="round"
  stroke-linejoin="round"
>
  <path d="m6 9 6 6 6-6" />
</svg>

        </summary>
        <p class="text-[13px] text-zinc-400 mt-3 leading-relaxed">แสดง QR Code จากหน้า "ดูตั๋วเข้างาน" ในแอปพร้อมบัตรประชาชนตัวจริงที่ตรงกับชื่อผู้จอง เจ้าหน้าที่จะสแกนเพื่อยืนยันสิทธิ์</p>
      </details>

      <details class="glass rounded-2xl px-5 py-4 group">
        <summary class="flex items-center justify-between font-bold text-sm">
          ขอคืนเงินหรือเปลี่ยนรอบได้หรือไม่?
          <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-chevron-down"
  xmlns="http://www.w3.org/2000/svg"
  width="24"
  height="24"
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="2"
  stroke-linecap="round"
  stroke-linejoin="round"
>
  <path d="m6 9 6 6 6-6" />
</svg>

        </summary>
        <p class="text-[13px] text-zinc-400 mt-3 leading-relaxed">บัตรที่ชำระเงินสำเร็จแล้วไม่สามารถคืนเงินได้ในทุกกรณี แต่สามารถเปลี่ยนรอบการแสดงได้ล่วงหน้าอย่างน้อย 72 ชั่วโมงก่อนงาน ผ่านทีมซัพพอร์ต</p>
      </details>

    </div>
  </section>

  <!-- CONTACT -->
  <aside class="space-y-6">
    <div class="glass rounded-2xl p-6">
      <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-4">ช่องทางติดต่อ</p>
      <div class="space-y-4 text-sm">
        <a href="#" class="flex items-center gap-3 hover:text-neon-pink transition"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-mail"
  xmlns="http://www.w3.org/2000/svg"
  width="24"
  height="24"
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="2"
  stroke-linecap="round"
  stroke-linejoin="round"
>
  <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7" />
  <rect x="2" y="4" width="20" height="16" rx="2" />
</svg>
 support@neonfestival.app</a>
        <a href="#" class="flex items-center gap-3 hover:text-neon-pink transition"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-phone"
  xmlns="http://www.w3.org/2000/svg"
  width="24"
  height="24"
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="2"
  stroke-linecap="round"
  stroke-linejoin="round"
>
  <path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384" />
</svg>
 02-123-4567 (09:00–21:00)</a>
        <a href="#" class="flex items-center gap-3 hover:text-neon-pink transition"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-message-circle"
  xmlns="http://www.w3.org/2000/svg"
  width="24"
  height="24"
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="2"
  stroke-linecap="round"
  stroke-linejoin="round"
>
  <path d="M2.992 16.342a2 2 0 0 1 .094 1.167l-1.065 3.29a1 1 0 0 0 1.236 1.168l3.413-.998a2 2 0 0 1 1.099.092 10 10 0 1 0-4.777-4.719" />
</svg>
 แชทสดในแอป</a>
      </div>
    </div>

    <form class="glass rounded-2xl p-6 space-y-4" method="post" action="faq-contact.php#contact-form">
      <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest">ส่งข้อความถึงทีมงาน</p>
      <input type="text" name="name" required placeholder="ชื่อของคุณ" value="<?= isset($name) ? htmlspecialchars($name) : '' ?>" class="w-full bg-black/40 border border-neon-pink/30 focus:border-neon-pink outline-none rounded-xl px-4 py-3 text-sm placeholder-zinc-500">
      <input type="email" name="email" required placeholder="อีเมลติดต่อกลับ" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" class="w-full bg-black/40 border border-neon-pink/30 focus:border-neon-pink outline-none rounded-xl px-4 py-3 text-sm placeholder-zinc-500">
      <textarea name="message" required rows="3" placeholder="รายละเอียดปัญหา" class="w-full bg-black/40 border border-neon-pink/30 focus:border-neon-pink outline-none rounded-xl px-4 py-3 text-sm placeholder-zinc-500"><?= isset($message) && $formStatus === 'error' ? htmlspecialchars($message) : '' ?></textarea>
      <button type="submit" name="contact_submit" value="1" class="w-full py-3 rounded-full font-black text-xs text-black bg-gradient-to-r from-neon-pink to-neon-blue shadow-neon-pink active:scale-95 transition">ส่งข้อความ</button>
      <?php if ($formStatus === 'success'): ?>
        <p id="sent-msg" class="text-[11px] text-neon-blue text-center">ส่งข้อความเรียบร้อย ทีมงานจะติดต่อกลับภายใน 24 ชม.</p>
      <?php elseif ($formStatus === 'error'): ?>
        <p id="sent-msg" class="text-[11px] text-neon-pink text-center"><?= htmlspecialchars($formError) ?></p>
      <?php endif; ?>
    </form>
  </aside>
</main>

<footer class="border-t border-white/10 py-10">
  <div class="max-w-5xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-4 text-[11px] text-zinc-500">
    <span>© <?= date('Y') ?> Neon Festival · The Concert App</span>
    <div class="flex gap-5">
      <a href="design-system.php" class="hover:text-neon-pink">Design System</a>
      <a href="ticket-app.php" class="hover:text-neon-pink">Ticket App</a>
      <a href="landing.php" class="hover:text-neon-pink">Landing</a>
      <a href="artist-profile.php" class="hover:text-neon-pink">Artist Profile</a>
    </div>
  </div>
</footer>

<script></script>
</body>
</html>
