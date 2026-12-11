<!DOCTYPE html>
<html lang="th" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftType — ทดสอบความเร็วในการพิมพ์</title>
    
    <!-- Google Fonts: Prompt (Thai/UI) & JetBrains Mono (Numbers/English) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Prompt', 'sans-serif'],
                        mono: ['JetBrains Mono', 'Prompt', 'monospace'],
                    },
                    colors: {
                        darkbg: '#181a1f',
                        darkcard: '#21252b',
                        darkborder: '#2c313c',
                        accent: {
                            DEFAULT: '#f59e0b', // Amber-500
                            hover: '#d97706',
                            light: '#fbbf24',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Smooth transitions for theme switching */
        body {
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        /* Custom Caret Animation */
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }
        .caret-blink {
            animation: blink 1s infinite;
        }
        #caret {
            transition: left 0.08s ease-out, top 0.08s ease-out;
            pointer-events: none;
        }

        /* Typing Area Character Styles */
        .char {
            transition: color 0.08s ease;
        }
        .char-untyped {
            color: #6b7280; /* gray-500 */
        }
        .dark .char-untyped {
            color: #5c6370;
        }
        .char-correct {
            color: #10b981; /* emerald-500 */
        }
        .dark .char-correct {
            color: #e5e7eb; /* gray-200 */
        }
        .char-incorrect {
            color: #ef4444; /* red-500 */
            background-color: rgba(239, 68, 68, 0.16);
            border-radius: 3px;
        }
        .dark .char-incorrect {
            color: #f87171; /* red-400 */
            background-color: rgba(248, 113, 113, 0.18);
        }

        /* Hide scrollbars cleanly */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 dark:bg-darkbg dark:text-slate-200 min-h-screen flex flex-col font-sans selection:bg-accent/30">

    <!-- ==================== HEADER ==================== -->
    <header class="w-full max-w-5xl mx-auto px-4 sm:px-6 py-5 flex items-center justify-between">
        <!-- Logo -->
        <div class="flex items-center gap-3 select-none cursor-pointer" onclick="restartTest(true)">
            <div class="w-10 h-10 rounded-xl bg-accent/15 border border-accent/30 flex items-center justify-center text-accent shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="16" rx="2" ry="2"></rect>
                    <path d="M6 8h.001"></path><path d="M10 8h.001"></path><path d="M14 8h.001"></path><path d="M18 8h.001"></path>
                    <path d="M8 12h.001"></path><path d="M12 12h.001"></path><path d="M16 12h.001"></path>
                    <path d="M7 16h10"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white leading-none">SwiftType</h1>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">ทดสอบความเร็วการพิมพ์</p>
            </div>
        </div>

        <!-- Right Controls: Best Score, Sound Toggle, Theme Toggle -->
        <div class="flex items-center gap-2 sm:gap-3">
            <!-- Best WPM Badge -->
            <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white dark:bg-darkcard border border-slate-200 dark:border-darkborder text-xs font-medium shadow-sm">
                <span class="text-slate-400">สถิติสูงสุด (<span id="best-lang-label">TH</span>):</span>
                <span id="header-best-wpm" class="font-mono font-bold text-accent">0</span>
                <span class="text-slate-400">WPM</span>
            </div>

            <!-- Sound Toggle Button -->
            <button id="btn-sound" onclick="toggleSound()" title="เปิด/ปิดเสียงพิมพ์"
                class="p-2.5 rounded-xl bg-white dark:bg-darkcard border border-slate-200 dark:border-darkborder text-slate-600 dark:text-slate-300 hover:border-accent dark:hover:border-accent hover:text-accent transition-all shadow-sm">
                <!-- Volume On Icon -->
                <svg id="icon-sound-on" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                    <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                    <path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path>
                </svg>
                <!-- Volume Off Icon -->
                <svg id="icon-sound-off" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                    <line x1="23" y1="9" x2="17" y2="15"></line>
                    <line x1="17" y1="9" x2="23" y2="15"></line>
                </svg>
            </button>

            <!-- Theme Toggle Button -->
            <button id="btn-theme" onclick="toggleTheme()" title="สลับโหมดมืด/สว่าง"
                class="p-2.5 rounded-xl bg-white dark:bg-darkcard border border-slate-200 dark:border-darkborder text-slate-600 dark:text-slate-300 hover:border-accent dark:hover:border-accent hover:text-accent transition-all shadow-sm">
                <!-- Sun Icon (shown in dark mode) -->
                <svg id="icon-sun" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="5"></circle>
                    <line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                    <line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                </svg>
                <!-- Moon Icon (shown in light mode) -->
                <svg id="icon-moon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
            </button>
        </div>
    </header>

    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="flex-1 w-full max-w-5xl mx-auto px-4 sm:px-6 flex flex-col justify-center py-4 sm:py-8">

        <!-- ===== TYPING TEST VIEW ===== -->
        <section id="test-section" class="w-full flex flex-col gap-6 sm:gap-8">
            
            <!-- Configuration Bar (Monkeytype-inspired pill bar) -->
            <div class="w-full flex flex-wrap items-center justify-center gap-3 sm:gap-4 bg-white dark:bg-darkcard border border-slate-200 dark:border-darkborder p-2.5 sm:px-5 sm:py-2.5 rounded-2xl shadow-sm mx-auto max-w-3xl">
                
                <!-- Language Selector -->
                <div class="flex items-center gap-1 bg-slate-100 dark:bg-darkbg p-1 rounded-xl">
                    <button onclick="setLanguage('th')" id="lang-th" class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium transition-all">ไทย (TH)</button>
                    <button onclick="setLanguage('en')" id="lang-en" class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium transition-all">English (EN)</button>
                </div>

                <div class="hidden sm:block w-px h-6 bg-slate-200 dark:bg-darkborder"></div>

                <!-- Text Mode Selector -->
                <div class="flex items-center gap-1 bg-slate-100 dark:bg-darkbg p-1 rounded-xl">
                    <button onclick="setMode('words')" id="mode-words" class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium transition-all">คำทั่วไป</button>
                    <button onclick="setMode('sentences')" id="mode-sentences" class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium transition-all">ประโยค</button>
                </div>

                <div class="hidden sm:block w-px h-6 bg-slate-200 dark:bg-darkborder"></div>

                <!-- Time Selector -->
                <div class="flex items-center gap-1 bg-slate-100 dark:bg-darkbg p-1 rounded-xl font-mono">
                    <button onclick="setDuration(15)" id="time-15" class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium transition-all">15s</button>
                    <button onclick="setDuration(30)" id="time-30" class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium transition-all">30s</button>
                    <button onclick="setDuration(60)" id="time-60" class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium transition-all">60s</button>
                </div>
            </div>

            <!-- Live Stats Bar -->
            <div class="flex items-center justify-between max-w-4xl w-full mx-auto px-2">
                <div class="flex items-baseline gap-6 sm:gap-10">
                    <!-- Timer -->
                    <div class="flex flex-col">
                        <span class="text-xs uppercase tracking-wider text-slate-400 font-medium">เวลา (วินาที)</span>
                        <span id="live-timer" class="text-3xl sm:text-4xl font-mono font-bold text-accent">30</span>
                    </div>
                    <!-- Live WPM -->
                    <div class="flex flex-col">
                        <span class="text-xs uppercase tracking-wider text-slate-400 font-medium">ความเร็ว (WPM)</span>
                        <span id="live-wpm" class="text-3xl sm:text-4xl font-mono font-bold text-slate-800 dark:text-slate-100">0</span>
                    </div>
                    <!-- Live Accuracy -->
                    <div class="flex flex-col">
                        <span class="text-xs uppercase tracking-wider text-slate-400 font-medium">ความแม่นยำ</span>
                        <span id="live-acc" class="text-3xl sm:text-4xl font-mono font-bold text-slate-800 dark:text-slate-100">100%</span>
                    </div>
                </div>

                <!-- Mobile Best Score -->
                <div class="sm:hidden text-right">
                    <span class="text-[11px] text-slate-400 block">สูงสุด</span>
                    <span id="mobile-best-wpm" class="font-mono font-bold text-accent text-lg">0</span>
                </div>
            </div>

            <!-- Interactive Typing Area -->
            <div id="typing-box" onclick="focusInput()"
                class="relative w-full max-w-4xl mx-auto bg-white dark:bg-darkcard border-2 border-slate-200 dark:border-darkborder focus-within:border-accent/60 dark:focus-within:border-accent/60 rounded-2xl p-6 sm:p-8 shadow-sm cursor-text transition-colors overflow-hidden">
                
                <!-- Hidden Textarea for Seamless Thai & Mobile Input -->
                <textarea id="hidden-input" rows="1"
                    class="absolute inset-0 w-full h-full opacity-0 cursor-text resize-none z-10"
                    autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false"
                    aria-label="พื้นที่พิมพ์ทดสอบความเร็ว"></textarea>

                <!-- Unfocused Overlay Prompt -->
                <div id="focus-overlay" class="hidden absolute inset-0 z-20 bg-white/70 dark:bg-darkcard/80 backdrop-blur-[2px] flex items-center justify-center transition-opacity">
                    <div class="flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900/90 dark:bg-slate-100 text-white dark:text-slate-900 text-sm font-medium shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                        คลิกที่นี่หรือกดปุ่มใดก็ได้เพื่อเริ่มพิมพ์
                    </div>
                </div>

                <!-- Visible Viewport for Text (3-4 lines high) -->
                <div id="words-viewport" class="relative h-[132px] sm:h-[156px] overflow-hidden select-none">
                    <!-- Smooth Animated Caret -->
                    <div id="caret" class="absolute w-[2.5px] h-8 sm:h-9 bg-accent rounded-full caret-blink z-10" style="left: 0px; top: 4px;"></div>
                    
                    <!-- Rendered Text Container -->
                    <div id="words-display" class="text-2xl sm:text-[28px] leading-[44px] sm:leading-[52px] tracking-normal break-words transition-transform duration-150 ease-out">
                        <!-- Characters injected by JS -->
                    </div>
                </div>
            </div>

            <!-- Action Controls & Shortcut Hints -->
            <div class="flex flex-col items-center gap-4 mt-2">
                <button onclick="restartTest(true)"
                    class="group flex items-center gap-2.5 px-6 py-3 rounded-xl bg-slate-200/80 dark:bg-darkcard hover:bg-accent hover:text-white dark:hover:bg-accent dark:hover:text-slate-900 text-slate-700 dark:text-slate-300 font-medium transition-all shadow-sm active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 group-hover:rotate-180 transition-transform duration-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                        <path d="M3 3v5h5"></path>
                    </svg>
                    เริ่มใหม่
                </button>

                <div class="hidden sm:flex items-center gap-4 text-xs text-slate-400">
                    <span>กด <kbd class="px-1.5 py-0.5 rounded bg-slate-200 dark:bg-darkcard border border-slate-300 dark:border-darkborder font-mono text-[11px] text-slate-600 dark:text-slate-300">Esc</kbd> เพื่อเริ่มใหม่ทันที</span>
                    <span>หรือ <kbd class="px-1.5 py-0.5 rounded bg-slate-200 dark:bg-darkcard border border-slate-300 dark:border-darkborder font-mono text-[11px] text-slate-600 dark:text-slate-300">Tab</kbd> + <kbd class="px-1.5 py-0.5 rounded bg-slate-200 dark:bg-darkcard border border-slate-300 dark:border-darkborder font-mono text-[11px] text-slate-600 dark:text-slate-300">Enter</kbd></span>
                </div>
            </div>
        </section>

        <!-- ===== RESULTS DASHBOARD VIEW ===== -->
        <section id="results-section" class="hidden w-full max-w-4xl mx-auto flex flex-col gap-6 animate-fade-in">
            
            <!-- Top Summary Card -->
            <div class="bg-white dark:bg-darkcard border border-slate-200 dark:border-darkborder rounded-2xl p-6 sm:p-8 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-3">
                            สรุปผลการทดสอบ
                            <span id="new-record-badge" class="hidden px-3 py-1 rounded-full bg-accent/20 text-accent text-xs font-bold border border-accent/40 animate-bounce">
                                🏆 สถิติใหม่!
                            </span>
                        </h2>
                        <p id="result-meta" class="text-sm text-slate-500 dark:text-slate-400 mt-1">ภาษาไทย • คำทั่วไป • 30 วินาที</p>
                    </div>
                </div>

                <!-- Main Metrics + Chart Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                    
                    <!-- Hero Metrics (WPM & Accuracy) -->
                    <div class="lg:col-span-4 flex flex-row lg:flex-col justify-around lg:justify-center gap-6 bg-slate-50 dark:bg-darkbg p-5 rounded-2xl border border-slate-100 dark:border-darkborder">
                        <div>
                            <div class="text-sm text-slate-400 font-medium">ความเร็วสุทธิ (WPM)</div>
                            <div id="res-wpm" class="text-5xl sm:text-6xl font-mono font-bold text-accent mt-1">0</div>
                        </div>
                        <div>
                            <div class="text-sm text-slate-400 font-medium">ความแม่นยำ</div>
                            <div id="res-acc" class="text-4xl sm:text-5xl font-mono font-bold text-emerald-500 mt-1">0%</div>
                        </div>
                    </div>

                    <!-- WPM Over Time SVG Chart -->
                    <div class="lg:col-span-8 bg-slate-50 dark:bg-darkbg p-4 sm:p-5 rounded-2xl border border-slate-100 dark:border-darkborder">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-medium text-slate-400">กราฟความเร็ว (WPM) ตามช่วงเวลา</span>
                            <div class="flex items-center gap-3 text-xs">
                                <span class="flex items-center gap-1.5 text-slate-500 dark:text-slate-400">
                                    <span class="w-2.5 h-2.5 rounded-full bg-accent"></span> WPM สุทธิ
                                </span>
                                <span class="flex items-center gap-1.5 text-slate-500 dark:text-slate-400">
                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-400/60"></span> Raw WPM
                                </span>
                            </div>
                        </div>
                        <div id="chart-container" class="w-full h-44 sm:h-48">
                            <!-- Responsive SVG generated by JS -->
                        </div>
                    </div>
                </div>

                <!-- Detailed Stats Row -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6">
                    <div class="bg-slate-50 dark:bg-darkbg p-4 rounded-xl border border-slate-100 dark:border-darkborder">
                        <div class="text-xs text-slate-400">ความเร็วรวม (Raw)</div>
                        <div id="res-raw" class="text-2xl font-mono font-bold text-slate-800 dark:text-slate-100 mt-1">0</div>
                    </div>
                    <div class="bg-slate-50 dark:bg-darkbg p-4 rounded-xl border border-slate-100 dark:border-darkborder">
                        <div class="text-xs text-slate-400">ตัวอักษร (ถูก / ผิด)</div>
                        <div class="text-2xl font-mono font-bold mt-1">
                            <span id="res-correct" class="text-emerald-500">0</span>
                            <span class="text-slate-400 text-lg">/</span>
                            <span id="res-incorrect" class="text-red-500">0</span>
                        </div>
                    </div>
                    <div class="bg-slate-50 dark:bg-darkbg p-4 rounded-xl border border-slate-100 dark:border-darkborder">
                        <div class="text-xs text-slate-400">เวลาที่ใช้</div>
                        <div id="res-time" class="text-2xl font-mono font-bold text-slate-800 dark:text-slate-100 mt-1">30s</div>
                    </div>
                    <div class="bg-slate-50 dark:bg-darkbg p-4 rounded-xl border border-slate-100 dark:border-darkborder">
                        <div class="text-xs text-slate-400">สถิติสูงสุด (<span id="res-best-lang">TH</span>)</div>
                        <div id="res-best" class="text-2xl font-mono font-bold text-accent mt-1">0</div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center justify-center gap-4 mt-8">
                    <button onclick="restartTest(false)"
                        class="flex items-center gap-2 px-6 py-3 rounded-xl bg-accent hover:bg-accent-hover text-slate-900 font-semibold transition-all shadow-sm active:scale-95">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                            <path d="M3 3v5h5"></path>
                        </svg>
                        ลองอีกครั้ง (ชุดเดิม)
                    </button>
                    <button onclick="restartTest(true)"
                        class="flex items-center gap-2 px-6 py-3 rounded-xl bg-slate-200 dark:bg-darkbg hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-100 border border-slate-300 dark:border-darkborder font-medium transition-all active:scale-95">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="16 3 21 3 21 8"></polyline><line x1="4" y1="20" x2="21" y2="3"></line>
                            <polyline points="21 16 21 21 16 21"></polyline><line x1="15" y1="15" x2="21" y2="21"></line>
                            <line x1="4" y1="4" x2="9" y2="9"></line>
                        </svg>
                        เปลี่ยนชุดข้อความ
                    </button>
                </div>
            </div>
        </section>

    </main>

    <!-- ==================== FOOTER ==================== -->
    <footer class="w-full max-w-5xl mx-auto px-4 py-4 text-center text-xs text-slate-400">
        SwiftType — ฝึกพิมพ์สัมผัสภาษาไทยและภาษาอังกฤษ • รองรับทั้งคอมพิวเตอร์และมือถือ
    </footer>

    <!-- ==================== JAVASCRIPT LOGIC ==================== -->
    <script>
        /**
         * ==========================================
         * 1. DATASETS (Thai & English Words/Sentences)
         * ==========================================
         */
        const DATASETS = {
            th: {
                words: [
                    "การพัฒนา", "เทคโนโลยี", "ความเร็ว", "ประสิทธิภาพ", "การศึกษา", "ประสบการณ์", "ความคิดสร้างสรรค์",
                    "อนาคต", "ความสำเร็จ", "เป้าหมาย", "การทำงาน", "เวลา", "โอกาส", "ความพยายาม", "เรียนรู้",
                    "ประเทศไทย", "ธรรมชาติ", "วัฒนธรรม", "อาหารไทย", "ท่องเที่ยว", "ความสุข", "รอยยิ้ม", "มิตรภาพ",
                    "ครอบครัว", "สุขภาพ", "ออกกำลังกาย", "พักผ่อน", "หนังสือ", "ดนตรี", "ภาพยนตร์", "ศิลปะ",
                    "คอมพิวเตอร์", "อินเทอร์เน็ต", "โปรแกรม", "เว็บไซต์", "ข้อมูล", "ระบบ", "เครือข่าย", "ดิจิทัล",
                    "เศรษฐกิจ", "ธุรกิจ", "การลงทุน", "การตลาด", "บริการ", "ลูกค้า", "คุณภาพ", "มาตรฐาน",
                    "ความเข้าใจ", "การสื่อสาร", "ภาษา", "ตัวอักษร", "ประโยค", "เรื่องราว", "จินตนาการ", "แรงบันดาลใจ",
                    "ท้องฟ้า", "แสงแดด", "สายลม", "ภูเขา", "ทะเล", "แม่น้ำ", "ต้นไม้", "ดอกไม้", "ฤดูกาล",
                    "เช้าวันใหม่", "กาแฟ", "ความฝัน", "การเดินทาง", "แผนที่", "เข็มทิศ", "จุดหมาย", "ก้าวแรก",
                    "ความอดทน", "วินัย", "สมาธิ", "สติ", "ปัญญา", "เหตุผล", "คำตอบ", "คำถาม", "ทางเลือก"
                ],
                sentences: [
                    "การฝึกฝนอย่างสม่ำเสมอคือหัวใจสำคัญของการพัฒนาทักษะการพิมพ์ให้รวดเร็วและแม่นยำมากยิ่งขึ้น",
                    "เทคโนโลยีในยุคปัจจุบันเปลี่ยนแปลงไปอย่างรวดเร็ว เราจึงควรเปิดใจเรียนรู้สิ่งใหม่อยู่เสมอ",
                    "ความสำเร็จไม่ได้เกิดขึ้นในชั่วข้ามคืน แต่เกิดจากความพยายามเล็กๆ ที่สะสมไว้ในทุกๆ วัน",
                    "การจัดการเวลาที่ดีช่วยให้เรามีพื้นที่สำหรับการพักผ่อนและทำในสิ่งที่รักได้อย่างมีความสุข",
                    "ภาษาไทยเป็นภาษาที่มีเอกลักษณ์และงดงาม มีทั้งพยัญชนะ สระ และวรรณยุกต์ที่ถ่ายทอดอารมณ์ได้อย่างลึกซึ้ง",
                    "แสงแดดอ่อนๆ ในยามเช้าพร้อมกับกลิ่นกาแฟหอมกรุ่น ช่วยเติมพลังให้พร้อมเริ่มต้นวันใหม่ได้อย่างสดใส",
                    "การอ่านหนังสือเปรียบเสมือนการออกเดินทางไปยังโลกกว้างโดยไม่ต้องก้าวเท้าออกจากบ้าน",
                    "เมื่อเราตั้งใจและมีสมาธิกับสิ่งที่อยู่ตรงหน้า งานที่ดูยากก็จะค่อยๆ คลี่คลายและสำเร็จลงได้ในที่สุด",
                    "มิตรภาพที่ดีคือของขวัญล้ำค่าที่คอยเป็นกำลังใจให้เราในวันที่เหนื่อยล้าและท้อแท้",
                    "การออกแบบที่ดีไม่ใช่แค่เรื่องของความสวยงาม แต่ต้องคำนึงถึงความสะดวกสบายในการใช้งานจริงด้วย"
                ]
            },
            en: {
                words: [
                    "the", "be", "to", "of", "and", "a", "in", "that", "have", "it", "for", "not", "on", "with",
                    "as", "you", "do", "at", "this", "but", "by", "from", "they", "we", "say", "her", "she",
                    "or", "an", "will", "my", "one", "all", "would", "there", "their", "what", "so", "up", "out",
                    "if", "about", "who", "get", "which", "go", "me", "when", "make", "can", "like", "time", "no",
                    "just", "know", "take", "people", "into", "year", "your", "good", "some", "could", "them",
                    "see", "other", "than", "then", "now", "look", "only", "come", "its", "over", "think", "also",
                    "back", "after", "use", "two", "how", "our", "work", "first", "well", "way", "even", "new",
                    "want", "because", "any", "these", "give", "day", "most", "us", "design", "code", "speed",
                    "focus", "create", "modern", "simple", "future", "system", "screen", "keyboard", "typing", "flow"
                ],
                sentences: [
                    "The quick brown fox jumps over the lazy dog while practicing smooth and accurate typing.",
                    "Consistency is the key to mastering any new skill, especially when building muscle memory on a keyboard.",
                    "Good design is as little design as possible, focusing on clarity, simplicity, and effortless usability.",
                    "Technology evolves every single day, opening new doors for creativity and global collaboration.",
                    "Taking a short break to breathe and clear your mind can dramatically improve your focus and productivity.",
                    "Every expert was once a beginner who refused to give up when the journey became challenging.",
                    "Clean code reads like well-written prose and makes future improvements a joy rather than a chore.",
                    "Morning light streaming through the window brings a quiet sense of calm before the busy day begins."
                ]
            }
        };

        /**
         * ==========================================
         * 2. APPLICATION STATE
         * ==========================================
         */
        const state = {
            lang: 'th',          // 'th' | 'en'
            mode: 'words',       // 'words' | 'sentences'
            duration: 30,        // 15 | 30 | 60
            timeLeft: 30,
            isRunning: false,
            isFinished: false,
            soundEnabled: true,
            targetText: '',
            typedText: '',
            timerId: null,
            startTime: null,
            wpmHistory: [],      // [{ sec, wpm, raw }]
            tabPressed: false
        };

        // DOM Elements
        const els = {
            testSection: document.getElementById('test-section'),
            resultsSection: document.getElementById('results-section'),
            hiddenInput: document.getElementById('hidden-input'),
            wordsDisplay: document.getElementById('words-display'),
            wordsViewport: document.getElementById('words-viewport'),
            caret: document.getElementById('caret'),
            focusOverlay: document.getElementById('focus-overlay'),
            liveTimer: document.getElementById('live-timer'),
            liveWpm: document.getElementById('live-wpm'),
            liveAcc: document.getElementById('live-acc'),
            headerBestWpm: document.getElementById('header-best-wpm'),
            mobileBestWpm: document.getElementById('mobile-best-wpm'),
            bestLangLabel: document.getElementById('best-lang-label'),
            // Results
            resWpm: document.getElementById('res-wpm'),
            resAcc: document.getElementById('res-acc'),
            resRaw: document.getElementById('res-raw'),
            resCorrect: document.getElementById('res-correct'),
            resIncorrect: document.getElementById('res-incorrect'),
            resTime: document.getElementById('res-time'),
            resBest: document.getElementById('res-best'),
            resBestLang: document.getElementById('res-best-lang'),
            resultMeta: document.getElementById('result-meta'),
            newRecordBadge: document.getElementById('new-record-badge'),
            chartContainer: document.getElementById('chart-container')
        };

        /**
         * ==========================================
         * 3. WEB AUDIO API (Subtle Mechanical Click)
         * ==========================================
         */
        let audioCtx = null;

        function playKeySound(isError = false) {
            if (!state.soundEnabled) return;
            try {
                if (!audioCtx) {
                    const AudioContext = window.AudioContext || window.webkitAudioContext;
                    audioCtx = new AudioContext();
                }
                if (audioCtx.state === 'suspended') {
                    audioCtx.resume();
                }

                const now = audioCtx.currentTime;
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();

                // Subtle soft mechanical switch sound
                osc.type = isError ? 'sawtooth' : 'triangle';
                osc.frequency.setValueAtTime(isError ? 150 : 520, now);
                osc.frequency.exponentialRampToValueAtTime(isError ? 90 : 140, now + 0.03);

                gain.gain.setValueAtTime(isError ? 0.06 : 0.05, now);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 0.035);

                osc.connect(gain);
                gain.connect(audioCtx.destination);

                osc.start(now);
                osc.stop(now + 0.04);
            } catch (e) {
                // Ignore audio errors if blocked by browser policy
            }
        }

        function toggleSound() {
            state.soundEnabled = !state.soundEnabled;
            document.getElementById('icon-sound-on').classList.toggle('hidden', !state.soundEnabled);
            document.getElementById('icon-sound-off').classList.toggle('hidden', state.soundEnabled);
            if (state.soundEnabled) playKeySound(false);
            focusInput();
        }

        /**
         * ==========================================
         * 4. THEME MANAGEMENT (Dark / Light)
         * ==========================================
         */
        function toggleTheme() {
            const html = document.documentElement;
            const isDark = html.classList.toggle('dark');
            localStorage.setItem('typeflow_theme', isDark ? 'dark' : 'light');
            updateThemeIcons(isDark);
        }

        function updateThemeIcons(isDark) {
            document.getElementById('icon-sun').classList.toggle('hidden', !isDark);
            document.getElementById('icon-moon').classList.toggle('hidden', isDark);
        }

        function initTheme() {
            const saved = localStorage.getItem('typeflow_theme');
            const isDark = saved ? saved === 'dark' : true; // Default to Dark Mode
            document.documentElement.classList.toggle('dark', isDark);
            updateThemeIcons(isDark);
        }

        /**
         * ==========================================
         * 5. CONFIGURATION & TEXT GENERATION
         * ==========================================
         */
        function updateConfigButtons() {
            const activeClass = ['bg-accent', 'text-slate-900', 'font-semibold', 'shadow-sm'];
            const inactiveClass = ['text-slate-500', 'dark:text-slate-400', 'hover:text-slate-800', 'dark:hover:text-slate-200'];

            const setBtnState = (id, isActive) => {
                const btn = document.getElementById(id);
                btn.classList.remove(...activeClass, ...inactiveClass);
                btn.classList.add(...(isActive ? activeClass : inactiveClass));
            };

            setBtnState('lang-th', state.lang === 'th');
            setBtnState('lang-en', state.lang === 'en');
            setBtnState('mode-words', state.mode === 'words');
            setBtnState('mode-sentences', state.mode === 'sentences');
            setBtnState('time-15', state.duration === 15);
            setBtnState('time-30', state.duration === 30);
            setBtnState('time-60', state.duration === 60);

            // Font family adjustment: JetBrains Mono for EN, Prompt for TH
            if (state.lang === 'en') {
                els.wordsDisplay.classList.add('font-mono');
                els.wordsDisplay.classList.remove('font-sans');
            } else {
                els.wordsDisplay.classList.add('font-sans');
                els.wordsDisplay.classList.remove('font-mono');
            }

            updateBestScoreDisplay();
        }

        function setLanguage(lang) {
            if (state.lang === lang) return;
            state.lang = lang;
            updateConfigButtons();
            restartTest(true);
        }

        function setMode(mode) {
            if (state.mode === mode) return;
            state.mode = mode;
            updateConfigButtons();
            restartTest(true);
        }

        function setDuration(sec) {
            if (state.duration === sec) return;
            state.duration = sec;
            updateConfigButtons();
            restartTest(false);
        }

        function generateText() {
            const pool = DATASETS[state.lang][state.mode];
            const result = [];

            if (state.mode === 'words') {
                // Generate enough words for even fast 60s typists
                const count = state.duration === 60 ? 110 : 75;
                for (let i = 0; i < count; i++) {
                    const rand = pool[Math.floor(Math.random() * pool.length)];
                    result.push(rand);
                }
                return result.join(' ');
            } else {
                // Shuffle sentences and join them
                const shuffled = [...pool].sort(() => Math.random() - 0.5);
                return shuffled.join(' ');
            }
        }

        function renderText() {
            els.wordsDisplay.innerHTML = '';
            els.wordsDisplay.style.transform = 'translateY(0px)';

            // Render each character as an inline span so Thai combining marks stay attached properly
            const fragment = document.createDocumentFragment();
            for (let i = 0; i < state.targetText.length; i++) {
                const span = document.createElement('span');
                span.textContent = state.targetText[i];
                span.className = 'char char-untyped';
                fragment.appendChild(span);
            }
            els.wordsDisplay.appendChild(fragment);

            // Position caret at the first character
            requestAnimationFrame(() => updateCaretPosition(0));
        }

        /**
         * ==========================================
         * 6. TYPING ENGINE & CARET POSITIONING
         * ==========================================
         */
        function focusInput() {
            if (state.isFinished) return;
            els.hiddenInput.focus();
            els.focusOverlay.classList.add('hidden');
        }

        function updateCaretPosition(index) {
            const spans = els.wordsDisplay.children;
            if (!spans.length) return;

            const viewportRect = els.wordsViewport.getBoundingClientRect();
            const displayRect = els.wordsDisplay.getBoundingClientRect();

            let targetSpan = spans[Math.min(index, spans.length - 1)];
            let rect = targetSpan.getBoundingClientRect();

            // Handle zero-width Thai combining marks (สระบน-ล่าง / วรรณยุกต์)
            // If current char has 0 width, anchor caret to the right edge of the previous visible char
            let leftPos, topPos;
            if (index >= spans.length) {
                leftPos = rect.right - displayRect.left;
                topPos = rect.top - displayRect.top;
            } else if (rect.width === 0 && index > 0) {
                let prevIdx = index - 1;
                while (prevIdx > 0 && spans[prevIdx].getBoundingClientRect().width === 0) {
                    prevIdx--;
                }
                const prevRect = spans[prevIdx].getBoundingClientRect();
                leftPos = prevRect.right - displayRect.left;
                topPos = prevRect.top - displayRect.top;
            } else {
                leftPos = rect.left - displayRect.left;
                topPos = rect.top - displayRect.top;
            }

            // Smooth vertical scrolling when user moves past the first line
            const lineHeight = window.innerWidth >= 640 ? 52 : 44;
            const currentLine = Math.floor(topPos / lineHeight);
            const scrollLines = Math.max(0, currentLine - 1);
            const translateY = scrollLines * lineHeight;

            els.wordsDisplay.style.transform = `translateY(-${translateY}px)`;

            // Position caret inside viewport
            els.caret.style.left = `${Math.max(0, leftPos)}px`;
            els.caret.style.top = `${topPos - translateY + 6}px`;
        }

        function calculateStats() {
            let correct = 0;
            let incorrect = 0;
            const typedLen = state.typedText.length;

            for (let i = 0; i < typedLen; i++) {
                if (state.typedText[i] === state.targetText[i]) {
                    correct++;
                } else {
                    incorrect++;
                }
            }

            const elapsedSeconds = state.startTime ? Math.max((Date.now() - state.startTime) / 1000, 0.5) : 0;
            const elapsedMinutes = elapsedSeconds / 60;

            // Standard WPM formula: (characters / 5) / minutes
            const wpm = elapsedMinutes > 0 ? Math.max(0, Math.round((correct / 5) / elapsedMinutes)) : 0;
            const rawWpm = elapsedMinutes > 0 ? Math.max(0, Math.round((typedLen / 5) / elapsedMinutes)) : 0;
            const accuracy = typedLen > 0 ? Math.round((correct / typedLen) * 100) : 100;

            return { correct, incorrect, wpm, rawWpm, accuracy };
        }

        function handleInput() {
            if (state.isFinished) return;

            const prevLen = state.typedText.length;
            let val = els.hiddenInput.value;

            // Prevent typing beyond target text
            if (val.length > state.targetText.length) {
                val = val.slice(0, state.targetText.length);
                els.hiddenInput.value = val;
            }

            state.typedText = val;

            // Start timer automatically on first character
            if (!state.isRunning && val.length > 0) {
                startTimer();
            }

            // Play subtle sound on new character typed
            if (val.length > prevLen) {
                const lastIdx = val.length - 1;
                const isErr = val[lastIdx] !== state.targetText[lastIdx];
                playKeySound(isErr);
            }

            // Update character colors in real-time
            const spans = els.wordsDisplay.children;
            for (let i = 0; i < spans.length; i++) {
                const span = spans[i];
                if (i < val.length) {
                    if (val[i] === state.targetText[i]) {
                        span.className = 'char char-correct';
                    } else {
                        span.className = 'char char-incorrect';
                    }
                } else {
                    span.className = 'char char-untyped';
                }
            }

            // Pause caret blink while actively typing
            els.caret.classList.remove('caret-blink');
            updateCaretPosition(val.length);

            // Update live stats
            const stats = calculateStats();
            els.liveWpm.textContent = stats.wpm;
            els.liveAcc.textContent = `${stats.accuracy}%`;

            // Finish early if user completes the entire text
            if (val.length === state.targetText.length) {
                finishTest();
            }
        }

        /**
         * ==========================================
         * 7. TIMER & TEST LIFECYCLE
         * ==========================================
         */
        function startTimer() {
            state.isRunning = true;
            state.startTime = Date.now();
            state.wpmHistory = [];

            let secondsPassed = 0;
            state.timerId = setInterval(() => {
                secondsPassed++;
                state.timeLeft = Math.max(0, state.duration - secondsPassed);
                els.liveTimer.textContent = state.timeLeft;

                const stats = calculateStats();
                els.liveWpm.textContent = stats.wpm;
                els.liveAcc.textContent = `${stats.accuracy}%`;

                state.wpmHistory.push({
                    sec: secondsPassed,
                    wpm: stats.wpm,
                    raw: stats.rawWpm
                });

                if (state.timeLeft <= 0) {
                    finishTest();
                }
            }, 1000);
        }

        function finishTest() {
            clearInterval(state.timerId);
            state.isRunning = false;
            state.isFinished = true;
            els.hiddenInput.blur();

            const stats = calculateStats();
            const usedTime = state.duration - state.timeLeft;

            // Ensure at least 2 points for the chart
            if (state.wpmHistory.length === 0) {
                state.wpmHistory.push({ sec: 1, wpm: stats.wpm, raw: stats.rawWpm });
            }

            // Check & Save Best WPM in localStorage
            const storageKey = `typeflow_best_${state.lang}`;
            const prevBest = parseInt(localStorage.getItem(storageKey) || '0', 10);
            let isNewRecord = false;
            let currentBest = prevBest;

            if (stats.wpm > prevBest && stats.wpm > 0) {
                localStorage.setItem(storageKey, stats.wpm.toString());
                currentBest = stats.wpm;
                isNewRecord = true;
            }

            // Populate Results Dashboard
            els.resWpm.textContent = stats.wpm;
            els.resAcc.textContent = `${stats.accuracy}%`;
            els.resRaw.textContent = stats.rawWpm;
            els.resCorrect.textContent = stats.correct;
            els.resIncorrect.textContent = stats.incorrect;
            els.resTime.textContent = `${usedTime || state.duration}s`;
            els.resBest.textContent = currentBest;
            els.resBestLang.textContent = state.lang.toUpperCase();

            const langName = state.lang === 'th' ? 'ภาษาไทย' : 'English';
            const modeName = state.mode === 'words' ? 'คำทั่วไป' : 'ประโยค';
            els.resultMeta.textContent = `${langName} • ${modeName} • ${state.duration} วินาที`;

            els.newRecordBadge.classList.toggle('hidden', !isNewRecord);
            updateBestScoreDisplay();

            // Render SVG Chart
            renderChart(state.wpmHistory);

            // Switch views
            els.testSection.classList.add('hidden');
            els.resultsSection.classList.remove('hidden');
        }

        function restartTest(generateNewText = true) {
            clearInterval(state.timerId);
            state.isRunning = false;
            state.isFinished = false;
            state.timeLeft = state.duration;
            state.typedText = '';
            state.startTime = null;
            state.wpmHistory = [];

            els.hiddenInput.value = '';
            els.liveTimer.textContent = state.duration;
            els.liveWpm.textContent = '0';
            els.liveAcc.textContent = '100%';
            els.caret.classList.add('caret-blink');

            if (generateNewText || !state.targetText) {
                state.targetText = generateText();
            }

            // Switch back to test view
            els.resultsSection.classList.add('hidden');
            els.testSection.classList.remove('hidden');

            renderText();
            focusInput();
        }

        function updateBestScoreDisplay() {
            const storageKey = `typeflow_best_${state.lang}`;
            const best = parseInt(localStorage.getItem(storageKey) || '0', 10);
            els.headerBestWpm.textContent = best;
            els.mobileBestWpm.textContent = best;
            els.bestLangLabel.textContent = state.lang.toUpperCase();
        }

        /**
         * ==========================================
         * 8. RESPONSIVE SVG LINE CHART
         * ==========================================
         */
        function renderChart(history) {
            const width = 600;
            const height = 180;
            const pad = { top: 16, right: 16, bottom: 26, left: 36 };
            const innerW = width - pad.left - pad.right;
            const innerH = height - pad.top - pad.bottom;

            const data = history.length === 1
                ? [{ sec: 0, wpm: 0, raw: 0 }, history[0]]
                : history;

            const maxVal = Math.max(20, ...data.map(d => Math.max(d.wpm, d.raw)));
            const yMax = Math.ceil(maxVal / 10) * 10;

            const getX = (i) => pad.left + (i / (data.length - 1)) * innerW;
            const getY = (val) => pad.top + innerH - (val / yMax) * innerH;

            const wpmPoints = data.map((d, i) => `${getX(i).toFixed(1)},${getY(d.wpm).toFixed(1)}`).join(' ');
            const rawPoints = data.map((d, i) => `${getX(i).toFixed(1)},${getY(d.raw).toFixed(1)}`).join(' ');

            // Area fill path under WPM line
            const areaPath = `M ${getX(0).toFixed(1)},${pad.top + innerH} L ${wpmPoints.split(' ').join(' L ')} L ${getX(data.length - 1).toFixed(1)},${pad.top + innerH} Z`;

            // Horizontal grid lines (3 levels)
            const gridLevels = [0, 0.5, 1];
            const gridLines = gridLevels.map(ratio => {
                const val = Math.round(yMax * ratio);
                const y = getY(val);
                return `
                    <line x1="${pad.left}" y1="${y}" x2="${width - pad.right}" y2="${y}" stroke="currentColor" stroke-opacity="0.12" stroke-dasharray="4 4" />
                    <text x="${pad.left - 8}" y="${y + 4}" text-anchor="end" font-size="11" fill="currentColor" opacity="0.5" font-family="JetBrains Mono">${val}</text>
                `;
            }).join('');

            // X-axis labels (start, middle, end)
            const xIndices = [0, Math.floor((data.length - 1) / 2), data.length - 1];
            const xLabels = [...new Set(xIndices)].map(idx => {
                const x = getX(idx);
                return `<text x="${x}" y="${height - 6}" text-anchor="middle" font-size="11" fill="currentColor" opacity="0.5" font-family="JetBrains Mono">${data[idx].sec}s</text>`;
            }).join('');

            // Dots on WPM line
            const dots = data.map((d, i) => {
                if (data.length > 20 && i % 2 !== 0 && i !== data.length - 1) return '';
                return `<circle cx="${getX(i).toFixed(1)}" cy="${getY(d.wpm).toFixed(1)}" r="3" fill="#f59e0b" />`;
            }).join('');

            els.chartContainer.innerHTML = `
                <svg viewBox="0 0 ${width} ${height}" class="w-full h-full text-slate-600 dark:text-slate-300 overflow-visible">
                    <defs>
                        <linearGradient id="wpmGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.28" />
                            <stop offset="100%" stop-color="#f59e0b" stop-opacity="0.0" />
                        </linearGradient>
                    </defs>
                    ${gridLines}
                    ${xLabels}
                    <path d="${areaPath}" fill="url(#wpmGrad)" />
                    <polyline fill="none" stroke="currentColor" stroke-opacity="0.35" stroke-width="2" stroke-dasharray="4 3" points="${rawPoints}" />
                    <polyline fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" points="${wpmPoints}" />
                    ${dots}
                </svg>
            `;
        }

        /**
         * ==========================================
         * 9. EVENT LISTENERS & SHORTCUTS
         * ==========================================
         */
        els.hiddenInput.addEventListener('input', handleInput);

        els.hiddenInput.addEventListener('blur', () => {
            if (!state.isFinished) {
                els.focusOverlay.classList.remove('hidden');
            }
        });

        els.hiddenInput.addEventListener('focus', () => {
            els.focusOverlay.classList.add('hidden');
        });

        // Keyboard shortcuts: Esc OR Tab + Enter to restart immediately
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                e.preventDefault();
                restartTest(true);
                return;
            }
            if (e.key === 'Tab') {
                e.preventDefault();
                state.tabPressed = true;
                return;
            }
            if (e.key === 'Enter' && state.tabPressed) {
                e.preventDefault();
                state.tabPressed = false;
                restartTest(true);
                return;
            }
            state.tabPressed = false;

            // Auto-focus input if user starts typing while unfocused
            if (!state.isFinished && document.activeElement !== els.hiddenInput && !e.ctrlKey && !e.metaKey && !e.altKey && e.key.length === 1) {
                focusInput();
            }
        });

        // Reposition caret smoothly on window resize
        window.addEventListener('resize', () => {
            if (!state.isFinished) {
                updateCaretPosition(state.typedText.length);
            }
        });

        /**
         * ==========================================
         * 10. INITIALIZATION
         * ==========================================
         */
        window.onload = () => {
            initTheme();
            updateConfigButtons();
            restartTest(true);
        };
    </script>
</body>
</html>