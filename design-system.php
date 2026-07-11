<!DOCTYPE html>
<html lang="th" class="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Neon Festival — Design System</title>
<link rel="stylesheet" href="styles.css">
<style>
  @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Anuphan:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap');
  body{ font-family:'Outfit','Anuphan',sans-serif; background:#090514; }
  .mono{ font-family:'JetBrains Mono', monospace; }
  .glass{ background:rgba(19,13,38,.85); backdrop-filter:blur(20px); border:1px solid rgba(255,0,127,.2); }
  .section-nav a.active{ color:#ff007f; border-color:#ff007f; }
  .swatch{ transition:transform .15s ease; }
  .swatch:hover{ transform:translateY(-3px); }
  ::selection{ background:#ff007f; color:#fff; }
  .checker{
    background-image: linear-gradient(45deg,#1a1330 25%,transparent 25%),linear-gradient(-45deg,#1a1330 25%,transparent 25%),linear-gradient(45deg,transparent 75%,#1a1330 75%),linear-gradient(-45deg,transparent 75%,#1a1330 75%);
    background-size:16px 16px; background-position:0 0,0 8px,8px -8px,-8px 0;
  }
  html{ scroll-behavior:smooth; }
</style>
</head>
<body class="text-white">

<!-- TOP NAV -->
<header class="sticky top-0 z-50 border-b border-neon-pink/20 bg-neon-darkBg/90 backdrop-blur-xl">
  <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
    <div class="flex items-center gap-3">
      <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-neon-pink to-neon-blue flex items-center justify-center font-black text-sm text-black">N</div>
      <div>
        <h1 class="text-sm font-black tracking-widest uppercase">Neon Festival</h1>
        <p class="text-[10px] text-neon-blue font-bold tracking-widest uppercase">Design System v1.0</p>
      </div>
    </div>
    <nav class="hidden md:flex gap-6 text-xs font-bold uppercase tracking-wider text-zinc-400 section-nav">
      <a href="#colors" class="hover:text-neon-pink border-b-2 border-transparent pb-1">Colors</a>
      <a href="#type" class="hover:text-neon-pink border-b-2 border-transparent pb-1">Typography</a>
      <a href="#spacing" class="hover:text-neon-pink border-b-2 border-transparent pb-1">Spacing</a>
      <a href="#buttons" class="hover:text-neon-pink border-b-2 border-transparent pb-1">Buttons</a>
      <a href="#badges" class="hover:text-neon-pink border-b-2 border-transparent pb-1">Badges</a>
      <a href="#cards" class="hover:text-neon-pink border-b-2 border-transparent pb-1">Cards</a>
      <a href="#forms" class="hover:text-neon-pink border-b-2 border-transparent pb-1">Forms</a>
      <a href="#nav" class="hover:text-neon-pink border-b-2 border-transparent pb-1">Navigation</a>
      <a href="#icons" class="hover:text-neon-pink border-b-2 border-transparent pb-1">Icons</a>
    </nav>
  </div>
</header>

<!-- HERO -->
<section class="relative overflow-hidden border-b border-neon-pink/20">
  <div class="absolute inset-0" style="background: radial-gradient(circle at 15% 20%, rgba(255,0,127,.18) 0%, transparent 45%), radial-gradient(circle at 85% 60%, rgba(0,240,255,.15) 0%, transparent 45%);"></div>
  <div class="relative max-w-7xl mx-auto px-6 py-20">
    <span class="mono text-[11px] tracking-[0.3em] text-neon-yellow font-bold uppercase">Style Guide / เอกสารระบบดีไซน์</span>
    <h2 class="text-4xl md:text-6xl font-black mt-3 leading-[1.05]">
      <span class="bg-gradient-to-r from-neon-pink to-neon-blue bg-clip-text text-transparent">Design System</span><br>
      สำหรับแอปพลิเคชัน The Concert
    </h2>
    <p class="text-zinc-400 max-w-2xl mt-5 text-sm leading-relaxed">
      รวบรวม Design Token, สี, ตัวอักษร, ระยะห่าง และคอมโพเนนต์ทั้งหมดที่สกัดมาจาก Template
      "The Concert — AI Planner &amp; Direct Ticket" (งานครั้งที่ 7) ธีม <b class="text-white">Neon Festival</b>
      เพื่อใช้เป็นมาตรฐานอ้างอิงในการออกแบบหน้าเว็บใหม่ทุกหน้าให้ไปในทิศทางเดียวกัน
    </p>
    <div class="flex flex-wrap gap-3 mt-8">
      <span class="px-4 py-2 rounded-full glass text-[11px] font-bold text-neon-pink border border-neon-pink/40">Dark-first UI</span>
      <span class="px-4 py-2 rounded-full glass text-[11px] font-bold text-neon-blue border border-neon-blue/40">Glassmorphism</span>
      <span class="px-4 py-2 rounded-full glass text-[11px] font-bold text-neon-yellow border border-neon-yellow/40">Neon Glow Accents</span>
      <span class="px-4 py-2 rounded-full glass text-[11px] font-bold text-white border border-white/20">Rounded / Pill shapes</span>
    </div>
  </div>
</section>

<main class="max-w-7xl mx-auto px-6 py-16 space-y-24">

  <!-- COLORS -->
  <section id="colors">
    <h3 class="text-xs font-black tracking-[0.3em] text-neon-blue uppercase mb-2">01 — Color</h3>
    <h4 class="text-2xl font-extrabold mb-8">Palette &amp; การใช้งาน</h4>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
      <div class="swatch rounded-2xl overflow-hidden border border-white/10">
        <div class="h-24" style="background:#ff007f"></div>
        <div class="p-3 bg-neon-cardBg"><p class="text-xs font-bold">Neon Pink</p><p class="mono text-[10px] text-zinc-400">#ff007f</p><p class="text-[10px] text-zinc-500 mt-1">สีหลัก / CTA / Live badge</p></div>
      </div>
      <div class="swatch rounded-2xl overflow-hidden border border-white/10">
        <div class="h-24" style="background:#b5005a"></div>
        <div class="p-3 bg-neon-cardBg"><p class="text-xs font-bold">Pink Dark</p><p class="mono text-[10px] text-zinc-400">#b5005a</p><p class="text-[10px] text-zinc-500 mt-1">Hover / Gradient end</p></div>
      </div>
      <div class="swatch rounded-2xl overflow-hidden border border-white/10">
        <div class="h-24" style="background:#00f0ff"></div>
        <div class="p-3 bg-neon-cardBg"><p class="text-xs font-bold">Neon Blue</p><p class="mono text-[10px] text-zinc-400">#00f0ff</p><p class="text-[10px] text-zinc-500 mt-1">Secondary / ลิงก์ / Info</p></div>
      </div>
      <div class="swatch rounded-2xl overflow-hidden border border-white/10">
        <div class="h-24" style="background:#008b99"></div>
        <div class="p-3 bg-neon-cardBg"><p class="text-xs font-bold">Blue Dark</p><p class="mono text-[10px] text-zinc-400">#008b99</p><p class="text-[10px] text-zinc-500 mt-1">Gradient end / Shadow</p></div>
      </div>
      <div class="swatch rounded-2xl overflow-hidden border border-white/10">
        <div class="h-24" style="background:#ccff00"></div>
        <div class="p-3 bg-neon-cardBg"><p class="text-xs font-bold text-black bg-neon-yellow px-1 inline-block rounded">Neon Yellow</p><p class="mono text-[10px] text-zinc-400 mt-1">#ccff00</p><p class="text-[10px] text-zinc-500 mt-1">คำเตือน / Highlight / AI</p></div>
      </div>
      <div class="swatch rounded-2xl overflow-hidden border border-white/10">
        <div class="h-24" style="background:#7b2cbf"></div>
        <div class="p-3 bg-neon-cardBg"><p class="text-xs font-bold">Festival Purple</p><p class="mono text-[10px] text-zinc-400">#7b2cbf</p><p class="text-[10px] text-zinc-500 mt-1">Accent รอง / Decoration</p></div>
      </div>
      <div class="swatch rounded-2xl overflow-hidden border border-white/10">
        <div class="h-24 checker" style="background-color:#090514"></div>
        <div class="p-3 bg-neon-cardBg"><p class="text-xs font-bold">Dark BG</p><p class="mono text-[10px] text-zinc-400">#090514</p><p class="text-[10px] text-zinc-500 mt-1">พื้นหลังหลักของแอป</p></div>
      </div>
      <div class="swatch rounded-2xl overflow-hidden border border-white/10">
        <div class="h-24" style="background:#130d26"></div>
        <div class="p-3 bg-neon-cardBg"><p class="text-xs font-bold">Card BG</p><p class="mono text-[10px] text-zinc-400">#130d26</p><p class="text-[10px] text-zinc-500 mt-1">พื้นหลังการ์ด / Panel</p></div>
      </div>
    </div>

    <div class="glass rounded-2xl p-6">
      <p class="text-xs font-bold text-neon-yellow uppercase tracking-wider mb-3">Gradient หลัก</p>
      <div class="h-14 rounded-xl" style="background:linear-gradient(135deg,#ff007f 0%,#00f0ff 100%)"></div>
      <p class="mono text-[11px] text-zinc-400 mt-2">linear-gradient(135deg, #ff007f 0%, #00f0ff 100%)</p>
      <p class="text-[11px] text-zinc-500 mt-1">ใช้กับปุ่มหลัก, โลโก้, ข้อความหัวข้อสำคัญ (text-neon-gradient)</p>
    </div>
  </section>

  <!-- TYPOGRAPHY -->
  <section id="type">
    <h3 class="text-xs font-black tracking-[0.3em] text-neon-blue uppercase mb-2">02 — Typography</h3>
    <h4 class="text-2xl font-extrabold mb-8">ตัวอักษรและสเกล</h4>
    <div class="grid md:grid-cols-3 gap-4 mb-8">
      <div class="glass rounded-2xl p-5">
        <p class="text-3xl font-extrabold" style="font-family:'Outfit'">Outfit</p>
        <p class="text-[11px] text-zinc-400 mt-2">Display / Heading / ตัวเลขราคา — น้ำหนัก 400–900</p>
      </div>
      <div class="glass rounded-2xl p-5">
        <p class="text-3xl font-extrabold" style="font-family:'Anuphan'">อนุพันธ์ Anuphan</p>
        <p class="text-[11px] text-zinc-400 mt-2">รองรับภาษาไทย ใช้คู่กับ Outfit ทุกที่ที่มีข้อความไทย</p>
      </div>
      <div class="glass rounded-2xl p-5">
        <p class="text-3xl font-extrabold" style="font-family:'Plus Jakarta Sans'">Jakarta Sans</p>
        <p class="text-[11px] text-zinc-400 mt-2">ฟอนต์รอง / เนื้อหาย่อยที่ต้องการความเป็นทางการขึ้น</p>
      </div>
    </div>
    <div class="glass rounded-2xl divide-y divide-white/10">
      <div class="p-5 flex items-baseline justify-between gap-4"><span class="text-5xl font-black">Aa 96/900</span><span class="mono text-[10px] text-zinc-500">text-5xl · font-black · Hero title</span></div>
      <div class="p-5 flex items-baseline justify-between gap-4"><span class="text-3xl font-extrabold">Aa 30/800</span><span class="mono text-[10px] text-zinc-500">text-3xl · font-extrabold · Section title</span></div>
      <div class="p-5 flex items-baseline justify-between gap-4"><span class="text-base font-bold">Aa 16/700</span><span class="mono text-[10px] text-zinc-500">text-base · font-bold · Card title</span></div>
      <div class="p-5 flex items-baseline justify-between gap-4"><span class="text-sm font-medium text-zinc-300">Aa 14/500</span><span class="mono text-[10px] text-zinc-500">text-sm · font-medium · Body</span></div>
      <div class="p-5 flex items-baseline justify-between gap-4"><span class="text-[10px] font-black uppercase tracking-widest text-neon-yellow">Aa 10/900 Eyebrow</span><span class="mono text-[10px] text-zinc-500">text-[10px] · uppercase · tracking-widest · Label</span></div>
    </div>
  </section>

  <!-- SPACING & RADIUS -->
  <section id="spacing">
    <h3 class="text-xs font-black tracking-[0.3em] text-neon-blue uppercase mb-2">03 — Spacing &amp; Radius</h3>
    <h4 class="text-2xl font-extrabold mb-8">ระยะห่างและความโค้ง</h4>
    <div class="grid md:grid-cols-2 gap-6">
      <div class="glass rounded-2xl p-6">
        <p class="text-xs font-bold text-neon-yellow uppercase tracking-wider mb-4">Spacing scale (base 4px)</p>
        <div class="space-y-2">
          <div class="flex items-center gap-3"><div class="h-3 bg-neon-pink rounded" style="width:8px"></div><span class="mono text-[10px] text-zinc-400">2 · 8px · gap-2</span></div>
          <div class="flex items-center gap-3"><div class="h-3 bg-neon-pink rounded" style="width:16px"></div><span class="mono text-[10px] text-zinc-400">4 · 16px · p-4</span></div>
          <div class="flex items-center gap-3"><div class="h-3 bg-neon-pink rounded" style="width:24px"></div><span class="mono text-[10px] text-zinc-400">6 · 24px · p-6</span></div>
          <div class="flex items-center gap-3"><div class="h-3 bg-neon-pink rounded" style="width:40px"></div><span class="mono text-[10px] text-zinc-400">10 · 40px · py-10</span></div>
          <div class="flex items-center gap-3"><div class="h-3 bg-neon-pink rounded" style="width:64px"></div><span class="mono text-[10px] text-zinc-400">16 · 64px · py-16</span></div>
        </div>
      </div>
      <div class="glass rounded-2xl p-6">
        <p class="text-xs font-bold text-neon-yellow uppercase tracking-wider mb-4">Border radius</p>
        <div class="flex items-end gap-4">
          <div class="text-center"><div class="w-14 h-14 bg-neon-blue/20 border border-neon-blue" style="border-radius:8px"></div><p class="mono text-[9px] text-zinc-400 mt-1">rounded-xl</p></div>
          <div class="text-center"><div class="w-14 h-14 bg-neon-blue/20 border border-neon-blue" style="border-radius:16px"></div><p class="mono text-[9px] text-zinc-400 mt-1">rounded-2xl</p></div>
          <div class="text-center"><div class="w-14 h-14 bg-neon-blue/20 border border-neon-blue" style="border-radius:24px"></div><p class="mono text-[9px] text-zinc-400 mt-1">rounded-3xl</p></div>
          <div class="text-center"><div class="w-14 h-14 bg-neon-blue/20 border border-neon-blue rounded-full"></div><p class="mono text-[9px] text-zinc-400 mt-1">rounded-full</p></div>
        </div>
        <p class="text-xs font-bold text-neon-yellow uppercase tracking-wider mb-3 mt-6">Glow shadow</p>
        <div class="flex gap-4">
          <div class="w-14 h-14 rounded-2xl bg-neon-cardBg shadow-neon-pink"></div>
          <div class="w-14 h-14 rounded-2xl bg-neon-cardBg shadow-neon-blue"></div>
          <div class="w-14 h-14 rounded-2xl bg-neon-cardBg shadow-neon-yellow"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- BUTTONS -->
  <section id="buttons">
    <h3 class="text-xs font-black tracking-[0.3em] text-neon-blue uppercase mb-2">04 — Buttons</h3>
    <h4 class="text-2xl font-extrabold mb-8">ปุ่มกด</h4>
    <div class="glass rounded-2xl p-8 flex flex-wrap items-center gap-4">
      <button class="px-6 py-3 rounded-full font-black text-sm text-black bg-gradient-to-r from-neon-pink to-neon-blue shadow-neon-pink active:scale-95 transition">ปุ่มหลัก Primary</button>
      <button class="px-6 py-3 rounded-full font-bold text-sm text-white border-2 border-neon-pink hover:bg-neon-pink/10 transition">ปุ่มรอง Outline</button>
      <button class="px-6 py-3 rounded-full font-bold text-sm text-neon-yellow bg-neon-yellow/10 border border-neon-yellow/40 hover:bg-neon-yellow/20 transition">ปุ่มเน้น Accent</button>
      <button class="px-6 py-3 rounded-full font-bold text-sm text-zinc-400 hover:text-white transition">Ghost / Text</button>
      <button class="w-11 h-11 rounded-xl flex items-center justify-center border border-white/15 text-neon-blue hover:bg-white/10 transition"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-bell"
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
  <path d="M10.268 21a2 2 0 0 0 3.464 0" />
  <path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326" />
</svg>
</button>
      <button disabled class="px-6 py-3 rounded-full font-bold text-sm text-zinc-600 bg-white/5 border border-white/10 cursor-not-allowed">Disabled</button>
    </div>
  </section>

  <!-- BADGES -->
  <section id="badges">
    <h3 class="text-xs font-black tracking-[0.3em] text-neon-blue uppercase mb-2">05 — Badges &amp; Tags</h3>
    <h4 class="text-2xl font-extrabold mb-8">ป้ายสถานะ</h4>
    <div class="glass rounded-2xl p-8 flex flex-wrap items-center gap-3">
      <span class="text-[9px] font-mono text-neon-pink bg-black/60 border border-neon-pink/40 rounded-full px-2.5 py-1 flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-neon-pink animate-pulse"></span> LIVE RESERVING</span>
      <span class="bg-neon-pink text-white text-[10px] font-extrabold tracking-widest px-2.5 py-1 rounded uppercase">GENRE: INDIE ROCK</span>
      <span class="bg-neon-yellow text-black text-[10px] font-extrabold px-2.5 py-1 rounded">NEW</span>
      <span class="text-[10px] font-bold text-neon-blue border border-neon-blue/40 rounded-full px-3 py-1">RECOMMENDED</span>
      <span class="text-[10px] font-bold text-green-400 flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-green-400"></span> พร้อมใช้งาน</span>
      <span class="text-[10px] font-bold text-zinc-500 flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-zinc-600"></span> Occupied / เต็ม</span>
    </div>
  </section>

  <!-- CARDS -->
  <section id="cards">
    <h3 class="text-xs font-black tracking-[0.3em] text-neon-blue uppercase mb-2">06 — Cards</h3>
    <h4 class="text-2xl font-extrabold mb-8">การ์ดคอมโพเนนต์</h4>
    <div class="grid md:grid-cols-3 gap-5">
      <div class="glass rounded-2xl p-4 border-t-4 border-t-neon-pink">
        <p class="text-sm font-bold">Siam Indie Carnival</p>
        <p class="text-[11px] text-zinc-400">Indie Pop &amp; Rock</p>
        <span class="inline-block mt-3 text-[9px] font-bold text-neon-pink bg-neon-pink/10 border border-neon-pink/40 rounded-full px-3 py-1">แนะนำสุดฮิต</span>
      </div>
      <div class="rounded-2xl p-4 border-2 border-neon-blue bg-neon-blue/5">
        <p class="text-[9px] font-black text-neon-blue uppercase">Zone GA · Selected</p>
        <p class="text-lg font-black mt-1">5,000 THB</p>
        <p class="text-[11px] text-zinc-400">ยืนโซนทั่วไป</p>
      </div>
      <div class="glass rounded-2xl p-4 flex items-center gap-3">
        <div class="w-12 h-12 rounded-xl bg-neon-pink/10 border border-neon-pink/30 flex items-center justify-center text-neon-pink"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-qr-code"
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
  <rect width="5" height="5" x="3" y="3" rx="1" />
  <rect width="5" height="5" x="16" y="3" rx="1" />
  <rect width="5" height="5" x="3" y="16" rx="1" />
  <path d="M21 16h-3a2 2 0 0 0-2 2v3" />
  <path d="M21 21v.01" />
  <path d="M12 7v3a2 2 0 0 1-2 2H7" />
  <path d="M3 12h.01" />
  <path d="M12 3h.01" />
  <path d="M12 16v.01" />
  <path d="M16 12h1" />
  <path d="M21 12v.01" />
  <path d="M12 21v-1" />
</svg>
</div>
        <div>
          <p class="text-xs font-bold">GA Ticket</p>
          <p class="text-[10px] text-zinc-500">CODE: #TC-56441</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FORMS -->
  <section id="forms">
    <h3 class="text-xs font-black tracking-[0.3em] text-neon-blue uppercase mb-2">07 — Form Elements</h3>
    <h4 class="text-2xl font-extrabold mb-8">อินพุตและตัวเลือก</h4>
    <div class="glass rounded-2xl p-8 grid md:grid-cols-2 gap-6">
      <div>
        <label class="text-[10px] font-bold text-zinc-400 uppercase tracking-wider">Text input</label>
        <input type="text" placeholder="เบอร์มือถือ หรือ อีเมล" class="mt-2 w-full bg-black/40 border border-neon-pink/30 focus:border-neon-pink outline-none rounded-xl px-4 py-3 text-sm placeholder-zinc-500">
      </div>
      <div>
        <label class="text-[10px] font-bold text-zinc-400 uppercase tracking-wider">Radio (payment option)</label>
        <div class="mt-2 flex items-center gap-3 border border-neon-pink/30 rounded-xl px-4 py-3">
          <span class="w-4 h-4 rounded-full border-2 border-neon-pink flex items-center justify-center"><span class="w-2 h-2 rounded-full bg-neon-pink"></span></span>
          <span class="text-sm font-bold">PromptPay QR</span>
        </div>
      </div>
      <div>
        <label class="text-[10px] font-bold text-zinc-400 uppercase tracking-wider">Checkbox</label>
        <div class="mt-2 flex items-center gap-3">
          <input type="checkbox" checked class="w-4 h-4 rounded text-neon-pink bg-black border-neon-pink/30">
          <span class="text-sm">ยอมรับเงื่อนไขการจอง</span>
        </div>
      </div>
      <div>
        <label class="text-[10px] font-bold text-zinc-400 uppercase tracking-wider">Seat state (grid item)</label>
        <div class="mt-2 flex gap-2">
          <div class="w-10 h-10 rounded-lg border border-white/20 flex items-center justify-center text-[8px] font-bold">A1</div>
          <div class="w-10 h-10 rounded-lg bg-white/5 border border-white/5 flex items-center justify-center text-[8px] text-zinc-600">Occ</div>
          <div class="w-10 h-10 rounded-lg border-2 border-neon-pink bg-neon-pink/10 flex items-center justify-center text-[8px] font-bold text-neon-pink">C2</div>
        </div>
      </div>
    </div>
  </section>

  <!-- NAVIGATION -->
  <section id="nav">
    <h3 class="text-xs font-black tracking-[0.3em] text-neon-blue uppercase mb-2">08 — Navigation</h3>
    <h4 class="text-2xl font-extrabold mb-8">แถบนำทาง (Bottom Nav มือถือ)</h4>
    <div class="max-w-sm mx-auto glass rounded-2xl overflow-hidden">
      <div class="grid grid-cols-4 p-2">
        <div class="flex flex-col items-center gap-1 py-2 text-neon-pink"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-home"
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
  <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
  <path d="M3 10a2 2 0 0 1 .709-1.528l7-6a2 2 0 0 1 2.582 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
</svg>
<span class="text-[9px] font-bold">หน้าหลัก</span></div>
        <div class="flex flex-col items-center gap-1 py-2 text-zinc-500"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-sparkles"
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
  <path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z" />
  <path d="M20 2v4" />
  <path d="M22 4h-4" />
  <circle cx="4" cy="20" r="2" />
</svg>
<span class="text-[9px] font-bold">AI วางแผน</span></div>
        <div class="flex flex-col items-center gap-1 py-2 text-zinc-500"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-ticket"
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
  <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
  <path d="M13 5v2" />
  <path d="M13 17v2" />
  <path d="M13 11v2" />
</svg>
<span class="text-[9px] font-bold">จองตั๋ว</span></div>
        <div class="flex flex-col items-center gap-1 py-2 text-zinc-500 relative"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-wallet"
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
  <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
  <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
</svg>
<span class="text-[9px] font-bold">ตั๋วของฉัน</span><span class="absolute top-1 right-6 w-2 h-2 rounded-full bg-neon-pink"></span></div>
      </div>
    </div>
  </section>

  <!-- ICONS -->
  <section id="icons">
    <h3 class="text-xs font-black tracking-[0.3em] text-neon-blue uppercase mb-2">09 — Icons</h3>
    <h4 class="text-2xl font-extrabold mb-8">ไอคอน (Lucide Icons)</h4>
    <div class="glass rounded-2xl p-8 grid grid-cols-5 md:grid-cols-10 gap-6 text-neon-blue">
      <div class="flex flex-col items-center gap-2"><!-- @license lucide-static v1.24.0 - ISC -->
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
<span class="mono text-[8px] text-zinc-500">radio</span></div>
      <div class="flex flex-col items-center gap-2"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-bell"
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
  <path d="M10.268 21a2 2 0 0 0 3.464 0" />
  <path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326" />
</svg>
<span class="mono text-[8px] text-zinc-500">bell</span></div>
      <div class="flex flex-col items-center gap-2"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-map-pin"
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
  <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
  <circle cx="12" cy="10" r="3" />
</svg>
<span class="mono text-[8px] text-zinc-500">map-pin</span></div>
      <div class="flex flex-col items-center gap-2"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-ticket"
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
  <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
  <path d="M13 5v2" />
  <path d="M13 17v2" />
  <path d="M13 11v2" />
</svg>
<span class="mono text-[8px] text-zinc-500">ticket</span></div>
      <div class="flex flex-col items-center gap-2"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-qr-code"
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
  <rect width="5" height="5" x="3" y="3" rx="1" />
  <rect width="5" height="5" x="16" y="3" rx="1" />
  <rect width="5" height="5" x="3" y="16" rx="1" />
  <path d="M21 16h-3a2 2 0 0 0-2 2v3" />
  <path d="M21 21v.01" />
  <path d="M12 7v3a2 2 0 0 1-2 2H7" />
  <path d="M3 12h.01" />
  <path d="M12 3h.01" />
  <path d="M12 16v.01" />
  <path d="M16 12h1" />
  <path d="M21 12v.01" />
  <path d="M12 21v-1" />
</svg>
<span class="mono text-[8px] text-zinc-500">qr-code</span></div>
      <div class="flex flex-col items-center gap-2"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-sparkles"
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
  <path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z" />
  <path d="M20 2v4" />
  <path d="M22 4h-4" />
  <circle cx="4" cy="20" r="2" />
</svg>
<span class="mono text-[8px] text-zinc-500">sparkles</span></div>
      <div class="flex flex-col items-center gap-2"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-wallet"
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
  <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
  <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
</svg>
<span class="mono text-[8px] text-zinc-500">wallet</span></div>
      <div class="flex flex-col items-center gap-2"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-music-4"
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
  <path d="M9 18V5l12-2v13" />
  <path d="m9 9 12-2" />
  <circle cx="6" cy="18" r="3" />
  <circle cx="18" cy="16" r="3" />
</svg>
<span class="mono text-[8px] text-zinc-500">music-4</span></div>
      <div class="flex flex-col items-center gap-2"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-send"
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
  <path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z" />
  <path d="m21.854 2.147-10.94 10.939" />
</svg>
<span class="mono text-[8px] text-zinc-500">send</span></div>
      <div class="flex flex-col items-center gap-2"><!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-user-check"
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
  <path d="m16 11 2 2 4-4" />
  <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
  <circle cx="9" cy="7" r="4" />
</svg>
<span class="mono text-[8px] text-zinc-500">user-check</span></div>
    </div>
    <p class="text-[11px] text-zinc-500 mt-4">โหลดผ่าน <span class="mono">unpkg.com/lucide@latest</span> เรียกใช้ด้วย <span class="mono"></span> — ขนาดมาตรฐาน 16–20px, stroke-width ค่าเริ่มต้น</p>
  </section>

  <!-- USAGE -->
  <section class="glass rounded-3xl p-10 border-t-4 border-t-neon-pink">
    <h4 class="text-2xl font-extrabold mb-3">การนำ Design System ไปใช้</h4>
    <p class="text-sm text-zinc-400 leading-relaxed mb-4">ไฟล์นี้เป็นต้นทางของสี ตัวอักษร และคอมโพเนนต์ทั้งหมด ให้หน้าเว็บใหม่ทั้ง 3 หน้า (Landing, โปรไฟล์ศิลปิน, FAQ/ติดต่อ) และ Template เดิม (งานครั้งที่ 7) อ้างอิงชุดค่านี้ร่วมกัน เพื่อให้ทุกหน้าจอในระบบมีภาษาการออกแบบเดียวกัน</p>
    <div class="flex flex-wrap gap-3 text-xs font-bold">
      <a href="ticket-app.php" class="px-5 py-2.5 rounded-full border-2 border-neon-blue text-neon-blue hover:bg-neon-blue/10">↳ Template.html (งานครั้งที่ 7)</a>
      <a href="landing.php" class="px-5 py-2.5 rounded-full border-2 border-neon-pink text-neon-pink hover:bg-neon-pink/10">↳ landing.html</a>
      <a href="artist-profile.php" class="px-5 py-2.5 rounded-full border-2 border-neon-yellow text-neon-yellow hover:bg-neon-yellow/10">↳ artist-profile.html</a>
      <a href="faq-contact.php" class="px-5 py-2.5 rounded-full border-2 border-white/30 text-white hover:bg-white/10">↳ faq-contact.html</a>
    </div>
  </section>

</main>

<footer class="border-t border-white/10 py-8 text-center text-[11px] text-zinc-600">
  Neon Festival Design System · สร้างขึ้นเพื่อการศึกษา
</footer>

<script></script>
</body>
</html>
