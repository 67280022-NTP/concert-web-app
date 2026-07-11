<?php
// Lineup data now lives server-side. In production this would come from a
// database (e.g. `SELECT * FROM lineup ORDER BY sort_order`); for this build
// it's a static PHP array so the grid below can be rendered on the server.
$bands = [
    ['name' => "Siam Indie Carnival",       'genre' => 'Indie Pop & Rock',           'tag' => 'แนะนำสุดฮิต',     'color' => 'pink'],
    ['name' => "Neon Symphonica",           'genre' => 'Synthwave Orchestral',       'tag' => 'สัมผัสระทารดา',   'color' => 'blue'],
    ['name' => "L'Amour Electro Opera",     'genre' => 'Techno Opera',               'tag' => 'ตั๋วรอบ VIP แพง', 'color' => 'purple'],
    ['name' => "Acid Jazz Collective",      'genre' => 'Contemporary Acid Jazz',     'tag' => 'ใกล้ล้นแล้ว',     'color' => 'yellow'],
    ['name' => "The Aurora Dreams",         'genre' => 'Neo-Ambient Pop',            'tag' => 'จองด่วนแนะนำ',    'color' => 'blue'],
    ['name' => "Vibrant Strings Quartet",   'genre' => 'Classic-Crossover EDM',      'tag' => 'เร็ว ๆ นี้',       'color' => 'pink'],
];

$colorMap = [
    'pink'   => ['border-neon-pink',   'text-neon-pink',   'bg-neon-pink/10'],
    'blue'   => ['border-neon-blue',   'text-neon-blue',   'bg-neon-blue/10'],
    'yellow' => ['border-neon-yellow', 'text-neon-yellow', 'bg-neon-yellow/10'],
    'purple' => ['border-neon-purple', 'text-white',       'bg-white/10'],
];
?>
<!DOCTYPE html>
<html lang="th" class="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Neon Festival 2026 — 10 Mega Lineups</title>
<link rel="stylesheet" href="styles.css">
<style>
  @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Anuphan:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap');
  body{ font-family:'Outfit','Anuphan',sans-serif; background:#090514; }
  .mono{ font-family:'JetBrains Mono',monospace; }
  .glass{ background:rgba(19,13,38,.85); backdrop-filter:blur(20px); border:1px solid rgba(255,0,127,.15); }
  .glow-bg::before{ content:""; position:absolute; inset:0; background:
    radial-gradient(circle at 12% 15%, rgba(255,0,127,.20) 0%, transparent 45%),
    radial-gradient(circle at 88% 30%, rgba(0,240,255,.16) 0%, transparent 45%),
    radial-gradient(circle at 50% 90%, rgba(123,44,191,.20) 0%, transparent 50%);
    pointer-events:none;
  }
  .marquee{ animation:mq 22s linear infinite; }
  @keyframes mq{ from{transform:translateX(0)} to{transform:translateX(-50%)} }
</style>
</head>
<body class="text-white">

<header class="sticky top-0 z-50 border-b border-neon-pink/20 bg-neon-darkBg/85 backdrop-blur-xl">
  <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
    <a href="#" class="flex items-center gap-2.5">
      <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-neon-pink to-neon-blue flex items-center justify-center font-black text-sm text-black">N</div>
      <span class="text-sm font-black tracking-widest uppercase">Neon Festival</span>
    </a>
    <nav class="hidden md:flex items-center gap-8 text-xs font-bold uppercase tracking-wider text-zinc-400">
      <a href="#lineup" class="hover:text-neon-pink">Lineup</a>
      <a href="#tickets" class="hover:text-neon-pink">Tickets</a>
      <a href="#about" class="hover:text-neon-pink">About</a>
      <a href="faq-contact.php" class="hover:text-neon-pink">FAQ</a>
    </nav>
    <a href="#tickets" class="px-5 py-2.5 rounded-full font-black text-xs text-black bg-gradient-to-r from-neon-pink to-neon-blue shadow-neon-pink">จองบัตรเลย</a>
  </div>
</header>

<!-- HERO -->
<section class="relative overflow-hidden glow-bg">
  <div class="relative max-w-7xl mx-auto px-6 pt-20 pb-24 text-center">
    <span class="mono text-[11px] tracking-[0.35em] text-neon-yellow font-bold uppercase">18–19 October 2026 · Stadium Arena Ground</span>
    <h1 class="text-5xl md:text-8xl font-black mt-5 leading-[0.95] tracking-tight">
      <span class="bg-gradient-to-r from-neon-pink via-white to-neon-blue bg-clip-text text-transparent">NEON</span><br>
      FESTIVAL <span class="text-2xl md:text-4xl align-top">'26</span>
    </h1>
    <p class="text-zinc-400 max-w-xl mx-auto mt-6 text-sm md:text-base leading-relaxed">
      10 เมกะไลน์อัพ บนเวทีเดียว 2 คืนรวด — จากอินดี้ป็อปสู่เทคโนโอเปร่า
      สัมผัสประสบการณ์แสงสีเสียงที่คุณไม่เคยเจอที่ไหนมาก่อน
    </p>
    <div class="flex flex-wrap gap-4 justify-center mt-9">
      <a href="#tickets" class="px-8 py-3.5 rounded-full font-black text-sm text-black bg-gradient-to-r from-neon-pink to-neon-blue shadow-neon-pink active:scale-95 transition">ซื้อบัตรตอนนี้ →</a>
      <a href="#lineup" class="px-8 py-3.5 rounded-full font-bold text-sm border-2 border-white/25 hover:border-neon-blue transition">ดูไลน์อัพทั้งหมด</a>
    </div>

    <!-- countdown -->
    <div class="flex justify-center gap-3 md:gap-5 mt-14">
      <div class="glass rounded-2xl px-5 py-4 w-20 md:w-24"><p class="text-2xl md:text-3xl font-black">98</p><p class="text-[9px] text-zinc-500 uppercase tracking-widest mt-1">วัน</p></div>
      <div class="glass rounded-2xl px-5 py-4 w-20 md:w-24"><p class="text-2xl md:text-3xl font-black text-neon-pink">14</p><p class="text-[9px] text-zinc-500 uppercase tracking-widest mt-1">ชม.</p></div>
      <div class="glass rounded-2xl px-5 py-4 w-20 md:w-24"><p class="text-2xl md:text-3xl font-black text-neon-blue">27</p><p class="text-[9px] text-zinc-500 uppercase tracking-widest mt-1">นาที</p></div>
      <div class="glass rounded-2xl px-5 py-4 w-20 md:w-24"><p class="text-2xl md:text-3xl font-black text-neon-yellow">05</p><p class="text-[9px] text-zinc-500 uppercase tracking-widest mt-1">วิ</p></div>
    </div>
  </div>

  <!-- marquee -->
  <div class="border-y border-neon-pink/20 bg-neon-cardBg/70 py-3 overflow-hidden whitespace-nowrap">
    <div class="marquee inline-block mono text-xs tracking-widest text-zinc-400 uppercase">
      Siam Indie Carnival • Neon Symphonica • L'Amour Electro Opera • Acid Jazz Collective • The Aurora Dreams • Vibrant Strings Quartet • Cosmic Choral Echoes •
      Siam Indie Carnival • Neon Symphonica • L'Amour Electro Opera • Acid Jazz Collective • The Aurora Dreams • Vibrant Strings Quartet • Cosmic Choral Echoes •
    </div>
  </div>
</section>

<!-- ABOUT -->
<section id="about" class="max-w-7xl mx-auto px-6 py-24 grid md:grid-cols-2 gap-12 items-center">
  <div>
    <span class="mono text-[11px] tracking-[0.3em] text-neon-blue font-bold uppercase">About the Festival</span>
    <h2 class="text-3xl md:text-4xl font-extrabold mt-3 mb-5">เทศกาลดนตรีที่รวมทุกแนวไว้ในค่ำคืนเดียว</h2>
    <p class="text-zinc-400 text-sm leading-relaxed mb-4">
      Neon Festival คือพื้นที่ทดลองเสียงดนตรีข้ามแนว จากซินธ์เวฟออร์เคสตรา ไปจนถึงคอรัสโปรเกรสซีฟ
      ออกแบบเวทีและแสงไฟให้กลมกลืนกับทุกอารมณ์เพลง เพื่อมอบประสบการณ์ที่จดจำได้ทั้งสองคืน
    </p>
    <div class="grid grid-cols-3 gap-4 mt-8">
      <div><p class="text-2xl font-black text-neon-pink">10</p><p class="text-[10px] text-zinc-500 uppercase tracking-wider mt-1">ไลน์อัพ</p></div>
      <div><p class="text-2xl font-black text-neon-blue">2</p><p class="text-[10px] text-zinc-500 uppercase tracking-wider mt-1">คืนการแสดง</p></div>
      <div><p class="text-2xl font-black text-neon-yellow">3</p><p class="text-[10px] text-zinc-500 uppercase tracking-wider mt-1">โซนที่นั่ง</p></div>
    </div>
  </div>
  <div class="relative">
    <div class="aspect-[4/3] rounded-3xl glass flex items-center justify-center shadow-glow-multi">
      <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-radio"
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
  <path d="M16.247 7.761a6 6 0 0 1 0 8.478" />
  <path d="M19.075 4.933a10 10 0 0 1 0 14.134" />
  <path d="M4.925 19.067a10 10 0 0 1 0-14.134" />
  <path d="M7.753 16.239a6 6 0 0 1 0-8.478" />
  <circle cx="12" cy="12" r="2" />
</svg>

    </div>
  </div>
</section>

<!-- LINEUP -->
<section id="lineup" class="max-w-7xl mx-auto px-6 py-16">
  <div class="flex items-end justify-between mb-8">
    <div>
      <span class="mono text-[11px] tracking-[0.3em] text-neon-yellow font-bold uppercase">10 Mega Lineups</span>
      <h2 class="text-3xl md:text-4xl font-extrabold mt-2">เลือกศิลปินที่คุณห้ามพลาด</h2>
    </div>
    <a href="ticket-app.php" class="hidden md:inline text-xs font-bold text-neon-blue hover:underline">จองบัตรในแอป →</a>
  </div>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5" id="lineup-grid">
<?php foreach ($bands as $b):
    $cc = $colorMap[$b['color']] ?? $colorMap['pink']; ?>
    <div class="glass rounded-2xl p-5 border-t-4 <?= $cc[0] ?> hover:-translate-y-1 transition">
      <div class="flex items-center justify-between mb-4">
        <div class="w-10 h-10 rounded-xl <?= $cc[2] ?> flex items-center justify-center <?= $cc[1] ?>">
          <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
        </div>
        <span class="text-[9px] font-bold <?= $cc[1] ?> <?= $cc[2] ?> border <?= $cc[0] ?>/40 rounded-full px-3 py-1"><?= htmlspecialchars($b['tag']) ?></span>
      </div>
      <p class="font-bold text-sm"><?= htmlspecialchars($b['name']) ?></p>
      <p class="text-[11px] text-zinc-500 mt-0.5"><?= htmlspecialchars($b['genre']) ?></p>
    </div>
<?php endforeach; ?>
  </div>
</section>

<!-- TICKETS -->
<section id="tickets" class="max-w-7xl mx-auto px-6 py-20">
  <div class="text-center mb-12">
    <span class="mono text-[11px] tracking-[0.3em] text-neon-blue font-bold uppercase">Ticket Zones</span>
    <h2 class="text-3xl md:text-4xl font-extrabold mt-2">เลือกโซนที่นั่งของคุณ</h2>
  </div>
  <div class="grid md:grid-cols-3 gap-6">
    <div class="glass rounded-3xl p-8 border-t-4 border-t-neon-pink">
      <p class="text-xs font-black text-neon-pink uppercase tracking-widest">Zone VIP</p>
      <p class="text-4xl font-black mt-3">6,480 <span class="text-sm font-bold text-zinc-500">THB</span></p>
      <p class="text-xs text-zinc-400 mt-2">ที่นั่ง Premium ใกล้เวทีที่สุด พร้อมพื้นที่พักผ่อน VIP Lounge</p>
      <a href="ticket-app.php" class="block text-center mt-6 py-3 rounded-full font-black text-xs text-black bg-gradient-to-r from-neon-pink to-neon-blue">เลือกโซนนี้</a>
    </div>
    <div class="rounded-3xl p-8 border-2 border-neon-blue bg-neon-blue/5 relative">
      <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-neon-blue text-black text-[9px] font-black px-3 py-1 rounded-full uppercase">ยอดนิยม</span>
      <p class="text-xs font-black text-neon-blue uppercase tracking-widest">Zone GA</p>
      <p class="text-4xl font-black mt-3">5,000 <span class="text-sm font-bold text-zinc-500">THB</span></p>
      <p class="text-xs text-zinc-400 mt-2">ยืนชมแบบใกล้ชิด บรรยากาศเต็มที่ตลอดการแสดง</p>
      <a href="ticket-app.php" class="block text-center mt-6 py-3 rounded-full font-black text-xs text-black bg-neon-blue">เลือกโซนนี้</a>
    </div>
    <div class="glass rounded-3xl p-8 border-t-4 border-t-neon-yellow">
      <p class="text-xs font-black text-neon-yellow uppercase tracking-widest">Zone DE</p>
      <p class="text-4xl font-black mt-3">2,800 <span class="text-sm font-bold text-zinc-500">THB</span></p>
      <p class="text-xs text-zinc-400 mt-2">โซนประหยัด วิวกว้าง เหมาะกับกลุ่มเพื่อนจำนวนมาก</p>
      <a href="ticket-app.php" class="block text-center mt-6 py-3 rounded-full font-black text-xs text-black bg-neon-yellow">เลือกโซนนี้</a>
    </div>
  </div>
</section>

<!-- FAQ TEASER -->
<section class="max-w-7xl mx-auto px-6 py-20">
  <div class="glass rounded-3xl p-10 md:p-14 flex flex-col md:flex-row items-center justify-between gap-8">
    <div>
      <h3 class="text-2xl md:text-3xl font-extrabold">ยังมีคำถามอยู่ไหม?</h3>
      <p class="text-zinc-400 text-sm mt-2">ดูคำถามที่พบบ่อยเกี่ยวกับการจอง การเข้างาน และการโอนตั๋ว</p>
    </div>
    <a href="faq-contact.php" class="px-8 py-3.5 rounded-full font-black text-sm text-black bg-gradient-to-r from-neon-pink to-neon-blue whitespace-nowrap">ไปหน้า FAQ →</a>
  </div>
</section>

<footer class="border-t border-white/10 py-10">
  <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-4 text-[11px] text-zinc-500">
    <span>© <?= date('Y') ?> Neon Festival · The Concert App</span>
    <div class="flex gap-5">
      <a href="design-system.php" class="hover:text-neon-pink">Design System</a>
      <a href="ticket-app.php" class="hover:text-neon-pink">Ticket App</a>
      <a href="artist-profile.php" class="hover:text-neon-pink">Artist Profile</a>
      <a href="faq-contact.php" class="hover:text-neon-pink">FAQ</a>
    </div>
  </div>
</footer>

</body>
</html>
