<!DOCTYPE html>
<html lang="th" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vibrant AI Concert Ticket Suite - 10 Acts Exclusive</title>
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="styles.css">
    <!-- Lucide Icons -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Anuphan:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Outfit', 'Anuphan', sans-serif;
            position: relative;
            min-height: 100vh;
            background-color: #f8f9fd; /* Bottom half is bright crisp white/blue-gray */
            overflow-x: hidden;
        }

        /* Split background design: Top 50% dark festival space, Bottom 50% bright white */
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 50%;
            background-color: #090514; /* Deep violet-black space */
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(255, 0, 127, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(0, 240, 255, 0.12) 0%, transparent 50%);
            border-bottom: 3px solid #ff007f; /* Vibrant neon hot pink divider */
            box-shadow: 0 4px 30px rgba(255, 0, 127, 0.25);
            z-index: 0;
        }

        .text-neon-gradient {
            background: linear-gradient(135deg, #ff007f 0%, #00f0ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .glass-panel-neon {
            background: rgba(19, 13, 38, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 0, 127, 0.2);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        .phone-display::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }
        .phone-display::-webkit-scrollbar-track {
            background: rgba(9, 5, 20, 0.5);
        }
        .phone-display::-webkit-scrollbar-thumb {
            background: #ff007f;
            border-radius: 99px;
        }

        /* Scan anim on the direct E-Ticket view */
        @keyframes scan {
            0% { top: 0%; }
            50% { top: 100%; }
            100% { top: 0%; }
        }

        .scanner-line {
            animation: scan 3s infinite linear;
        }
    </style>
</head>
<body class="p-4 lg:p-8">

    <!-- MAIN WORKSPACE: Triple panel responsive workspace -->
    <div class="min-h-screen flex flex-col lg:flex-row justify-center items-stretch gap-6 max-w-7xl mx-auto z-10 relative">
        
        <!-- LEFT PANEL: 10 Bands Selector Desk & Strategy (Bright dynamic panel on top half) -->
        <div class="flex flex-col w-full lg:w-1/4 max-w-sm glass-panel-neon rounded-[2.5rem] p-6 flex-shrink-0 self-start shadow-2xl z-10 border-t-4 border-t-neon-pink">
            <div class="flex items-center gap-3 mb-5 border-b border-neon-pink/20 pb-4">
                <div class="p-2.5 bg-neon-pink/10 rounded-2xl text-neon-pink border border-neon-pink/30 animate-pulse">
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
                <div>
                    <h1 class="text-sm font-extrabold tracking-widest text-white uppercase">NEON FESTIVAL</h1>
                    <p class="text-[10px] text-neon-blue font-bold tracking-widest uppercase">10 MEGA LINEUPS 2026</p>
                </div>
            </div>

            <!-- List of 10 Bands to Select (Desktop Selection Desk) -->
            <div class="space-y-3 flex-1 overflow-y-auto pr-1 phone-display max-h-[500px]">
                <h3 class="text-[10px] font-black text-neon-yellow uppercase tracking-wider mb-2 flex items-center gap-1.5">
                    <!-- @license lucide-static v1.24.0 - ISC -->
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
 เลือกศิลปิน / LINEUP คอนเสิร์ต
                </h3>

                <div class="relative mb-1">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neon-pink pointer-events-none">
                        <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </span>
                    <input type="search" id="desktop-band-search" oninput="filterBands(this.value)" placeholder="ค้นหาวง หรือ แนวเพลง…" class="w-full bg-black/40 border border-neon-pink/25 focus:border-neon-pink outline-none rounded-xl pl-9 pr-3 py-2 text-[11px] font-bold text-white placeholder-zinc-500">
                </div>

                <div class="space-y-2.5" id="desktop-band-selector">
                    <!-- Band elements will be injected via JS -->
                </div>
                <p id="desktop-band-empty" class="hidden text-[10px] text-zinc-500 text-center py-4">ไม่พบศิลปินที่ตรงกับคำค้นหา</p>
            </div>

            <div class="mt-4 p-3 bg-white/5 border border-neon-blue/25 rounded-2xl">
                <p class="text-[10px] text-neon-yellow font-bold mb-1 flex items-center gap-1.5">
                    <!-- @license lucide-static v1.24.0 - ISC -->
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
คู่มือจำลองระบบตั๋วสีสันใหม่
                </p>
                <p class="text-[10px] text-zinc-300 leading-relaxed">
                    เลือกกดซื้อวงดนตรีด้านบน แล้วจำลองการเข้าแถวคิวเสร็จเรียบร้อย คุณสามารถ <span class="text-neon-pink font-extrabold underline">กดดูหน้าตั๋วใบจริงพร้อมสแกนได้ทันที</span> โดยไม่จำกัดว่าต้องโอนให้เพื่อนเหมือนก่อน!
                </p>
            </div>
        </div>

        <!-- CENTER PANEL: Bezel-less Smart Device Frame sitting beautifully over the split backdrop -->
        <div class="flex-1 max-w-md w-full mx-auto bg-neon-darkBg border-[8px] border-zinc-900 rounded-[3.2rem] shadow-glow-multi flex flex-col overflow-hidden relative z-10" style="height: 840px;">
            
            <!-- Dynamic Island Notch & System Status Bar -->
            <div class="bg-neon-darkBg pt-3.5 px-6 pb-2 flex justify-between items-center text-[11px] text-zinc-400 font-bold select-none z-30 shrink-0 relative">
                <span class="text-white font-semibold">10:52 AM</span>
                <!-- Premium Dynamic Island with Glowing Pink Ping -->
                <div class="w-32 h-6 bg-black rounded-full absolute left-1/2 -translate-x-1/2 top-2.5 flex justify-center items-center shadow-md border border-neon-pink/30 transition-all hover:w-36">
                    <span class="w-1.5 h-1.5 bg-neon-pink rounded-full absolute left-3 animate-ping"></span>
                    <span class="w-1.5 h-1.5 bg-neon-pink rounded-full absolute left-3"></span>
                    <span class="text-[8px] text-neon-pink font-extrabold tracking-widest font-mono uppercase pl-3">NEON QUEUE</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-signal"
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
  <path d="M2 20h.01" />
  <path d="M7 20v-4" />
  <path d="M12 20v-8" />
  <path d="M17 20V8" />
  <path d="M22 4v16" />
</svg>

                    <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-wifi"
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
  <path d="M12 20h.01" />
  <path d="M2 8.82a15 15 0 0 1 20 0" />
  <path d="M5 12.859a10 10 0 0 1 14 0" />
  <path d="M8.5 16.429a5 5 0 0 1 7 0" />
</svg>

                    <div class="flex items-center gap-0.5">
                        <span class="text-[9px] font-mono mr-1 text-neon-blue">100%</span>
                        <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-battery"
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
  <path d="M 22 14 L 22 10" />
  <rect x="2" y="6" width="16" height="12" rx="2" />
</svg>

                    </div>
                </div>
            </div>

            <!-- In-App Colorful Header -->
            <div class="border-b border-neon-pink/25 bg-neon-cardBg/95 backdrop-blur-xl px-5 py-4 flex justify-between items-center z-20 shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-neon-pink to-neon-blue flex items-center justify-center font-black text-sm text-black shadow-neon-pink">
                        N
                    </div>
                    <div>
                        <h2 class="text-xs font-black text-white tracking-widest uppercase">The Concert</h2>
                        <span class="text-[9px] text-neon-yellow font-extrabold tracking-wider uppercase block">AI PLANNER & DIRECT TICKET</span>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button onclick="toggleNotification()" class="p-2 hover:bg-white/10 rounded-xl text-neon-blue relative transition-all active:scale-95" id="notif-btn">
                        <!-- @license lucide-static v1.24.0 - ISC -->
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

                        <span id="notif-badge" class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-neon-pink rounded-full border border-neon-darkBg"></span>
                    </button>
                    <button onclick="switchTab('profile')" class="p-2 hover:bg-white/10 rounded-xl text-neon-yellow transition-all active:scale-95">
                        <!-- @license lucide-static v1.24.0 - ISC -->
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

                    </button>
                </div>
            </div>

            <!-- Glassmorphism Notification Toast (Receiver Flow based on undefined.jpg) -->
            <div id="toast-notification" class="absolute top-24 left-4 right-4 bg-neon-cardBg/95 border-2 border-neon-pink/50 rounded-2xl p-4 shadow-neon-pink z-50 transform -translate-y-48 opacity-0 transition-all duration-300 pointer-events-none backdrop-blur-md">
                <div class="flex items-start gap-3">
                    <div class="p-2.5 bg-neon-pink/10 border border-neon-pink/30 rounded-xl text-neon-pink shrink-0 animate-bounce">
                        <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-gift"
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
  <path d="M12 7v14" />
  <path d="M20 11v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8" />
  <path d="M7.5 7a1 1 0 0 1 0-5A4.8 8 0 0 1 12 7a4.8 8 0 0 1 4.5-5 1 1 0 0 1 0 5" />
  <rect x="3" y="7" width="18" height="4" rx="1" />
</svg>

                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-center">
                            <h4 class="text-[11px] font-black text-white">ได้รับตั๋วส่งถึงคุณ! (อ้างอิงรูปภาพ)</h4>
                            <span class="text-[8px] bg-neon-yellow text-black font-extrabold px-1.5 rounded animate-pulse">NEW</span>
                        </div>
                        <p class="text-[10px] text-zinc-300 mt-1 leading-relaxed">
                            เพื่อนของคุณส่งบัตร <span class="text-neon-blue font-bold" id="received-concert-title">The Royal Philharmonic</span> มาให้คุณตามภาพ <span class="font-mono text-neon-pink text-[9px]">undefined.jpg</span>
                        </p>
                        <button onclick="acceptIncomingTicket()" class="mt-2.5 text-[9px] font-black text-black bg-neon-yellow hover:bg-white px-4 py-1.5 rounded-lg transition-all active:scale-95 shadow-neon-yellow pointer-events-auto">
                            เคลมรับตั๋วทั้งหมด (Claim All)
                        </button>
                    </div>
                    <button onclick="toggleNotification()" class="text-zinc-500 hover:text-white p-1 pointer-events-auto">
                        <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-x"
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
  <path d="M18 6 6 18" />
  <path d="m6 6 12 12" />
</svg>

                    </button>
                </div>
            </div>

            <!-- PHONE VIEWS CONTAINER (SCROLLABLE) -->
            <div class="flex-1 overflow-y-auto phone-display p-4 bg-neon-darkBg pb-28 relative" id="app-screen-container">
                
                <!-- SCREEN 1: HOME (CONCERTS GRID & CAROUSEL SELECTOR) -->
                <div id="view-home" class="space-y-4">
                    
                    <!-- 10 Bands Selector for Mobile (Horizontal carousel) -->
                    <div class="space-y-2">
                        <div class="flex justify-between items-center">
                            <h4 class="text-[10px] font-black text-neon-yellow uppercase tracking-wider">เลื่อนดูการแสดงสุดฮอต (10 รายการ)</h4>
                            <span class="text-[8px] text-zinc-400 font-mono">สไลด์ <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-chevron-right"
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
  <path d="m9 18 6-6-6-6" />
</svg>
</span>
                        </div>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neon-pink pointer-events-none">
                                <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                            </span>
                            <input type="search" id="mobile-band-search" oninput="filterBands(this.value)" placeholder="ค้นหาวง หรือ แนวเพลง…" class="w-full bg-black/40 border border-neon-pink/25 focus:border-neon-pink outline-none rounded-xl pl-9 pr-3 py-2 text-[11px] font-bold text-white placeholder-zinc-500">
                        </div>
                        <div class="flex gap-3 overflow-x-auto pb-2 phone-display snap-x" id="mobile-band-carousel">
                            <!-- Mobile Band carousel injected here -->
                        </div>
                        <p id="mobile-band-empty" class="hidden text-[10px] text-zinc-500 text-center py-3">ไม่พบศิลปินที่ตรงกับคำค้นหา</p>
                    </div>

                    <!-- Main Dynamic Banner representing the chosen artist -->
                    <div class="relative rounded-3xl overflow-hidden border border-neon-pink/20 bg-neon-cardBg h-44 flex flex-col justify-end p-4 shadow-lg">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-neon-darkBg/80 to-transparent z-10"></div>
                        <div class="absolute inset-0 bg-gradient-to-r from-neon-pink/20 to-neon-blue/20 z-0"></div>
                        
                        <!-- Live badge -->
                        <div class="absolute right-3 top-3 text-[9px] font-mono text-neon-pink bg-black/60 border border-neon-pink/40 rounded-full px-2.5 py-0.5 select-none z-10 flex items-center gap-1 animate-pulse">
                            <span class="w-1.5 h-1.5 rounded-full bg-neon-pink"></span> LIVE RESERVING
                        </div>
                        <div class="relative z-10">
                            <span class="bg-neon-pink text-white text-[8px] font-extrabold tracking-widest px-2 py-0.5 rounded uppercase" id="banner-genre">GENRE: INDIE ROCK</span>
                            <h3 class="text-base font-extrabold text-white mt-1" id="banner-concert-title">Siam Indie Carnival</h3>
                            <p class="text-[10px] text-zinc-300 flex items-center gap-1 mt-0.5 font-medium" id="banner-venue">
                                <!-- @license lucide-static v1.24.0 - ISC -->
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
 Stadium Arena
                            </p>
                        </div>
                    </div>

                    <!-- Modern Interactive Multi-Round Selector -->
                    <div class="bg-neon-cardBg/90 border border-neon-pink/20 rounded-2xl p-4 space-y-3">
                        <div class="flex justify-between items-center">
                            <h4 class="text-[10px] font-black text-white uppercase tracking-wider">เลเลือกรอบแสดงคอนเสิร์ต (Showtime รอบเยอะ)</h4>
                            <span class="text-[9px] text-neon-blue font-bold">Showtimes</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2" id="home-round-selector">
                            <!-- Round 1 -->
                            <button onclick="selectConcertRound(1)" id="round-card-1" class="border border-neon-pink/20 bg-white/5 hover:border-neon-pink rounded-xl p-2 text-center flex flex-col justify-between transition-all relative">
                                <span class="text-[8px] text-zinc-400 font-bold block mb-1">SAT 17 OCT</span>
                                <span class="text-[10px] font-extrabold text-white">รอบที่ 1</span>
                                <span class="text-[7px] text-neon-pink font-bold block mt-1.5">คิวหนาแน่น 🔴</span>
                            </button>
                            <!-- Round 2 -->
                            <button onclick="selectConcertRound(2)" id="round-card-2" class="border-2 border-neon-pink bg-neon-pink/5 rounded-xl p-2 text-center flex flex-col justify-between transition-all relative">
                                <div class="absolute -top-1.5 left-1/2 -translate-x-1/2 bg-neon-pink text-white text-[6px] font-extrabold px-1.5 py-0.2 rounded-full uppercase tracking-wider">SELECTED</div>
                                <span class="text-[8px] text-zinc-300 font-bold block mb-1">SUN 18 OCT</span>
                                <span class="text-[10px] font-extrabold text-white">รอบที่ 2</span>
                                <span class="text-[7px] text-neon-yellow font-bold block mt-1.5">คนจองเยอะ 🟡</span>
                            </button>
                            <!-- Round 3 -->
                            <button onclick="selectConcertRound(3)" id="round-card-3" class="border border-neon-pink/20 bg-white/5 hover:border-neon-pink rounded-xl p-2 text-center flex flex-col justify-between transition-all relative">
                                <span class="text-[8px] text-zinc-400 font-bold block mb-1">MON 19 OCT</span>
                                <span class="text-[10px] font-extrabold text-white">รอบที่ 3</span>
                                <span class="text-[7px] text-neon-blue font-bold block mt-1.5">โอกาสได้สูง 🟢</span>
                            </button>
                        </div>
                    </div>

                    <!-- AI Strategist Floating Call To Action -->
                    <div class="bg-gradient-to-r from-neon-pink/10 to-neon-blue/10 border-2 border-dashed border-neon-pink/30 rounded-2xl p-4 flex justify-between items-center relative overflow-hidden">
                        <div class="absolute -right-6 -bottom-6 w-16 h-16 bg-neon-pink/10 rounded-full blur-xl"></div>
                        <div class="flex items-center gap-3 relative z-10">
                            <div class="p-3 bg-neon-pink/10 border border-neon-pink/20 rounded-xl text-neon-pink">
                                <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-cpu"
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
  <path d="M12 20v2" />
  <path d="M12 2v2" />
  <path d="M17 20v2" />
  <path d="M17 2v2" />
  <path d="M2 12h2" />
  <path d="M2 17h2" />
  <path d="M2 7h2" />
  <path d="M20 12h2" />
  <path d="M20 17h2" />
  <path d="M20 7h2" />
  <path d="M7 20v2" />
  <path d="M7 2v2" />
  <rect x="4" y="4" width="16" height="16" rx="2" />
  <rect x="8" y="8" width="8" height="8" rx="1" />
</svg>

                            </div>
                            <div>
                                <h4 class="text-xs font-black text-white">AI ประเมินโอกาสจองตั๋ว</h4>
                                <p class="text-[9px] text-zinc-400 mt-0.5">วิเคราะห์สถิติคิวและความเร็วอินเทอร์เน็ต</p>
                            </div>
                        </div>
                        <button onclick="switchTab('ai-planner')" class="px-3 py-2 bg-neon-pink hover:bg-white text-white hover:text-black rounded-xl text-[10px] font-extrabold transition-all shadow-neon-pink flex items-center gap-1 shrink-0 relative z-10">
                            วางแผน AI <!-- @license lucide-static v1.24.0 - ISC -->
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

                        </button>
                    </div>

                    <!-- Dynamic Zone Info Grid -->
                    <div class="bg-neon-cardBg/90 border border-neon-pink/20 rounded-2xl p-4">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="text-xs font-black text-white uppercase tracking-wider">ราคาและโซนที่เปิดจำหน่าย</h4>
                            <span class="text-[9px] text-neon-blue font-mono">TICKET ZONE MAP</span>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center p-2.5 bg-black/40 border border-white/5 rounded-xl">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-neon-pink"></span>
                                    <span class="text-xs font-bold text-white">ZONE VIP (Premium Seated)</span>
                                </div>
                                <span class="text-xs font-bold text-neon-pink" id="price-zone-ab">6,500 THB</span>
                            </div>
                            <div class="flex justify-between items-center p-2.5 bg-black/40 border border-white/5 rounded-xl">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-neon-blue"></span>
                                    <span class="text-xs font-bold text-white">ZONE GA (Floor Standing)</span>
                                </div>
                                <span class="text-xs font-bold text-neon-blue" id="price-zone-cd">4,500 THB</span>
                            </div>
                            <div class="flex justify-between items-center p-2.5 bg-black/40 border border-white/5 rounded-xl">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-neon-yellow"></span>
                                    <span class="text-xs font-bold text-white">ZONE DE (Standard Standing)</span>
                                </div>
                                <span class="text-xs font-bold text-neon-yellow" id="price-zone-ef">2,500 THB</span>
                            </div>
                        </div>
                        <button onclick="startQueueSimulation()" class="w-full mt-4 py-3 bg-gradient-to-r from-neon-pink to-neon-blue hover:from-neon-blue hover:to-neon-pink text-white rounded-xl text-xs font-black transition-all flex items-center justify-center gap-2 active:scale-95 shadow-neon-pink">
                            <!-- @license lucide-static v1.24.0 - ISC -->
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
 ซื้อตั๋วจำลองและเข้าสู่คิว
                        </button>
                    </div>
                </div>

                <!-- SCREEN 2: AI PLANNER ENGINE -->
                <div id="view-ai-planner" class="space-y-4 hidden">
                    <div class="p-4 bg-neon-cardBg/90 border border-neon-pink/20 rounded-2xl relative overflow-hidden">
                        <div class="absolute right-0 top-0 w-24 h-24 bg-neon-pink/10 rounded-full blur-xl"></div>
                        <div class="flex items-center gap-3 mb-2">
                            <div class="p-2 bg-neon-pink/10 rounded-xl text-neon-pink border border-neon-pink/20">
                                <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-cpu"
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
  <path d="M12 20v2" />
  <path d="M12 2v2" />
  <path d="M17 20v2" />
  <path d="M17 2v2" />
  <path d="M2 12h2" />
  <path d="M2 17h2" />
  <path d="M2 7h2" />
  <path d="M20 12h2" />
  <path d="M20 17h2" />
  <path d="M20 7h2" />
  <path d="M7 20v2" />
  <path d="M7 2v2" />
  <rect x="4" y="4" width="16" height="16" rx="2" />
  <rect x="8" y="8" width="8" height="8" rx="1" />
</svg>

                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-white">AI Strategist Engine</h3>
                                <p class="text-[9px] text-zinc-400">วางแผนกลยุทธ์ตามเงื่อนไขความเร็วเน็ตและรอบคอนเสิร์ต</p>
                            </div>
                        </div>
                        <p class="text-xs text-zinc-300 leading-relaxed">
                            ระบบกำลังประเมินศิลปิน <span class="text-neon-pink font-bold" id="ai-selected-band-name">Siam Indie Carnival</span> เพื่อหาวิธีจองตั๋วให้อัตราจองผ่านสูงที่สุด
                        </p>
                    </div>

                    <!-- AI Inputs Dynamic Form -->
                    <div class="bg-neon-cardBg/90 border border-neon-pink/20 rounded-2xl p-4 space-y-4">
                        <div>
                            <label class="block text-[9px] font-black text-neon-yellow mb-1.5 uppercase tracking-wider">รอบคอนเสิร์ตที่ส่งให้ AI วิเคราะห์</label>
                            <select id="ai-round" onchange="syncRoundSelector(this.value)" class="w-full bg-neon-darkBg border border-neon-pink/20 rounded-xl px-3 py-2 text-xs font-bold text-white focus:outline-none focus:border-neon-pink">
                                <option value="1">รอบที่ 1: เสาร์ 17 ต.ค. (การแข่งขัน: 🔴 แย่งคิวสูงมาก)</option>
                                <option value="2" selected>รอบที่ 2: อาทิตย์ 18 ต.ค. (การแข่งขัน: 🟡 ระดับปานกลาง)</option>
                                <option value="3">รอบที่ 3: จันทร์ 19 ต.ค. (การแข่งขัน: 🟢 คิวน้อย/โอกาสสูงสุด)</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[9px] font-black text-neon-yellow mb-1.5 uppercase tracking-wider">งบประมาณ</label>
                                <select id="ai-budget" class="w-full bg-neon-darkBg border border-neon-pink/20 rounded-xl px-2.5 py-2 text-xs font-bold text-white focus:outline-none focus:border-neon-pink">
                                    <option value="2500">2,500 THB</option>
                                    <option value="4500" selected>4,500 THB</option>
                                    <option value="6500">6,500 THB</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[9px] font-black text-neon-yellow mb-1.5 uppercase tracking-wider">ชนิดตำแหน่ง</label>
                                <select id="ai-seating-pref" class="w-full bg-neon-darkBg border border-neon-pink/20 rounded-xl px-2.5 py-2 text-xs font-bold text-white focus:outline-none focus:border-neon-pink">
                                    <option value="standing" selected>บัตรยืน (Standing)</option>
                                    <option value="seated">บัตรนั่ง (Seated)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[9px] font-black text-neon-yellow mb-1.5 uppercase tracking-wider">ความเร็วอินเทอร์เน็ตในการจอง</label>
                            <select id="ai-net-speed" class="w-full bg-neon-darkBg border border-neon-pink/20 rounded-xl px-3 py-2 text-xs font-bold text-white focus:outline-none focus:border-neon-pink">
                                <option value="1000">อินเทอร์เน็ตไฟเบอร์สาย LAN ความเร็วสูง</option>
                                <option value="100" selected>เครือข่ายมือถือ 5G ทั่วไป</option>
                                <option value="10">เน็ตหอพัก หรือ Wi-Fi สาธารณะ</option>
                            </select>
                        </div>

                        <button onclick="generateAIStrategy()" class="w-full py-3 bg-neon-pink hover:bg-neon-yellow text-white hover:text-black rounded-xl text-xs font-black transition-all flex items-center justify-center gap-2 shadow-neon-pink active:scale-[0.98]">
                            <!-- @license lucide-static v1.24.0 - ISC -->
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
 ประมวลคำแนะนำโดย AI
                        </button>
                    </div>

                    <!-- AI Strategic Advice Output Card -->
                    <div id="ai-result-panel" class="hidden space-y-3 bg-neon-cardBg/90 border-2 border-neon-blue/40 rounded-2xl p-4">
                        <div class="flex items-center justify-between border-b border-white/10 pb-2">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-neon-blue animate-ping"></span>
                                <h4 class="text-xs font-extrabold text-white uppercase tracking-wider">ผลวิเคราะห์เชิงลึก AI</h4>
                            </div>
                            <span id="ai-success-rate" class="bg-neon-blue/20 text-neon-blue border border-neon-blue/30 px-2.5 py-0.5 rounded-full text-[9px] font-black">75%</span>
                        </div>
                        
                        <!-- AI Strategic Advice Box -->
                        <div class="text-xs text-zinc-300 space-y-2 leading-relaxed font-medium" id="ai-response-text">
                            <!-- Dynamically loaded -->
                        </div>
                    </div>
                </div>

                <!-- SCREEN 3: BOOKING - QUEUE SIMULATOR -->
                <div id="view-booking" class="space-y-4 hidden">
                    <div class="p-3 bg-neon-cardBg/90 border border-neon-pink/20 rounded-2xl flex justify-between items-center">
                        <div>
                            <span class="text-[8px] text-zinc-400 font-bold uppercase">กำลังทำรายการจอง</span>
                            <h4 class="text-xs font-extrabold text-white" id="booking-round-header">Siam Indie Carnival - รอบที่ 2</h4>
                        </div>
                        <button onclick="switchTab('home')" class="text-[9px] text-neon-blue font-bold hover:underline">เปลี่ยนวงดนตรี</button>
                    </div>

                    <!-- Queue Countdown (Queueing Simulator) -->
                    <div id="booking-queue" class="bg-neon-cardBg/90 border border-neon-pink/20 rounded-2xl p-6 flex flex-col items-center justify-center text-center space-y-4 shadow-xl">
                        <div class="relative w-28 h-28 flex items-center justify-center">
                            <!-- Circular Progress track -->
                            <svg class="absolute inset-0 w-full h-full transform -rotate-90">
                                <circle cx="56" cy="56" r="48" stroke="rgba(255,255,255,0.05)" stroke-width="6" fill="transparent" />
                                <circle id="queue-progress" cx="56" cy="56" r="48" stroke="#ff007f" stroke-width="6" fill="transparent" stroke-dasharray="301.6" stroke-dashoffset="301.6" class="transition-all duration-1000" />
                            </svg>
                            <div class="relative z-10 text-center">
                                <span class="text-[8px] text-zinc-400 block font-black uppercase tracking-wider">ลำดับคิว</span>
                                <span id="queue-number" class="text-xl font-black text-white">#0,000</span>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <h3 class="text-xs font-bold text-white">ระบบกำลังสับเปลี่ยนช่องเข้าคิวและที่นั่งว่าง</h3>
                            <p class="text-[10px] text-zinc-400 px-4 leading-relaxed">
                                กรุณาห้ามปิดหน้านี้เพื่อรักษาสิทธิ์ของขั้นตอนกดบัตรคอนเสิร์ต
                            </p>
                        </div>

                        <div class="flex items-center gap-2 px-3 py-1 bg-neon-pink/10 border border-neon-pink/30 rounded-full text-[9px] font-bold text-neon-pink">
                            <span class="w-1.5 h-1.5 rounded-full bg-neon-pink animate-pulse"></span>
                            <span id="queue-prediction-label">ประมวลผลระบบคิว...</span>
                        </div>
                    </div>

                    <!-- Booking Zone Screen: Map with interactive sections -->
                    <div id="booking-zone-select" class="hidden space-y-4">
                        <div class="bg-neon-cardBg/90 border border-neon-pink/20 rounded-2xl p-4">
                            <h3 class="text-xs font-black text-white uppercase tracking-wider">คลิกเลือกโซนที่ต้องการในผังการแสดง</h3>
                            <p class="text-[10px] text-zinc-400 mt-0.5">จำลองรูปแบบสนามแข่งขันสุดตื่นเต้น</p>
                        </div>

                        <!-- Mini Stadium Map SVG Visual layout -->
                        <div class="bg-neon-cardBg/90 border border-neon-pink/20 rounded-2xl p-4 flex flex-col items-center justify-center">
                            <div class="w-full max-w-xs h-40 bg-black/90 rounded-2xl relative border border-white/5 overflow-hidden flex flex-col justify-between p-3">
                                <!-- STAGE -->
                                <div class="w-3/4 h-6 bg-gradient-to-r from-neon-pink to-neon-blue text-black rounded-b-xl mx-auto text-center flex items-center justify-center text-[8px] font-black tracking-widest">
                                    [ STAGE / เวทีหลัก ]
                                </div>

                                <!-- MULTIPLE ZONES SELECTION BUTTONS -->
                                <div class="grid grid-cols-3 gap-2 flex-1 mt-6">
                                    <!-- VIP Zone -->
                                    <button onclick="selectZone('VIP')" class="border border-neon-pink/50 hover:border-neon-pink bg-neon-pink/10 rounded-xl flex flex-col items-center justify-center p-1.5 transition-all">
                                        <span class="text-[9px] font-black text-neon-pink">ZONE VIP</span>
                                        <span class="text-[7px] text-zinc-300 font-semibold" id="zone-vip-map-price">6.5K THB</span>
                                    </button>

                                    <!-- GA Standing -->
                                    <button onclick="selectZone('GA')" class="border-2 border-neon-blue/50 hover:border-neon-blue bg-neon-blue/10 rounded-xl flex flex-col items-center justify-center p-1.5 transition-all">
                                        <span class="text-[9px] font-black text-neon-blue">ZONE GA</span>
                                        <span class="text-[7px] text-zinc-300 font-semibold" id="zone-ga-map-price">4.5K THB</span>
                                    </button>

                                    <!-- DE Zone -->
                                    <button onclick="selectZone('DE')" class="border border-neon-yellow/50 hover:border-neon-yellow bg-neon-yellow/10 rounded-xl flex flex-col items-center justify-center p-1.5 transition-all">
                                        <span class="text-[9px] font-black text-neon-yellow">ZONE DE</span>
                                        <span class="text-[7px] text-zinc-300 font-semibold" id="zone-de-map-price">2.5K THB</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Seat Selection Grid -->
                    <div id="booking-seat-select" class="hidden space-y-4">
                        <div class="bg-neon-cardBg/90 border border-neon-pink/20 rounded-2xl p-4 flex justify-between items-center">
                            <button onclick="backToZoneSelect()" class="text-xs text-neon-blue font-bold hover:underline flex items-center gap-1">
                                <!-- @license lucide-static v1.24.0 - ISC -->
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
 เลือกโซนใหม่
                            </button>
                            <span class="text-xs font-black text-white" id="current-selected-zone-tag">ZONE GA</span>
                        </div>

                        <!-- Real Grid Allocator -->
                        <div class="bg-neon-cardBg/90 border border-neon-pink/20 rounded-2xl p-4 flex flex-col items-center">
                            <p class="text-[9px] text-zinc-400 mb-4 uppercase tracking-wider text-center">คลิกตำแหน่งเก้าอี้ว่างเพื่อทำการจอง (เลือกได้สูงสุด 6 ใบ)</p>
                            
                            <!-- SEATING VISUAL MAP -->
                            <div class="grid grid-cols-6 gap-2 mb-6" id="seat-grid-container">
                                <!-- Loaded dynamically via JS -->
                            </div>

                            <div class="flex gap-4 text-[9px] text-zinc-400 mb-6">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-3 h-3 bg-neon-darkBg border border-white/10 rounded"></span>
                                    <span>ว่าง</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-3 h-3 bg-zinc-800 rounded"></span>
                                    <span>ถูกจอง</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-3 h-3 bg-neon-pink rounded"></span>
                                    <span>ที่เลือก</span>
                                </div>
                            </div>

                            <button onclick="proceedToPayment()" id="confirm-seat-btn" disabled class="w-full py-3 bg-zinc-800 text-zinc-500 rounded-xl text-xs font-black transition-all flex items-center justify-center gap-2 cursor-not-allowed">
                                ยืนยันสิทธิ์จองตั๋วเข้ากระเป๋า <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-arrow-right"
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
  <path d="M5 12h14" />
  <path d="m12 5 7 7-7 7" />
</svg>

                            </button>
                        </div>
                    </div>

                    <!-- NEW SCREEN: BOOKING PAYMENT PAGE -->
                    <div id="booking-payment" class="hidden space-y-4">
                        <div class="bg-neon-cardBg/90 border border-neon-pink/20 rounded-2xl p-4 flex justify-between items-center">
                            <button onclick="backToSeatSelect()" class="text-xs text-neon-blue font-bold hover:underline flex items-center gap-1">
                                <!-- @license lucide-static v1.24.0 - ISC -->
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
 กลับไปเลือกที่นั่ง
                            </button>
                            <span class="text-xs font-black text-neon-yellow">ขั้นตอนชำระเงิน</span>
                        </div>

                        <!-- Payment Countdown Alert -->
                        <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-3 flex justify-between items-center shadow-md">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-red-500 animate-ping"></span>
                                <span class="text-[10px] font-black text-red-400">กรุณาชำระเงินภายในเวลาที่กำหนด</span>
                            </div>
                            <span id="payment-timer" class="font-mono text-xs font-black text-red-400 bg-black/40 px-2 py-0.5 rounded">05:00</span>
                        </div>

                        <!-- Order Summary Card -->
                        <div class="bg-neon-cardBg/95 border border-neon-blue/30 rounded-2xl p-4 space-y-3">
                            <div class="border-b border-white/5 pb-2">
                                <h4 class="text-xs font-black text-white" id="payment-summary-band">Siam Indie Carnival</h4>
                                <p class="text-[9px] text-zinc-400" id="payment-summary-showtime">รอบที่ 2 (18 ต.ค. 2569)</p>
                            </div>

                            <div class="space-y-2 text-xs">
                                <div class="flex justify-between">
                                    <span class="text-zinc-400" id="payment-summary-seats-label">โซน GA (2 ที่นั่ง: GA-A1, GA-A2)</span>
                                    <span class="text-white font-bold" id="payment-summary-raw-price">9,000 THB</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-zinc-400">ค่าธรรมเนียมบริการระบบ</span>
                                    <span class="text-white font-bold">20 THB</span>
                                </div>
                                <div class="flex justify-between border-t border-white/10 pt-2 text-sm font-black">
                                    <span class="text-neon-yellow">ยอดชำระสุทธิ ทั้งสิ้น</span>
                                    <span class="text-neon-pink" id="payment-summary-total-price">9,020 THB</span>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method Selector -->
                        <div class="bg-neon-cardBg/90 border border-neon-pink/20 rounded-2xl p-4 space-y-3">
                            <h4 class="text-[10px] font-black text-white uppercase tracking-wider">เลือกช่องทางการชำระเงิน</h4>
                            
                            <div class="space-y-2">
                                <!-- Option 1: PromptPay QR -->
                                <label class="block p-3 bg-black/40 border border-neon-blue/20 rounded-xl cursor-pointer hover:border-neon-blue transition-all">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2.5">
                                            <input type="radio" name="payment-method-choice" value="promptpay" checked onchange="togglePaymentForm('promptpay')" class="text-neon-pink focus:ring-neon-pink bg-zinc-900 border-zinc-700">
                                            <span class="text-xs font-bold text-white flex items-center gap-1.5">
                                                <!-- @license lucide-static v1.24.0 - ISC -->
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
 PromptPay (พร้อมเพย์ QR)
                                            </span>
                                        </div>
                                        <span class="text-[8px] bg-neon-blue/15 text-neon-blue px-2 py-0.5 rounded font-bold uppercase">RECOMENDED</span>
                                    </div>
                                    
                                    <div id="payment-form-promptpay" class="mt-3 flex flex-col items-center justify-center p-2.5 bg-white rounded-xl border border-neon-blue/10">
                                        <!-- Simulated QR Code -->
                                        <div class="w-24 h-24 relative p-1.5 bg-white">
                                            <svg viewBox="0 0 100 100" class="w-full h-full text-black">
                                                <rect x="0" y="0" width="22" height="22" fill="currentColor"/>
                                                <rect x="3" y="3" width="16" height="16" fill="white"/>
                                                <rect x="6" y="6" width="10" height="10" fill="currentColor"/>
                                                <rect x="78" y="0" width="22" height="22" fill="currentColor"/>
                                                <rect x="81" y="3" width="16" height="16" fill="white"/>
                                                <rect x="84" y="6" width="10" height="10" fill="currentColor"/>
                                                <rect x="0" y="78" width="22" height="22" fill="currentColor"/>
                                                <rect x="3" y="81" width="16" height="16" fill="white"/>
                                                <rect x="6" y="84" width="10" height="10" fill="currentColor"/>
                                                <!-- Center Promtpay Dots -->
                                                <rect x="40" y="40" width="20" height="20" fill="currentColor"/>
                                                <!-- Random noise -->
                                                <rect x="30" y="10" width="15" height="4" fill="currentColor"/>
                                                <rect x="50" y="5" width="10" height="8" fill="currentColor"/>
                                                <rect x="35" y="25" width="8" height="8" fill="currentColor"/>
                                                <rect x="15" y="45" width="15" height="10" fill="currentColor"/>
                                                <rect x="45" y="70" width="20" height="15" fill="currentColor"/>
                                                <rect x="70" y="40" width="15" height="15" fill="currentColor"/>
                                            </svg>
                                        </div>
                                        <p class="text-[8px] text-zinc-600 mt-1 font-bold">แคปหน้าจอนี้เพื่อบันทึกไปสแกนบนแอปธนาคาร</p>
                                    </div>
                                </label>

                                <!-- Option 2: Credit Card -->
                                <label class="block p-3 bg-black/40 border border-white/5 rounded-xl cursor-pointer hover:border-neon-pink transition-all">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2.5">
                                            <input type="radio" name="payment-method-choice" value="card" onchange="togglePaymentForm('card')" class="text-neon-pink focus:ring-neon-pink bg-zinc-900 border-zinc-700">
                                            <span class="text-xs font-bold text-white flex items-center gap-1.5">
                                                <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-credit-card"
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
  <rect width="20" height="14" x="2" y="5" rx="2" />
  <line x1="2" x2="22" y1="10" y2="10" />
</svg>
 บัตรเครดิต/เดบิต (Credit Card)
                                            </span>
                                        </div>
                                    </div>

                                    <div id="payment-form-card" class="mt-3 space-y-2 hidden">
                                        <input type="text" placeholder="หมายเลขบัตร 16 หลัก" class="w-full bg-zinc-900 border border-white/10 rounded-lg px-2.5 py-1.5 text-[10px] font-bold text-white focus:outline-none focus:border-neon-pink">
                                        <div class="grid grid-cols-2 gap-2">
                                            <input type="text" placeholder="ดด/ปป (EXP)" class="w-full bg-zinc-900 border border-white/10 rounded-lg px-2.5 py-1.5 text-[10px] font-bold text-white focus:outline-none focus:border-neon-pink">
                                            <input type="password" placeholder="CVV" class="w-full bg-zinc-900 border border-white/10 rounded-lg px-2.5 py-1.5 text-[10px] font-bold text-white focus:outline-none focus:border-neon-pink">
                                        </div>
                                    </div>
                                </label>

                                <!-- Option 3: Concert Coins -->
                                <label class="block p-3 bg-black/40 border border-white/5 rounded-xl cursor-pointer hover:border-neon-yellow transition-all">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2.5">
                                            <input type="radio" name="payment-method-choice" value="coins" onchange="togglePaymentForm('coins')" class="text-neon-pink focus:ring-neon-pink bg-zinc-900 border-zinc-700">
                                            <span class="text-xs font-bold text-white flex items-center gap-1.5">
                                                <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-coins"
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
  <path d="M13.744 17.736a6 6 0 1 1-7.48-7.48" />
  <path d="M15 6h1v4" />
  <path d="m6.134 14.768.866-.5 2 3.464" />
  <circle cx="16" cy="8" r="6" />
</svg>
 ชำระด้วย Concert Coins
                                            </span>
                                        </div>
                                        <span class="text-[9px] font-mono text-neon-yellow" id="payment-coins-balance">100,000 C.</span>
                                    </div>
                                    
                                    <div id="payment-form-coins" class="mt-2 text-[9px] text-zinc-400 pl-6 hidden">
                                        เหรียญของคุณเพียงพอ สามารถกดชำระเงินและหักเหรียญออกจากบัญชีโดยอัตโนมัติ
                                    </div>
                                </label>
                            </div>

                            <button onclick="confirmPaymentAndIssueTickets()" class="w-full mt-4 py-3 bg-gradient-to-r from-neon-pink to-neon-blue hover:from-neon-blue hover:to-neon-pink text-white rounded-xl text-xs font-black transition-all flex items-center justify-center gap-2 active:scale-95 shadow-neon-pink">
                                <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-shield-check"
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
  <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
  <path d="m9 12 2 2 4-4" />
</svg>
 ชำระเงินสุทธิและจองสิทธิ์เข้ากระเป๋า
                            </button>
                        </div>
                    </div>
                </div>

                <!-- SCREEN 4: MY TICKETS WALLET (Perfect replication of undefined.jpg but with direct viewing) -->
                <div id="view-tickets" class="space-y-4 hidden">
                    
                    <!-- Sub Tabs: Upcoming and Past Events (Matches undefined.jpg Ticket layout) -->
                    <div class="grid grid-cols-2 gap-2 bg-neon-cardBg p-1 rounded-xl border border-neon-pink/15">
                        <button onclick="switchTicketSubTab('upcoming')" id="ticket-tab-upcoming" class="py-2 text-[10px] font-black tracking-widest text-black bg-neon-pink rounded-lg transition-all uppercase">
                            UPCOMING
                        </button>
                        <button onclick="switchTicketSubTab('past')" id="ticket-tab-past" class="py-2 text-[10px] font-black tracking-widest text-zinc-400 hover:text-white rounded-lg transition-all uppercase">
                            PAST EVENTS
                        </button>
                    </div>

                    <!-- Saved Tickets Showcase -->
                    <div id="my-tickets-list" class="space-y-3">
                        
                        <!-- If No Ticket -->
                        <div id="empty-tickets-view" class="text-center py-12 bg-neon-cardBg/90 border border-neon-pink/20 border-dashed rounded-2xl">
                            <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-ticket-slash"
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
  <path d="m9.5 14.5 5-5" />
</svg>

                            <h4 class="text-xs font-bold text-white">ไม่พบตั๋วคอนเสิร์ตในกระเป๋าของคุณ</h4>
                            <p class="text-[9px] text-zinc-400 mt-1 px-4 leading-relaxed">
                                คุณสามารถดำเนินการกดจองตั๋วจากรอบแสดงได้ที่เมนู "หน้าหลัก" เพื่อสัมผัสบัตรใบจริง!
                            </p>
                        </div>

                        <!-- Dynamic Tickets Container -->
                        <div id="dynamic-tickets-container" class="space-y-3"></div>

                        <!-- Past Event Ticket (Simulated for high fidelity view) -->
                        <div id="past-ticket-item" class="hidden bg-neon-cardBg/40 border border-white/5 rounded-2xl overflow-hidden relative opacity-60">
                            <div class="p-4 flex gap-4">
                                <div class="w-16 h-16 bg-black rounded-xl border border-white/5 flex flex-col items-center justify-center font-bold shrink-0">
                                    <span class="text-[9px] text-zinc-500">PAST</span>
                                </div>
                                <div class="flex-1">
                                    <span class="bg-zinc-800 text-zinc-500 text-[7px] font-bold px-2 py-0.5 rounded uppercase inline-block">EXPIRED PASS</span>
                                    <h4 class="text-xs font-bold text-zinc-400 mt-1">Symphonic Space Night</h4>
                                    <p class="text-[9px] text-zinc-500">12 พฤษภาคม 2568 // Conservatory Cathedral</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SENDER FLOW (Screen 1, 2 & 3 in Image undefined.jpg) -->
                    <div id="ticket-send-flow" class="hidden bg-neon-cardBg border-2 border-neon-pink/40 rounded-2xl p-4 space-y-4 shadow-xl">
                        <div class="flex items-center justify-between border-b border-white/10 pb-2">
                            <h4 class="text-xs font-extrabold text-white flex items-center gap-1.5">
                                <!-- @license lucide-static v1.24.0 - ISC -->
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
 ส่งต่อบัตรคอนเสิร์ตให้เพื่อน
                            </h4>
                            <button onclick="closeSendTicketsFlow()" class="text-zinc-500 hover:text-white p-1">
                                <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-x"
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
  <path d="M18 6 6 18" />
  <path d="m6 6 12 12" />
</svg>

                            </button>
                        </div>

                        <!-- FLOW STEP 1: Select tickets count (Matches undefined.jpg Screen 1) -->
                        <div id="flow-step-1" class="space-y-3">
                            <p class="text-[10px] text-zinc-300"><strong>ขั้นตอนที่ 1/3:</strong> ตรวจสอบรายการและเลือกตั๋วใบนี้เพื่อโอนย้ายสิทธิ์</p>
                            <div id="flow-step-1-ticket-details" class="p-3 bg-black/40 border border-white/10 rounded-xl flex items-center justify-between">
                                <!-- Will be dynamically populated with current ticket to send -->
                            </div>
                            <button onclick="proceedToSendStep2()" class="w-full py-2.5 bg-neon-pink hover:bg-neon-yellow text-white hover:text-black rounded-xl text-xs font-black transition-all flex items-center justify-center gap-2 active:scale-95 shadow-neon-pink">
                                เลือกผู้รับบัตร <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-arrow-right"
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
  <path d="M5 12h14" />
  <path d="m12 5 7 7-7 7" />
</svg>

                            </button>
                        </div>

                        <!-- FLOW STEP 2: Input Friend Info (Matches undefined.jpg Screen 2) -->
                        <div id="flow-step-2" class="hidden space-y-3">
                            <p class="text-[10px] text-zinc-300"><strong>ขั้นตอนที่ 2/3:</strong> ระบุข้อมูลช่องทางการส่ง</p>
                            
                            <div class="space-y-2">
                                <label class="block text-[8px] font-bold text-neon-yellow uppercase tracking-wider">วิธีการส่งต่อตั๋ว</label>
                                <div class="flex gap-4">
                                    <label class="flex items-center gap-2 text-xs text-zinc-300 font-bold cursor-pointer">
                                        <input type="radio" name="send-method" value="phone" checked class="text-neon-pink bg-black border-neon-pink/30 focus:ring-neon-pink">
                                        เบอร์โทรศัพท์มือถือ
                                    </label>
                                    <label class="flex items-center gap-2 text-xs text-zinc-300 font-bold cursor-pointer">
                                        <input type="radio" name="send-method" value="email" class="text-neon-pink bg-black border-neon-pink/30 focus:ring-neon-pink">
                                        อีเมลปลายทาง (Email)
                                    </label>
                                </div>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-[8px] font-bold text-neon-yellow uppercase tracking-wider">ระบุข้อมูลผู้รับ</label>
                                <input type="text" id="recipient-contact-input" placeholder="08x-xxx-xxxx หรือ user@domain.com" class="w-full bg-black border border-white/10 rounded-xl px-3 py-2 text-xs font-bold text-white focus:outline-none focus:border-neon-pink placeholder-zinc-700">
                            </div>

                            <button onclick="proceedToSendStep3()" class="w-full py-2.5 bg-neon-pink hover:bg-neon-yellow text-white hover:text-black rounded-xl text-xs font-black transition-all flex items-center justify-center gap-2 active:scale-95 shadow-neon-pink">
                                ขั้นตอนตรวจสอบขั้นตอนสุดท้าย <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-arrow-right"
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
  <path d="M5 12h14" />
  <path d="m12 5 7 7-7 7" />
</svg>

                            </button>
                        </div>

                        <!-- FLOW STEP 3: Confirm Details (Matches undefined.jpg Screen 3) -->
                        <div id="flow-step-3" class="hidden space-y-3">
                            <p class="text-[10px] text-zinc-300"><strong>ขั้นตอนที่ 3/3:</strong> โปรดตรวจสอบความถูกต้องของรายการ</p>
                            
                            <div class="p-3 bg-black/60 border border-neon-pink/25 rounded-xl space-y-2">
                                <div class="flex justify-between text-xs font-medium">
                                    <span class="text-zinc-400">การแสดง:</span>
                                    <span class="text-white text-right font-extrabold" id="confirm-send-band">Siam Indie Carnival</span>
                                </div>
                                <div class="flex justify-between text-xs font-medium">
                                    <span class="text-zinc-400">รอบที่กำหนด:</span>
                                    <span class="text-neon-pink text-right" id="confirm-send-round">รอบที่ 2</span>
                                </div>
                                <div class="flex justify-between text-xs font-medium">
                                    <span class="text-zinc-400">ตำแหน่งโซน:</span>
                                    <span class="text-neon-blue text-right" id="confirm-send-zone">ZONE GA (A-03)</span>
                                </div>
                                <div class="flex justify-between text-xs font-medium border-t border-white/5 pt-2">
                                    <span class="text-zinc-400">ผู้รับโอนสิทธิ์:</span>
                                    <span class="text-neon-yellow text-right font-mono" id="confirm-send-recipient">089-123-4567</span>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <button onclick="backToSendStep2()" class="w-1/2 py-2.5 bg-zinc-800 hover:bg-zinc-700 text-zinc-300 rounded-xl text-xs font-bold transition-all">
                                    ย้อนกลับ
                                </button>
                                <button onclick="completeTicketTransfer()" class="w-1/2 py-2.5 bg-neon-pink hover:bg-neon-yellow text-white hover:text-black rounded-xl text-xs font-black transition-all shadow-neon-pink active:scale-95">
                                    ยืนยันการโอนย้าย
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SCREEN 5: USER PROFILE (Inspired directly by undefined.jpg Screen 2 Profile) -->
                <div id="view-profile" class="space-y-4 hidden">
                    <div class="bg-neon-cardBg/90 border border-neon-pink/20 rounded-2xl p-6 flex flex-col items-center justify-center text-center">
                        <div class="w-16 h-16 bg-gradient-to-tr from-neon-pink to-neon-blue rounded-full flex items-center justify-center text-black text-xl font-black shadow-neon-pink mb-3 select-none">
                            VIP
                        </div>
                        <h3 class="text-xs font-bold text-white uppercase tracking-wider">คุณปิยะพงษ์ ใจงาม (PIYA)</h3>
                        <p class="text-[9px] text-zinc-400">ID Account: #TC-552382</p>
                        
                        <span class="mt-2.5 bg-neon-pink/10 text-neon-pink border border-neon-pink/30 px-3 py-1 rounded-full text-[8px] font-black flex items-center gap-1">
                            <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-shield-check"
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
  <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
  <path d="m9 12 2 2 4-4" />
</svg>
 VACCINE PASSPORT REGISTERED ✅
                        </span>
                    </div>

                    <!-- Digital Ledger Balances (Synchronized from undefined.jpg details) -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-neon-cardBg/90 border border-neon-blue/20 rounded-xl p-3 flex flex-col justify-between">
                            <span class="text-[8px] text-neon-blue font-black uppercase tracking-wider">Concert Coins</span>
                            <span class="text-base font-extrabold text-neon-blue mt-1" id="profile-coins-display">100,000 C.</span>
                        </div>
                        <div class="bg-neon-cardBg/90 border border-neon-pink/20 rounded-xl p-3 flex flex-col justify-between">
                            <span class="text-[8px] text-neon-pink font-black uppercase tracking-wider">เงินคงเหลือสะสม</span>
                            <span class="text-base font-extrabold text-neon-pink mt-1" id="profile-cash-display">1,000 THB</span>
                        </div>
                    </div>

                    <div class="p-4 bg-neon-cardBg/90 border border-neon-pink/20 rounded-2xl">
                        <h4 class="text-[9px] font-bold text-white uppercase tracking-wider mb-2.5">จัดการระบบจำลอง</h4>
                        <button onclick="triggerDemoReset()" class="w-full py-2.5 bg-zinc-800 hover:bg-zinc-700 text-zinc-300 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 active:scale-95">
                            <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-refresh-cw"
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
  <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
  <path d="M21 3v5h-5" />
  <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" />
  <path d="M8 16H3v5" />
</svg>
 รีเซ็ตระบบจำลองทั้งหมด
                        </button>
                    </div>
                </div>
            </div>

            <!-- In-App Premium Navigation Bar -->
            <div class="absolute bottom-0 left-0 right-0 border-t border-neon-pink/25 bg-neon-cardBg/95 backdrop-blur-2xl py-3 px-2 flex justify-around items-center z-20 shrink-0">
                <button onclick="switchTab('home')" id="nav-home" class="flex flex-col items-center gap-1 text-neon-pink tab-transition active:scale-95">
                    <!-- @license lucide-static v1.24.0 - ISC -->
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

                    <span class="text-[9px] font-bold">หน้าหลัก</span>
                </button>
                <button onclick="switchTab('ai-planner')" id="nav-ai-planner" class="flex flex-col items-center gap-1 text-zinc-500 hover:text-zinc-300 tab-transition active:scale-95">
                    <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-cpu"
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
  <path d="M12 20v2" />
  <path d="M12 2v2" />
  <path d="M17 20v2" />
  <path d="M17 2v2" />
  <path d="M2 12h2" />
  <path d="M2 17h2" />
  <path d="M2 7h2" />
  <path d="M20 12h2" />
  <path d="M20 17h2" />
  <path d="M20 7h2" />
  <path d="M7 20v2" />
  <path d="M7 2v2" />
  <rect x="4" y="4" width="16" height="16" rx="2" />
  <rect x="8" y="8" width="8" height="8" rx="1" />
</svg>

                    <span class="text-[9px] font-bold">AI วางแผน</span>
                </button>
                <button onclick="switchTab('booking')" id="nav-booking" class="flex flex-col items-center gap-1 text-zinc-500 hover:text-zinc-300 tab-transition active:scale-95">
                    <!-- @license lucide-static v1.24.0 - ISC -->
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

                    <span class="text-[9px] font-bold">จองตั๋ว</span>
                </button>
                <button onclick="switchTab('tickets')" id="nav-tickets" class="flex flex-col items-center gap-1 text-zinc-500 hover:text-zinc-300 tab-transition relative active:scale-95">
                    <!-- @license lucide-static v1.24.0 - ISC -->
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

                    <span class="text-[9px] font-bold">ตั๋วของฉัน</span>
                    <span id="nav-ticket-dot" class="absolute top-0 right-3 w-1.5 h-1.5 bg-neon-pink rounded-full hidden"></span>
                </button>
            </div>
        </div>

        <!-- RIGHT PANEL: Live AI Strategy Monitor & System Event Logs (Desktop Only) -->
        <div class="hidden lg:flex flex-col w-full lg:w-1/4 max-w-sm glass-panel-neon border border-neon-pink/20 rounded-[2.5rem] p-6 flex-shrink-0 self-start shadow-2xl h-[650px] z-10">
            <h3 class="text-xs font-bold text-neon-blue uppercase tracking-wider mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-neon-blue animate-ping"></span>
                มอนิเตอร์ขั้นตอนการประมวลผล
            </h3>
            
            <!-- Real-time logs simulated -->
            <div class="bg-black/80 border border-neon-pink/10 rounded-2xl p-4 flex-1 overflow-y-auto phone-display font-mono text-[10px] text-neon-yellow space-y-3 shadow-inner" id="console-logs">
                <div class="text-zinc-500">[10:52:00] Initializing Vibrant Colorful Workspace...</div>
                <div class="text-zinc-500">[10:52:01] Loaded 10 hot indie bands into selection.</div>
                <div class="text-neon-blue">> Screen dividing system applied. Black on top, white on bottom.</div>
            </div>
            
            <div class="mt-4 pt-4 border-t border-neon-pink/20">
                <p class="text-[9px] text-zinc-400 leading-relaxed">
                    * เหตุการณ์คิว การสลับสับเปลี่ยนวงดนตรี การวิเคราะห์ผ่าน AI ปลายทาง ตลอดจนสถานะการส่งบัตรจำลองจะปรากฏขึ้นที่บ็อกซ์มอนิเตอร์เดสก์ท็อปตัวนี้โดยอัตโนมัติ *
                </p>
            </div>
        </div>

    </div>

    <!-- NEW DIRECT E-TICKET VIEWER MODAL (Allows viewing without sending!) -->
    <div id="eticket-viewer-modal" class="fixed inset-0 bg-black/90 flex items-center justify-center z-50 p-4 hidden backdrop-blur-md">
        <div class="bg-neon-cardBg border-2 border-neon-blue rounded-[2.5rem] max-w-xs w-full overflow-hidden shadow-neon-blue flex flex-col relative">
            <div class="absolute right-4 top-4 z-20">
                <button onclick="closeETicketView()" class="w-8 h-8 bg-black/60 hover:bg-neon-pink text-white rounded-full flex items-center justify-center transition-all active:scale-95">
                    <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-x"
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
  <path d="M18 6 6 18" />
  <path d="m6 6 12 12" />
</svg>

                </button>
            </div>

            <!-- E-Ticket Body -->
            <div class="p-6 flex-1 flex flex-col items-center justify-center text-center space-y-4 relative">
                <!-- Glowing laser scanner line visual effect -->
                <div class="absolute left-0 right-0 h-1.5 bg-gradient-to-r from-neon-blue to-neon-pink scanner-line pointer-events-none opacity-80"></div>
                
                <div class="space-y-1">
                    <span class="bg-neon-blue text-black text-[9px] font-black px-2.5 py-0.5 rounded-full uppercase tracking-widest">DIGITAL VIP PASS</span>
                    <h3 class="text-sm font-black text-white" id="eticket-concert-title">Siam Indie Carnival</h3>
                    <p class="text-[9px] text-neon-pink font-mono" id="eticket-date-label">18 ตุลาคม 2569 - รอบที่ 2</p>
                </div>

                <!-- QR CODE Simulation (Stylized SVG for high fidelity) -->
                <div class="w-40 h-40 bg-white p-3 rounded-2xl relative shadow-inner">
                    <svg viewBox="0 0 100 100" class="w-full h-full text-black">
                        <!-- Corners -->
                        <rect x="0" y="0" width="25" height="25" fill="currentColor"/>
                        <rect x="5" y="5" width="15" height="15" fill="white"/>
                        <rect x="8" y="8" width="9" height="9" fill="currentColor"/>
                        
                        <rect x="75" y="0" width="25" height="25" fill="currentColor"/>
                        <rect x="80" y="5" width="15" height="15" fill="white"/>
                        <rect x="83" y="8" width="9" height="9" fill="currentColor"/>

                        <rect x="0" y="75" width="25" height="25" fill="currentColor"/>
                        <rect x="5" y="80" width="15" height="15" fill="white"/>
                        <rect x="8" y="83" width="9" height="9" fill="currentColor"/>
                        
                        <!-- Random abstract QR blocks -->
                        <rect x="35" y="10" width="8" height="8" fill="currentColor"/>
                        <rect x="45" y="5" width="12" height="6" fill="currentColor"/>
                        <rect x="40" y="25" width="10" height="10" fill="currentColor"/>
                        <rect x="60" y="30" width="15" height="5" fill="currentColor"/>
                        <rect x="15" y="40" width="12" height="12" fill="currentColor"/>
                        <rect x="30" y="45" width="8" height="15" fill="currentColor"/>
                        <rect x="50" y="45" width="25" height="8" fill="currentColor"/>
                        <rect x="10" y="60" width="14" height="6" fill="currentColor"/>
                        <rect x="40" y="65" width="18" height="14" fill="currentColor"/>
                        <rect x="70" y="65" width="15" height="15" fill="currentColor"/>
                        <rect x="35" y="80" width="15" height="10" fill="currentColor"/>
                        <rect x="60" y="85" width="20" height="12" fill="currentColor"/>
                    </svg>
                    <!-- Center Logo -->
                    <div class="absolute inset-0 m-auto w-10 h-10 bg-black rounded-lg border border-neon-pink flex items-center justify-center font-bold text-xs text-white">
                        PASS
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 w-full bg-black/40 p-3 rounded-2xl border border-white/5">
                    <div>
                        <span class="text-[8px] text-zinc-400 block uppercase">ZONE</span>
                        <span class="text-xs font-black text-neon-blue" id="eticket-zone-label">ZONE GA</span>
                    </div>
                    <div>
                        <span class="text-[8px] text-zinc-400 block uppercase">SEAT NO</span>
                        <span class="text-xs font-black text-neon-yellow" id="eticket-seat-label">A-03</span>
                    </div>
                </div>

                <div class="space-y-1">
                    <p class="text-[9px] text-green-400 font-bold flex items-center justify-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span> ACTIVE & SECURITY SECURED
                    </p>
                    <p class="text-[8px] text-zinc-400" id="eticket-unique-code">#TC-48593-GOLD</p>
                </div>
            </div>
        </div>
    </div>

    <!-- NEW CONGRATULATIONS / SUCCESS MODAL -->
    <div id="booking-success-modal" class="fixed inset-0 bg-black/80 flex items-center justify-center z-50 p-4 hidden backdrop-blur-md">
        <div class="bg-neon-cardBg border border-neon-pink/40 rounded-[2.5rem] max-w-xs w-full p-6 text-center space-y-4 shadow-neon-pink">
            <div class="w-12 h-12 bg-neon-pink/20 text-neon-pink border border-neon-pink/30 rounded-full flex items-center justify-center mx-auto animate-bounce">
                <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-party-popper"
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
  <path d="M5.8 11.3 2 22l10.7-3.79" />
  <path d="M4 3h.01" />
  <path d="M22 8h.01" />
  <path d="M15 2h.01" />
  <path d="M22 20h.01" />
  <path d="m22 2-2.24.75a2.9 2.9 0 0 0-1.96 3.12c.1.86-.57 1.63-1.45 1.63h-.38c-.86 0-1.6.6-1.76 1.44L14 10" />
  <path d="m22 13-.82-.33c-.86-.34-1.82.2-1.98 1.11c-.11.7-.72 1.22-1.43 1.22H17" />
  <path d="m11 2 .33.82c.34.86-.2 1.82-1.11 1.98C9.52 4.9 9 5.52 9 6.23V7" />
  <path d="M11 13c1.93 1.93 2.83 4.17 2 5-.83.83-3.07-.07-5-2-1.93-1.93-2.83-4.17-2-5 .83-.83 3.07.07 5 2Z" />
</svg>

            </div>
            <div>
                <h4 class="text-sm font-extrabold text-white uppercase">จองบัตรคอนเสิร์ตสำเร็จ!</h4>
                <p class="text-[11px] text-zinc-300 mt-1.5 leading-relaxed" id="success-modal-message">
                    คุณได้รับตั๋วเข้างานคอนเสิร์ตใบจริงไว้ในครอบครองเรียบร้อยแล้ว โดยคุณสามารถเปิดสแกนเข้างานได้ทันที!
                </p>
            </div>
            <div class="space-y-2">
                <button onclick="viewTicketImmediately()" class="w-full py-2.5 bg-neon-pink hover:bg-white text-white hover:text-black rounded-xl text-xs font-black uppercase transition-all shadow-md">
                    เปิดดูตั๋วทันที (View Ticket)
                </button>
                <button onclick="closeSuccessModal()" class="w-full py-2 bg-zinc-800 text-zinc-400 hover:text-white rounded-xl text-[10px] font-bold uppercase transition-all">
                    ปิดหน้าต่างนี้
                </button>
            </div>
        </div>
    </div>

    <!-- CUSTOM ALERT DIALOG -->
    <div id="custom-alert-modal" class="fixed inset-0 bg-black/80 flex items-center justify-center z-50 p-4 hidden backdrop-blur-sm">
        <div class="bg-neon-cardBg border border-neon-pink/40 rounded-3xl max-w-xs w-full p-6 text-center space-y-4 shadow-neon-pink">
            <div class="w-12 h-12 bg-neon-pink/10 text-neon-pink border border-neon-pink/30 rounded-full flex items-center justify-center mx-auto">
                <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-alert-circle"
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
  <circle cx="12" cy="12" r="10" />
  <line x1="12" x2="12" y1="8" y2="12" />
  <line x1="12" x2="12.01" y1="16" y2="16" />
</svg>

            </div>
            <div>
                <h4 class="text-xs font-extrabold text-white uppercase" id="custom-alert-title">แจ้งเตือนระบบ</h4>
                <p class="text-[11px] text-zinc-300 mt-1.5 leading-relaxed" id="custom-alert-msg">ข้อมูลไม่ถูกต้อง</p>
            </div>
            <button onclick="closeCustomAlert()" class="w-full py-2 bg-neon-pink text-white rounded-xl text-xs font-black uppercase transition-all shadow-md">
                ตกลง
            </button>
        </div>
    </div>

    <!-- JAVASCRIPT STATE CONTROLLER & SIMULATION ENGINE -->
    <script>
        const premiumBands = [
            { id: 0, name: "Siam Indie Carnival", tour: "Vibrant Ground Tour 2026", venue: "Stadium Arena Ground", genre: "Indie Pop & Rock", basePrice: 4500, highlight: "แนะนำสุดมันส์ 🎸" },
            { id: 1, name: "Neon Symphonica", tour: "Cyber Orchestral Journey", venue: "Grand Dome Hall", genre: "Synthwave Orchestral", basePrice: 5000, highlight: "สีสันตระการตา 🌈" },
            { id: 2, name: "L’Amour Electro Opera", tour: "Modern Parisian Rave Gala", venue: "Imperial Center", genre: "Techno Opera", basePrice: 6500, highlight: "ตั๋วรอบ VIP แน่น 🍷" },
            { id: 3, name: "Acid Jazz Collective", tour: "Soulful Neon Grooves Session", venue: "The Gilded Lounge", genre: "Contemporary Acid Jazz", basePrice: 3000, highlight: "บัตรใกล้หมด 🎷" },
            { id: 4, name: "The Aurora Dreams", tour: "Ambient Cinematic Whispers", venue: "Planetarium Dome", genre: "Neo-Ambient Pop", basePrice: 3500, highlight: "จองง่ายสุดแนะนำ ❄️" },
            { id: 5, name: "Vibrant Strings Quartet", tour: "Vivaldi Remix Rave 2026", venue: "Metropolitan Hall", genre: "Classic-Crossover EDM", basePrice: 4000, highlight: "ดีไซน์หรูหรา 🎻" },
            { id: 6, name: "Cosmic Choral Echoes", tour: "Sistine Echoes Festival", venue: "St. Jude Arena", genre: "Progressive Choral", basePrice: 5500, highlight: "แย่งคิวสูงสุด 🔥" },
            { id: 7, name: "Vibe Dust Brass Club", tour: "Retro Funk & Brass Explosion", venue: "Ballroom Pavilion", genre: "Retro Funk Soul", basePrice: 4500, highlight: "เต้นมันส์แน่นอน 🎺" },
            { id: 8, name: "Ethereal Harp & Bass", tour: "Spritely Whispers Session", venue: "Glass Green Pavilion", genre: "Folktronica Recital", basePrice: 2500, highlight: "คิวเหลือเยอะสบาย 🍃" },
            { id: 9, name: "Velo Virtuoso Master", tour: "Liszt & Electro Solo Showcase", venue: "Siam Conservatory", genre: "Avant-Garde Piano", basePrice: 6000, highlight: "บัตรสะสมพิเศษ 🎹" }
        ];

        let currentBandIndex = 0;
        let selectedRound = 2; // Default Round 2
        let currentTab = 'home';
        let currentTicketSubTab = 'upcoming';
        let bookedTickets = []; // List of successful bookings
        let selectedSeats = []; // Array of currently selected seat IDs
        let ticketIndexToSend = null; // Target index of the ticket currently being transferred

        // User simulated funds balances
        let userCoins = 100000;
        let userCash = 1000;

        const zoneMultiplier = { 'VIP': 1.44, 'GA': 1.0, 'DE': 0.55 };
        const roundNames = {
            1: { date: "17 ตุลาคม 2569", label: "เสาร์ 17 ต.ค. (รอบที่ 1)" },
            2: { date: "18 ตุลาคม 2569", label: "อาทิตย์ 18 ต.ค. (รอบที่ 2)" },
            3: { date: "19 ตุลาคม 2569", label: "จันทร์ 19 ต.ค. (รอบที่ 3)" }
        };

        let selectedZone = '';
        let paymentTimerInterval = null;

        window.onload = function() {
            renderBandSelectors();
            selectBand(0);
            renderTicketsList();
            updateProfileUI();
            addLog("System initialized with Vibrant Color Theme. Ready to serve users.");
        };

        function updateProfileUI() {
            document.getElementById('profile-coins-display').innerText = `${userCoins.toLocaleString()} C.`;
            document.getElementById('profile-cash-display').innerText = `${userCash.toLocaleString()} THB`;
            document.getElementById('payment-coins-balance').innerText = `${userCoins.toLocaleString()} C.`;
        }

        function renderBandSelectors() {
            const desktopContainer = document.getElementById('desktop-band-selector');
            const mobileContainer = document.getElementById('mobile-band-carousel');
            
            desktopContainer.innerHTML = '';
            mobileContainer.innerHTML = '';

            premiumBands.forEach((band, index) => {
                // Desktop list element
                const desktopCard = document.createElement('button');
                desktopCard.onclick = () => selectBand(index);
                desktopCard.id = `desktop-band-card-${index}`;
                desktopCard.className = "w-full text-left p-3 rounded-2xl border transition-all flex justify-between items-center bg-white/5 border-white/5 hover:border-neon-pink/40";
                desktopCard.innerHTML = `
                    <div class="flex flex-col">
                        <span class="text-xs font-black text-white">${band.name}</span>
                        <span class="text-[9px] text-zinc-400">${band.genre}</span>
                    </div>
                    <span class="text-[8px] bg-neon-pink/15 text-neon-pink border border-neon-pink/30 px-2 py-0.5 rounded font-extrabold">
                        ${band.highlight}
                    </span>
                `;
                desktopContainer.appendChild(desktopCard);

                // Mobile Carousel element
                const mobileCard = document.createElement('button');
                mobileCard.onclick = () => selectBand(index);
                mobileCard.id = `mobile-band-card-${index}`;
                mobileCard.className = "snap-start shrink-0 w-36 p-3 bg-neon-cardBg border border-white/10 rounded-2xl text-left flex flex-col justify-between h-20 transition-all";
                mobileCard.innerHTML = `
                    <span class="text-[8px] text-neon-yellow font-black uppercase tracking-widest">${band.highlight}</span>
                    <h5 class="text-[10px] font-black text-white truncate w-full">${band.name}</h5>
                    <span class="text-[8px] text-zinc-400 block">${band.genre}</span>
                `;
                mobileContainer.appendChild(mobileCard);
            });
        }

        /* Real-time band/genre search filter (desktop + mobile stay in sync) */
        function filterBands(query) {
            const q = (query || '').trim().toLowerCase();

            // Keep both search boxes in sync
            const dSearch = document.getElementById('desktop-band-search');
            const mSearch = document.getElementById('mobile-band-search');
            if (dSearch && dSearch.value !== query) dSearch.value = query;
            if (mSearch && mSearch.value !== query) mSearch.value = query;

            let matchCount = 0;
            premiumBands.forEach((band, index) => {
                const haystack = `${band.name} ${band.genre}`.toLowerCase();
                const isMatch = q === '' || haystack.includes(q);
                if (isMatch) matchCount++;

                const dCard = document.getElementById(`desktop-band-card-${index}`);
                const mCard = document.getElementById(`mobile-band-card-${index}`);
                if (dCard) dCard.classList.toggle('hidden', !isMatch);
                if (mCard) mCard.classList.toggle('hidden', !isMatch);
            });

            // Toggle "no results" messages
            const dEmpty = document.getElementById('desktop-band-empty');
            const mEmpty = document.getElementById('mobile-band-empty');
            if (dEmpty) dEmpty.classList.toggle('hidden', matchCount !== 0);
            if (mEmpty) mEmpty.classList.toggle('hidden', matchCount !== 0);

            addLog(`Search filter: "${q}" → ${matchCount} match(es).`);
        }

        function selectBand(index) {
            currentBandIndex = index;
            const band = premiumBands[index];
            
            addLog(`User selected band: ${band.name}`);

            // Update Highlight classes in Desktop Cards
            premiumBands.forEach((_, bIdx) => {
                const dCard = document.getElementById(`desktop-band-card-${bIdx}`);
                const mCard = document.getElementById(`mobile-band-card-${bIdx}`);
                
                if (bIdx === index) {
                    if (dCard) dCard.className = "w-full text-left p-3 rounded-2xl border-2 border-neon-pink bg-neon-pink/10 transition-all flex justify-between items-center shadow-neon-pink";
                    if (mCard) mCard.className = "snap-start shrink-0 w-36 p-3 bg-neon-pink/10 border-2 border-neon-pink rounded-2xl text-left flex flex-col justify-between h-20 transition-all scale-105 shadow-neon-pink";
                } else {
                    if (dCard) dCard.className = "w-full text-left p-3 rounded-2xl border transition-all flex justify-between items-center bg-white/5 border-white/5 hover:border-neon-pink/40";
                    if (mCard) mCard.className = "snap-start shrink-0 w-36 p-3 bg-neon-cardBg border border-white/10 rounded-2xl text-left flex flex-col justify-between h-20 transition-all";
                }
            });

            // Update Main Hero Banner & Details
            document.getElementById('banner-genre').innerText = `GENRE: ${band.genre.toUpperCase()}`;
            document.getElementById('banner-concert-title').innerText = band.name;
            document.getElementById('banner-venue').innerHTML = `<!-- @license lucide-static v1.24.0 - ISC -->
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
 ${band.venue}`;
            
            // Update Prices Zone
            document.getElementById('price-zone-ab').innerText = `${Math.floor(band.basePrice * zoneMultiplier['VIP']).toLocaleString()} THB`;
            document.getElementById('price-zone-cd').innerText = `${Math.floor(band.basePrice * zoneMultiplier['GA']).toLocaleString()} THB`;
            document.getElementById('price-zone-ef').innerText = `${Math.floor(band.basePrice * zoneMultiplier['DE']).toLocaleString()} THB`;

            // Update Seat Selection Prices inside Map Selection Buttons
            document.getElementById('zone-vip-map-price').innerText = `${(Math.floor(band.basePrice * zoneMultiplier['VIP']) / 1000).toFixed(1)}K THB`;
            document.getElementById('zone-ga-map-price').innerText = `${(Math.floor(band.basePrice * zoneMultiplier['GA']) / 1000).toFixed(1)}K THB`;
            document.getElementById('zone-de-map-price').innerText = `${(Math.floor(band.basePrice * zoneMultiplier['DE']) / 1000).toFixed(1)}K THB`;

            // Update booking round details & AI planner reference
            document.getElementById('booking-round-header').innerText = `${band.name} - ${roundNames[selectedRound].label}`;
            document.getElementById('ai-selected-band-name').innerText = band.name;
        }

        function selectConcertRound(roundId) {
            selectedRound = roundId;
            addLog(`Concert Showtime selected: Round ${roundId}`);

            // Reset selected states visually on Home Tab
            [1, 2, 3].forEach(r => {
                const card = document.getElementById(`round-card-${r}`);
                if (r === roundId) {
                    card.className = "border-2 border-neon-pink bg-neon-pink/5 rounded-xl p-2 text-center flex flex-col justify-between transition-all relative scale-105";
                    if (!card.querySelector('.selected-badge')) {
                        const badge = document.createElement('div');
                        badge.className = "selected-badge absolute -top-1.5 left-1/2 -translate-x-1/2 bg-neon-pink text-white text-[6px] font-extrabold px-1.5 py-0.2 rounded-full uppercase tracking-wider";
                        badge.innerText = "SELECTED";
                        card.appendChild(badge);
                    }
                } else {
                    card.className = "border border-neon-pink/20 bg-white/5 hover:border-neon-pink rounded-xl p-2 text-center flex flex-col justify-between transition-all relative";
                    const badge = card.querySelector('.selected-badge');
                    if (badge) card.removeChild(badge);
                }
            });

            // Update Booking references
            const band = premiumBands[currentBandIndex];
            document.getElementById('booking-round-header').innerText = `${band.name} - ${roundNames[selectedRound].label}`;

            // Sync with AI Planner Select box
            const aiSelect = document.getElementById('ai-round');
            if (aiSelect) aiSelect.value = roundId.toString();
        }

        function syncRoundSelector(roundValue) {
            selectConcertRound(parseInt(roundValue));
        }

        function generateAIStrategy() {
            addLog("Executing AI Strategy Engine with inputs...");
            
            const aiRound = document.getElementById('ai-round').value;
            const aiBudget = parseInt(document.getElementById('ai-budget').value);
            const aiSeatPref = document.getElementById('ai-seating-pref').value;
            const aiNetSpeed = parseInt(document.getElementById('ai-net-speed').value);

            let successChance = 50;
            let netSpeedDesc = "";
            let strategyAdviceText = "";

            if (aiNetSpeed >= 1000) {
                successChance += 25;
                netSpeedDesc = "เน็ตสาย LAN ความเร็วแสง ⚡";
            } else if (aiNetSpeed >= 100) {
                successChance += 10;
                netSpeedDesc = "เน็ตมือถือ 5G ทั่วไป 🌐";
            } else {
                successChance -= 20;
                netSpeedDesc = "เน็ต Wi-Fi สาธารณะค่อนข้างช้า ⚠️";
            }

            if (aiRound == "1") {
                successChance -= 20; // High competition
            } else if (aiRound == "3") {
                successChance += 15; // Easier chances
            }

            // Bound checking
            successChance = Math.min(99, Math.max(5, successChance));

            // Generate strategic response paragraphs
            const currentBand = premiumBands[currentBandIndex];
            
            strategyAdviceText = `
                <p><strong>คำแนะนำเชิงลึก:</strong> สำหรับวง <span class="text-neon-pink font-extrabold">${currentBand.name}</span> ในรอบแสดง ${roundNames[aiRound].label}</p>
                <ul class="list-disc pl-4 space-y-1 mt-2 text-[11px] text-zinc-300">
                    <li>อินเทอร์เน็ตประเภท <strong>${netSpeedDesc}</strong> ของคุณ จะใช้เวลาการส่งคำขอจองคิวเพียง <span class="text-neon-blue font-bold">${aiNetSpeed >= 1000 ? '0.04 วินาที' : '0.22 วินาที'}</span></li>
                    <li>งบประมาณ <span class="text-neon-yellow font-black">${aiBudget.toLocaleString()} THB</span> เหมาะกับการเลือกโซน <strong>${aiBudget >= 6500 ? 'ZONE VIP' : (aiBudget >= 4500 ? 'ZONE GA' : 'ZONE DE')}</strong></li>
                    <li>ยุทธวิธีที่ดีที่สุดคือ: <span class="text-white underline font-bold">ควรกดเลือกที่นั่งทันทีหลังจากหลุดคิวรอคอย</span> ไม่ควรลังเลเปลี่ยนใจไปมา เพราะอัตราการระดมจองฝั่งคนส่วนใหญ่อยู่ที่โซน GA</li>
                </ul>
            `;

            document.getElementById('ai-success-rate').innerText = `โอกาสผ่าน: ${successChance}%`;
            document.getElementById('ai-response-text').innerHTML = strategyAdviceText;
            document.getElementById('ai-result-panel').classList.remove('hidden');

            addLog(`AI processed. Calculated Success Chance: ${successChance}%`);
        }

        function startQueueSimulation() {
            switchTab('booking');
            
            // Switch view specifically to queue countdown
            document.getElementById('booking-queue').classList.remove('hidden');
            document.getElementById('booking-zone-select').classList.add('hidden');
            document.getElementById('booking-seat-select').classList.add('hidden');
            document.getElementById('booking-payment').classList.add('hidden');

            addLog("Simulation: Queuing session started. Connecting to ticket dispatcher...");

            let qNum = Math.floor(Math.random() * 15000) + 12000;
            const progressCircle = document.getElementById('queue-progress');
            const queueLabel = document.getElementById('queue-number');
            const predLabel = document.getElementById('queue-prediction-label');

            const totalSteps = 4;
            let currentStep = 0;

            const interval = setInterval(() => {
                currentStep++;
                qNum = Math.floor(qNum / (currentStep + 1.2));
                queueLabel.innerText = `#${qNum.toLocaleString()}`;

                // Update circle dashoffset (stroke-dasharray="301.6")
                const percentage = (totalSteps - currentStep) / totalSteps;
                const offset = 301.6 * percentage;
                progressCircle.style.strokeDashoffset = offset;

                if (currentStep === 1) {
                    predLabel.innerText = "กำลังเข้าคิวสำเร็จ... รออีกอึดใจเดียว";
                    addLog("Queue update: Thread active. Advancing queue ticket.");
                } else if (currentStep === 2) {
                    predLabel.innerText = "ใกล้ถึงคิวของคุณแล้ว! ห้ามรีเฟรชหน้าจอเด็ดขาด";
                    addLog("Queue update: Seat allocator cache cleared.");
                } else if (currentStep === 3) {
                    predLabel.innerText = "เข้าสู่ห้องจองที่นั่งทันที...";
                } else if (currentStep >= totalSteps) {
                    clearInterval(interval);
                    addLog("Queue completed! Redirecting user to Zone Selection Map.");
                    showZoneSelection();
                }
            }, 1200);
        }

        function showZoneSelection() {
            document.getElementById('booking-queue').classList.add('hidden');
            document.getElementById('booking-zone-select').classList.remove('hidden');
            document.getElementById('booking-seat-select').classList.add('hidden');
            document.getElementById('booking-payment').classList.add('hidden');
        }

        function selectZone(zone) {
            selectedZone = zone;
            addLog(`User clicked and selected: ZONE ${zone}`);

            document.getElementById('current-selected-zone-tag').innerText = `ZONE ${zone}`;
            document.getElementById('booking-zone-select').classList.add('hidden');
            document.getElementById('booking-seat-select').classList.remove('hidden');
            document.getElementById('booking-payment').classList.add('hidden');

            renderSeatGrid();
        }

        function renderSeatGrid() {
            const container = document.getElementById('seat-grid-container');
            container.innerHTML = '';
            selectedSeats = [];

            // Seed 24 seats in grid
            for (let i = 1; i <= 24; i++) {
                const seatName = `${selectedZone}-${String.fromCharCode(64 + Math.ceil(i/6))}${i % 6 || 6}`;
                const seatButton = document.createElement('button');
                seatButton.id = `seat-${seatName}`;
                
                // Randomly assign occupied status to 45% of the seats
                const isOccupied = Math.random() < 0.45;

                if (isOccupied) {
                    seatButton.className = "w-10 h-10 bg-zinc-800 rounded-lg text-[9px] text-zinc-600 font-bold cursor-not-allowed";
                    seatButton.innerText = "Occupied";
                    seatButton.disabled = true;
                } else {
                    seatButton.className = "w-10 h-10 bg-neon-darkBg border border-neon-pink/20 rounded-lg text-[9px] text-zinc-300 font-extrabold hover:border-neon-pink hover:text-neon-pink transition-all active:scale-95";
                    seatButton.innerText = seatName;
                    seatButton.onclick = () => selectSeat(seatName);
                }
                
                container.appendChild(seatButton);
            }
        }

        function selectSeat(seatId) {
            const index = selectedSeats.indexOf(seatId);
            const button = document.getElementById(`seat-${seatId}`);
            
            if (index > -1) {
                // Deselect if already selected
                selectedSeats.splice(index, 1);
                button.className = "w-10 h-10 bg-neon-darkBg border border-neon-pink/20 rounded-lg text-[9px] text-zinc-300 font-extrabold hover:border-neon-pink hover:text-neon-pink transition-all active:scale-95";
            } else {
                // Select (Limit to max 6 tickets per transaction)
                if (selectedSeats.length >= 6) {
                    showCustomAlert("จำกัดจำนวน", "คุณสามารถเลือกจองที่นั่งได้สูงสุด 6 ที่นั่งต่อครั้ง");
                    return;
                }
                selectedSeats.push(seatId);
                button.className = "w-10 h-10 bg-neon-pink border-2 border-white text-white rounded-lg text-[9px] font-black shadow-neon-pink scale-105";
            }

            const confirmBtn = document.getElementById('confirm-seat-btn');
            if (selectedSeats.length > 0) {
                confirmBtn.disabled = false;
                confirmBtn.className = "w-full py-3 bg-gradient-to-r from-neon-pink to-neon-blue hover:from-neon-blue hover:to-neon-pink text-white rounded-xl text-xs font-black transition-all flex items-center justify-center gap-2 shadow-neon-pink active:scale-95 cursor-pointer";
                confirmBtn.innerHTML = `ยืนยันสิทธิ์จองตั๋วเข้ากระเป๋า (${selectedSeats.length} ใบ) <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-arrow-right"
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
  <path d="M5 12h14" />
  <path d="m12 5 7 7-7 7" />
</svg>
`;
            } else {
                confirmBtn.disabled = true;
                confirmBtn.className = "w-full py-3 bg-zinc-800 text-zinc-500 rounded-xl text-xs font-black transition-all flex items-center justify-center gap-2 cursor-not-allowed";
                confirmBtn.innerHTML = `ยืนยันสิทธิ์จองตั๋วเข้ากระเป๋า <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-arrow-right"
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
  <path d="M5 12h14" />
  <path d="m12 5 7 7-7 7" />
</svg>
`;
            }
            addLog(`Current selected seats count: ${selectedSeats.length} (${selectedSeats.join(', ')})`);
        }

        function backToZoneSelect() {
            document.getElementById('booking-seat-select').classList.add('hidden');
            document.getElementById('booking-zone-select').classList.remove('hidden');
            document.getElementById('booking-payment').classList.add('hidden');
            selectedSeats = [];
            document.getElementById('confirm-seat-btn').disabled = true;
            document.getElementById('confirm-seat-btn').className = "w-full py-3 bg-zinc-800 text-zinc-500 rounded-xl text-xs font-black transition-all flex items-center justify-center gap-2 cursor-not-allowed";
            document.getElementById('confirm-seat-btn').innerHTML = `ยืนยันสิทธิ์จองตั๋วเข้ากระเป๋า <!-- @license lucide-static v1.24.0 - ISC -->
<svg
  class="lucide lucide-arrow-right"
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
  <path d="M5 12h14" />
  <path d="m12 5 7 7-7 7" />
</svg>
`;
        }

        /* NEW PAYMENT PAGE INITIATION */
        function proceedToPayment() {
            if (selectedSeats.length === 0 || !selectedZone) return;

            const band = premiumBands[currentBandIndex];
            const finalPriceSingle = Math.floor(band.basePrice * zoneMultiplier[selectedZone]);
            const rawSubtotal = finalPriceSingle * selectedSeats.length;
            const systemFee = 20;
            const totalSum = rawSubtotal + systemFee;

            // Update Payment Summary UI Screen Elements
            document.getElementById('payment-summary-band').innerText = band.name;
            document.getElementById('payment-summary-showtime').innerText = `รอบที่ ${selectedRound} (${roundNames[selectedRound].label})`;
            document.getElementById('payment-summary-seats-label').innerText = `โซน ${selectedZone} (${selectedSeats.length} ใบ: ${selectedSeats.join(', ')})`;
            document.getElementById('payment-summary-raw-price').innerText = `${rawSubtotal.toLocaleString()} THB`;
            document.getElementById('payment-summary-total-price').innerText = `${totalSum.toLocaleString()} THB`;

            // Reset forms state
            document.querySelectorAll('input[name="payment-method-choice"]').forEach(radio => {
                if(radio.value === 'promptpay') radio.checked = true;
            });
            togglePaymentForm('promptpay');

            // Set up 5 minute simulation timer
            let duration = 300; // 5 mins in seconds
            const timerLabel = document.getElementById('payment-timer');
            clearInterval(paymentTimerInterval);
            
            paymentTimerInterval = setInterval(() => {
                let minutes = Math.floor(duration / 60);
                let seconds = duration % 60;
                
                minutes = minutes < 10 ? '0' + minutes : minutes;
                seconds = seconds < 10 ? '0' + seconds : seconds;
                
                timerLabel.innerText = `${minutes}:${seconds}`;
                
                if (--duration < 0) {
                    clearInterval(paymentTimerInterval);
                    showCustomAlert("หมดเวลาการจอง", "หมดเวลาการสำรองบัตรคอนเสิร์ตชั่วคราว ระบบได้ปลดปล่อยที่นั่งกลับคืนสู่สารบบเรียบร้อยแล้ว");
                    backToSeatSelect();
                }
            }, 1000);

            // Navigate to payment screen
            document.getElementById('booking-seat-select').classList.add('hidden');
            document.getElementById('booking-payment').classList.remove('hidden');

            addLog(`Proceeded to Simulated Payment Screen. Price calculated: ${totalSum.toLocaleString()} THB.`);
        }

        function backToSeatSelect() {
            clearInterval(paymentTimerInterval);
            document.getElementById('booking-payment').classList.add('hidden');
            document.getElementById('booking-seat-select').classList.remove('hidden');
            addLog("Returned back to seat layout.");
        }

        function togglePaymentForm(method) {
            const promptPayDiv = document.getElementById('payment-form-promptpay');
            const cardDiv = document.getElementById('payment-form-card');
            const coinsDiv = document.getElementById('payment-form-coins');

            promptPayDiv.classList.add('hidden');
            cardDiv.classList.add('hidden');
            coinsDiv.classList.add('hidden');

            if(method === 'promptpay') promptPayDiv.classList.remove('hidden');
            if(method === 'card') cardDiv.classList.remove('hidden');
            if(method === 'coins') coinsDiv.classList.remove('hidden');

            addLog(`Payment selector toggled to: ${method.toUpperCase()}`);
        }

        /* NEW CONFIRM PAYMENT AND ISSUE TICKETS */
        function confirmPaymentAndIssueTickets() {
            if (selectedSeats.length === 0 || !selectedZone) return;

            const band = premiumBands[currentBandIndex];
            const finalPriceSingle = Math.floor(band.basePrice * zoneMultiplier[selectedZone]);
            const rawSubtotal = finalPriceSingle * selectedSeats.length;
            const systemFee = 20;
            const totalSum = rawSubtotal + systemFee;

            // Get selected payment choice
            const paymentChoice = document.querySelector('input[name="payment-method-choice"]:checked').value;

            // If coins, check balance and deduct
            if (paymentChoice === 'coins') {
                if (userCoins < totalSum) {
                    showCustomAlert("เหรียญไม่พอ", "ยอดเหรียญ Concert Coins ของคุณไม่เพียงพอกรณีทำรายการนี้!");
                    return;
                }
                userCoins -= totalSum;
                addLog(`Concert Coins deducted: -${totalSum} C. Remaining: ${userCoins} C.`);
            } else {
                // Mock simple bank transaction
                addLog(`Simulated cash gateway success. Payment processed via ${paymentChoice.toUpperCase()}.`);
            }

            // Push each seat as ticket object
            selectedSeats.forEach(seat => {
                const ticketObj = {
                    bandName: band.name,
                    zone: selectedZone,
                    seat: seat,
                    price: finalPriceSingle,
                    round: selectedRound,
                    roundName: roundNames[selectedRound].label,
                    roundDate: roundNames[selectedRound].date,
                    venue: band.venue,
                    id: `TC-${Math.floor(Math.random() * 90000) + 10000}`
                };
                bookedTickets.push(ticketObj);
            });

            // Update UI State & balances
            updateProfileUI();
            clearInterval(paymentTimerInterval);
            document.getElementById('nav-ticket-dot').classList.remove('hidden');
            renderTicketsList();

            addLog(`Successfully processed payment and issued ${selectedSeats.length} ticket(s).`);

            // Adjust message inside Success Modal
            const paymentMethodText = paymentChoice === 'coins' ? 'หักผ่านระบบ Concert Coins สำเร็จ' : 'ชำระเงินตามระบบเรียบร้อย';
            document.getElementById('success-modal-message').innerHTML = `
                ชำระเงินเรียบร้อยแล้ว (${paymentMethodText}) <br> 
                คุณได้รับตั๋วเข้างานคอนเสิร์ตใบจริง <strong>จำนวน ${selectedSeats.length} ใบ</strong> เก็บไว้ในครอบครองเรียบร้อยแล้ว พร้อมสแกนเข้าสู่หน้างานได้ทันที!
            `;

            // Open congratulations popup
            document.getElementById('booking-success-modal').classList.remove('hidden');

            // Reset back ready for next booking
            selectedSeats = [];
            backToZoneSelect(); 
        }

        function renderTicketsList() {
            const container = document.getElementById('dynamic-tickets-container');
            const emptyView = document.getElementById('empty-tickets-view');
            
            container.innerHTML = '';

            if (bookedTickets.length === 0) {
                emptyView.classList.remove('hidden');
                document.getElementById('nav-ticket-dot').classList.add('hidden');
                return;
            }

            emptyView.classList.add('hidden');

            bookedTickets.forEach((ticket, idx) => {
                const card = document.createElement('div');
                card.className = "bg-gradient-to-r from-neon-cardBg to-neon-purple/40 border border-neon-pink/30 rounded-2xl overflow-hidden relative shadow-lg";
                card.innerHTML = `
                    <div class="absolute left-0 top-0 bottom-0 w-2 bg-neon-pink"></div>
                    <div class="p-4 flex gap-4">
                        <div class="w-16 h-16 bg-black rounded-xl border border-neon-pink/30 flex flex-col items-center justify-center font-bold shrink-0 relative overflow-hidden">
                            <div class="absolute inset-0 bg-neon-pink/5"></div>
                            <span class="text-[10px] text-neon-pink font-extrabold">${ticket.zone}</span>
                            <span class="text-[7px] text-white font-mono uppercase tracking-wider">TICKET</span>
                        </div>
                        <div class="flex-1">
                            <span class="bg-neon-pink/20 text-neon-pink border border-neon-pink/30 text-[7px] font-black px-2 py-0.5 rounded uppercase inline-block">CONFIRMED PASS</span>
                            <h4 class="text-xs font-black text-white mt-1">${ticket.bandName}</h4>
                            <p class="text-[9px] text-zinc-300 mt-0.5">${ticket.roundDate} // ${ticket.venue}</p>
                            
                            <div class="flex gap-4 mt-3">
                                <div>
                                    <p class="text-[7px] text-zinc-400 uppercase tracking-wider font-bold">ZONE</p>
                                    <p class="text-xs font-bold text-neon-blue">ZONE ${ticket.zone}</p>
                                </div>
                                <div>
                                    <p class="text-[7px] text-zinc-400 uppercase tracking-wider font-bold">SEAT NO</p>
                                    <p class="text-xs font-bold text-neon-yellow">${ticket.seat}</p>
                                </div>
                                <div>
                                    <p class="text-[7px] text-zinc-400 uppercase tracking-wider font-bold">STATUS</p>
                                    <p class="text-[8px] font-black text-green-400 flex items-center gap-1">
                                        <span class="w-1 h-1 rounded-full bg-green-400 animate-ping"></span> พร้อมใช้งาน
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-dashed border-white/10 px-4 py-3 bg-black/40 flex justify-between items-center gap-1.5">
                        <span class="text-[8px] text-neon-pink font-mono">CODE: #${ticket.id}-GOLD</span>
                        <div class="flex gap-1.5 shrink-0">
                            <button onclick="openETicketView(${idx})" class="px-2.5 py-1.5 bg-neon-blue hover:bg-white text-black rounded-lg text-[9px] font-black transition-all flex items-center gap-1 shadow-neon-blue active:scale-95">
                                <!-- @license lucide-static v1.24.0 - ISC -->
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
 ดูตั๋วเข้างาน
                            </button>
                            <button onclick="openSendTicketsFlow(${idx})" class="px-2.5 py-1.5 bg-neon-pink hover:bg-white text-white hover:text-black rounded-lg text-[9px] font-black transition-all flex items-center gap-1 shadow-neon-pink active:scale-95">
                                <!-- @license lucide-static v1.24.0 - ISC -->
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
 ส่งต่อ
                            </button>
                        </div>
                    </div>
                `;
                container.appendChild(card);
            });
        }

        function switchTab(tabId) {
            currentTab = tabId;
            addLog(`Navigation: Switched to ${tabId.toUpperCase()} view`);

            const tabs = ['home', 'ai-planner', 'booking', 'tickets', 'profile'];
            tabs.forEach(t => {
                const el = document.getElementById(`view-${t}`);
                const nav = document.getElementById(`nav-${t}`);
                
                if (el) {
                    if (t === tabId) {
                        el.classList.remove('hidden');
                    } else {
                        el.classList.add('hidden');
                    }
                }

                if (nav) {
                    if (t === tabId) {
                        nav.className = "flex flex-col items-center gap-1 text-neon-pink tab-transition scale-105";
                    } else {
                        nav.className = "flex flex-col items-center gap-1 text-zinc-500 hover:text-zinc-300 tab-transition";
                    }
                }
            });

            // Close sending flow upon changing tab to clean views
            if (tabId !== 'tickets') {
                closeSendTicketsFlow();
            }
        }

        function switchTicketSubTab(subTabId) {
            currentTicketSubTab = subTabId;
            const upcomingBtn = document.getElementById('ticket-tab-upcoming');
            const pastBtn = document.getElementById('ticket-tab-past');
            const pastItem = document.getElementById('past-ticket-item');
            const container = document.getElementById('dynamic-tickets-container');
            const emptyView = document.getElementById('empty-tickets-view');

            if (subTabId === 'upcoming') {
                upcomingBtn.className = "py-2 text-[10px] font-black tracking-widest text-black bg-neon-pink rounded-lg transition-all uppercase";
                pastBtn.className = "py-2 text-[10px] font-black tracking-widest text-zinc-400 hover:text-white rounded-lg transition-all uppercase";
                pastItem.classList.add('hidden');
                
                if (bookedTickets.length > 0) {
                    container.classList.remove('hidden');
                    emptyView.classList.add('hidden');
                } else {
                    container.classList.add('hidden');
                    emptyView.classList.remove('hidden');
                }
            } else {
                pastBtn.className = "py-2 text-[10px] font-black tracking-widest text-black bg-neon-pink rounded-lg transition-all uppercase";
                upcomingBtn.className = "py-2 text-[10px] font-black tracking-widest text-zinc-400 hover:text-white rounded-lg transition-all uppercase";
                
                container.classList.add('hidden');
                emptyView.classList.add('hidden');
                pastItem.classList.remove('hidden');
            }
            addLog(`Switched My Tickets sub-tab to: ${subTabId.toUpperCase()}`);
        }

        /* NEW VIEW DIRECT E-TICKET FUNCTION */
        function openETicketView(index) {
            let activeTicket;
            if (typeof index === 'number' && bookedTickets[index]) {
                activeTicket = bookedTickets[index];
            } else if (bookedTickets.length > 0) {
                activeTicket = bookedTickets[bookedTickets.length - 1];
            } else {
                showCustomAlert("ข้อผิดพลาด", "คุณไม่มีตั๋วที่ใช้งานได้ในขณะนี้ กรุณาทำการซื้อตั๋วก่อนเปิดดู");
                return;
            }
            
            document.getElementById('eticket-concert-title').innerText = activeTicket.bandName;
            document.getElementById('eticket-date-label').innerText = `${activeTicket.roundDate} // ${activeTicket.venue}`;
            document.getElementById('eticket-zone-label').innerText = `ZONE ${activeTicket.zone}`;
            document.getElementById('eticket-seat-label').innerText = activeTicket.seat;
            document.getElementById('eticket-unique-code').innerText = `CODE: #${activeTicket.id}-GOLD`;

            const modal = document.getElementById('eticket-viewer-modal');
            modal.classList.remove('hidden');
            addLog(`Displaying E-Ticket Pass for Ticket ID #${activeTicket.id}`);
        }

        function closeETicketView() {
            document.getElementById('eticket-viewer-modal').classList.add('hidden');
        }

        function openSendTicketsFlow(index) {
            if (typeof index !== 'number' || !bookedTickets[index]) return;
            
            ticketIndexToSend = index;
            const targetTicket = bookedTickets[index];

            document.getElementById('my-tickets-list').classList.add('hidden');
            const sendFlow = document.getElementById('ticket-send-flow');
            sendFlow.classList.remove('hidden');

            document.getElementById('flow-step-1').classList.remove('hidden');
            document.getElementById('flow-step-2').classList.add('hidden');
            document.getElementById('flow-step-3').classList.add('hidden');

            // Populate Step 1 dynamically with targeted ticket
            const step1Container = document.getElementById('flow-step-1-ticket-details');
            if (step1Container) {
                step1Container.innerHTML = `
                    <div class="flex items-center gap-3">
                        <!-- @license lucide-static v1.24.0 - ISC -->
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

                        <div>
                            <p class="text-xs font-bold text-white">${targetTicket.bandName}</p>
                            <p class="text-[8px] text-zinc-400">โซน ${targetTicket.zone} ที่นั่ง ${targetTicket.seat} (ตั๋วอ้างอิง: #${targetTicket.id})</p>
                        </div>
                    </div>
                    <input type="checkbox" id="check-ticket-send" checked class="w-4 h-4 rounded text-neon-pink bg-black border-neon-pink/30 focus:ring-neon-pink">
                `;
            }
            addLog(`Initiated transfer sequence for Ticket #${targetTicket.id} (Screen 1 equivalent).`);
        }

        function closeSendTicketsFlow() {
            document.getElementById('ticket-send-flow').classList.add('hidden');
            document.getElementById('my-tickets-list').classList.remove('hidden');
            ticketIndexToSend = null;
        }

        function proceedToSendStep2() {
            const chk = document.getElementById('check-ticket-send');
            if (chk && !chk.checked) {
                showCustomAlert("โปรดเลือกบัตร", "กรุณาคลิกเลือกถูกที่ตั๋วคอนเสิร์ตที่ต้องการโอนสิทธิ์");
                return;
            }
            document.getElementById('flow-step-1').classList.add('hidden');
            document.getElementById('flow-step-2').classList.remove('hidden');
            addLog("Transitioned to Transfer Form details (Screen 2 equivalent).");
        }

        function proceedToSendStep3() {
            const contactInput = document.getElementById('recipient-contact-input').value;
            if (!contactInput) {
                showCustomAlert("ข้อมูลขาดหาย", "โปรดระบุเบอร์มือถือหรืออีเมลของผู้รับตั๋ว");
                return;
            }

            document.getElementById('flow-step-2').classList.add('hidden');
            document.getElementById('flow-step-3').classList.remove('hidden');

            const currentTicket = bookedTickets[ticketIndexToSend];

            document.getElementById('confirm-send-band').innerText = currentTicket.bandName;
            document.getElementById('confirm-send-round').innerText = `${currentTicket.roundName}`;
            document.getElementById('confirm-send-zone').innerText = `ZONE ${currentTicket.zone} (${currentTicket.seat})`;
            document.getElementById('confirm-send-recipient').innerText = contactInput;

            addLog(`Dispatched verification payload for Ticket #${currentTicket.id} (Screen 3 equivalent).`);
        }

        function backToSendStep2() {
            document.getElementById('flow-step-3').classList.add('hidden');
            document.getElementById('flow-step-2').classList.remove('hidden');
        }

        function completeTicketTransfer() {
            if (ticketIndexToSend === null) return;
            const sentTicket = bookedTickets[ticketIndexToSend];

            // Remove the sent ticket from our booked collection
            bookedTickets.splice(ticketIndexToSend, 1);
            ticketIndexToSend = null;

            renderTicketsList();
            closeSendTicketsFlow();
            addLog(`Ticket #${sentTicket.id} successfully sent. Removed from wallet.`);

            // Simulated auto-receiver mock notification after 4 seconds
            setTimeout(() => {
                showTransferNotification(sentTicket.bandName);
            }, 4000);
        }

        function toggleNotification() {
            const toast = document.getElementById('toast-notification');
            if (toast.classList.contains('opacity-0')) {
                toast.classList.remove('opacity-0', '-translate-y-48', 'pointer-events-none');
                toast.classList.add('opacity-100', 'translate-y-0', 'pointer-events-auto');
                addLog("Opened incoming system notification list.");
            } else {
                toast.classList.add('opacity-0', '-translate-y-48', 'pointer-events-none');
                toast.classList.remove('opacity-100', 'translate-y-0', 'pointer-events-auto');
                addLog("Dismissed system notifications.");
            }
        }

        function showTransferNotification(customBandName) {
            const badge = document.getElementById('notif-badge');
            badge.classList.remove('hidden');

            const bandToReceive = customBandName || premiumBands[(currentBandIndex + 1) % 10].name;
            document.getElementById('received-concert-title').innerText = bandToReceive;

            const toast = document.getElementById('toast-notification');
            toast.classList.remove('opacity-0', '-translate-y-48', 'pointer-events-none');
            toast.classList.add('opacity-100', 'translate-y-0', 'pointer-events-auto');

            addLog(`Notification arrived: Incoming ticket transfer request detected.`);
        }

        function acceptIncomingTicket() {
            toggleNotification();
            document.getElementById('notif-badge').classList.add('hidden');

            const chosenReceivedName = document.getElementById('received-concert-title').innerText;
            const newTicket = {
                bandName: chosenReceivedName,
                zone: "VIP",
                seat: "A-12",
                price: 6500,
                round: 1,
                roundName: roundNames[1].label,
                roundDate: roundNames[1].date,
                venue: "IMPACT Arena Stadium",
                id: `TC-${Math.floor(Math.random() * 90000) + 10000}`
            };

            bookedTickets.push(newTicket);
            renderTicketsList();

            document.getElementById('nav-ticket-dot').classList.remove('hidden');

            switchTab('tickets');
            switchTicketSubTab('upcoming');
            addLog(`Successfully claimed incoming ticket payload for: ${chosenReceivedName}`);
        }

        function showCustomAlert(title, msg) {
            document.getElementById('custom-alert-title').innerText = title;
            document.getElementById('custom-alert-msg').innerText = msg;
            document.getElementById('custom-alert-modal').classList.remove('hidden');
        }

        function closeCustomAlert() {
            document.getElementById('custom-alert-modal').classList.add('hidden');
        }

        function closeSuccessModal() {
            document.getElementById('booking-success-modal').classList.add('hidden');
        }

        function viewTicketImmediately() {
            closeSuccessModal();
            switchTab('tickets');
            switchTicketSubTab('upcoming');
            openETicketView();
        }

        function triggerDemoReset() {
            bookedTickets = [];
            selectedSeats = [];
            ticketIndexToSend = null;
            userCoins = 100000;
            userCash = 1000;
            updateProfileUI();
            renderTicketsList();
            document.getElementById('notif-badge').classList.add('hidden');
            selectConcertRound(2);
            selectBand(0);
            switchTab('home');
            addLog("Simulation engine reset successfully. Memory cleared.");
        }

        function addLog(text) {
            const timeStr = new Date().toLocaleTimeString();
            const logBox = document.getElementById('console-logs');
            if (logBox) {
                const entry = document.createElement('div');
                entry.innerHTML = `<span class="text-zinc-500">[${timeStr}]</span> ${text}`;
                logBox.appendChild(entry);
                logBox.scrollTop = logBox.scrollHeight;
            }
        }
    </script>
</body>
</html>