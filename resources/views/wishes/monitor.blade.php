<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Guest Bento Monitor - AI Smart Reply & Hold 10s</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght=0,600;1,400&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #000000;
            background-image: radial-gradient(circle at 50% -20%, #17153b 0%, #000000 75%);
        }
        
        /* Bento Grid Semata-mata Diam (Strict Stay) */
        .bento-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); 
            grid-auto-rows: 130px; 
            grid-gap: 16px; 
        }
        .bento-item { transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1); opacity: 1; }
        .bento-item:nth-child(6n+1) { grid-column: span 2; grid-row: span 2; }
        .bento-item:nth-child(6n+5) { grid-row: span 2; }

        /* Transisi Masuk Elemen Baru iOS Smooth Style */
        .ios-entrance {
            animation: iosEntrance 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes iosEntrance {
            0% { transform: translateY(-20px); opacity: 0; filter: blur(8px); }
            100% { transform: translateY(0); opacity: 1; filter: blur(0); }
        }

        /* Laser Scan AI Khusus Foto Terbaru */
        .ai-scan-active::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, transparent, #a855f7, #6366f1, #a855f7, transparent);
            box-shadow: 0 0 12px #6366f1, 0 0 4px #a855f7;
            animation: aiScan 2.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
            z-index: 30;
        }
        @keyframes aiScan {
            0% { top: 0%; opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }

        .ios-gold-card {
            background: rgba(251, 191, 36, 0.04) !important;
            border: 1px solid rgba(251, 191, 36, 0.25) !important;
        }

        .ios-scroll::-webkit-scrollbar { width: 0px; }
    </style>
</head>
<body class="min-h-screen text-white flex items-center justify-center p-8 overflow-hidden relative">

    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[350px] bg-indigo-500/5 rounded-full blur-[140px] pointer-events-none"></div>

    <div class="w-full max-w-7xl mx-auto grid grid-cols-12 gap-8 items-center relative z-10">
        
        <div class="col-span-7 h-[86vh] flex flex-col">
            <div class="mb-6 flex justify-between items-end border-b border-white/5 pb-4">
                <div>
                    <h1 class="text-4xl font-semibold tracking-tight text-white">Captured Moments</h1>
                    <p class="text-gray-400 text-xs tracking-wide mt-1">Digital Guest Book Gallery</p>
                </div>
                <div class="text-right">
                    <div id="live-date" class="text-xs font-medium text-indigo-300 tracking-wide">Memuat Hari...</div>
                    <div id="live-clock" class="text-[11px] text-gray-500 font-mono mt-0.5 tracking-wider">00:00:00</div>
                </div>
            </div>
            
            <div class="flex-1 bg-white/[0.01] backdrop-blur-3xl rounded-3xl border border-white/5 p-5 overflow-y-auto ios-scroll shadow-2xl">
                <div id="photo-cluster-container" class="bento-grid"></div>
            </div>
        </div>

        <div class="col-span-5 h-[86vh] flex flex-col pl-4">
            
           <!-- Ganti bagian Sidebar (setelah <div class="col-span-5 h-[86vh] flex flex-col pl-4">) dengan blok ini -->

<div class="col-span-5 h-[86vh] flex flex-col pl-4">
    
    <!-- AI Status & Counter Section -->
    <div class="mb-4 grid grid-cols-2 gap-3">
        <div class="bg-zinc-900/50 border border-white/5 rounded-2xl p-3 backdrop-blur-md">
            <div class="text-[9px] uppercase font-bold text-gray-400 tracking-wider">AI Telemetry</div>
            <div id="ai-status-text" class="text-[10px] text-indigo-300 font-mono mt-0.5 truncate">CORE: READY</div>
            <div class="w-full bg-zinc-800 h-1 rounded-full mt-2 overflow-hidden">
                <div id="ai-status-bar" class="w-full bg-indigo-500 h-full transition-all duration-700"></div>
            </div>
        </div>
        
    </div>

    <!-- Feed Section -->
    <div class="flex-1 flex flex-col bg-white/[0.01] backdrop-blur-3xl rounded-3xl border border-white/5 p-4 shadow-2xl overflow-hidden">
        <div class="text-xs font-semibold text-gray-400 tracking-wider mb-4 flex items-center justify-between px-1 border-b border-white/5 pb-2">
            <span>GUEST WISHES FEED</span>
            <span class="text-[9px] text-emerald-400 font-mono bg-emerald-500/10 px-2 py-0.5 rounded-md border border-emerald-500/20">LIVE</span>
        </div>
        
        <div id="comments-container" class="flex-1 overflow-y-auto space-y-3 pr-1 ios-scroll transition-all duration-300"></div>

        <!-- Call to Action -->
        <div class="mt-4 pt-4 border-t border-white/5 text-center">
            <p class="text-[10px] text-gray-500 uppercase tracking-widest font-semibold mb-2">Be part of our story</p>
            <div class="bg-white/5 rounded-xl py-2 px-3 flex items-center justify-center gap-3 border border-white/10">
                <span class="text-lg">📱</span>
                <span class="text-[10px] text-gray-300 leading-tight">Scan the QR code on your table<br>to share your wishes & photos!</span>
            </div>
        </div>
    </div>
</div>
                  
            </div>

            <div class="flex-1 flex flex-col bg-white/[0.01] backdrop-blur-3xl rounded-3xl border border-white/5 p-4 shadow-2xl overflow-hidden">
                <div class="text-xs font-semibold text-gray-400 tracking-wider mb-4 flex items-center justify-between px-1 border-b border-white/5 pb-2">
                    <span>GUEST WISHES FEED</span>
                    <span class="text-[9px] text-emerald-400 font-mono bg-emerald-500/10 px-2 py-0.5 rounded-md border border-emerald-500/20">LIVE ACTIVE</span>
                </div>
                
                <div id="comments-container" class="flex-1 overflow-y-auto space-y-3 pr-1 ios-scroll transition-all duration-300"></div>
            </div>
        </div>
    </div>

    <div id="breaking-news-overlay" class="fixed inset-0 bg-black/75 backdrop-blur-xl hidden items-center justify-center z-50 opacity-0 transition-opacity duration-500">
        <div class="bg-zinc-950/95 border border-white/10 rounded-3xl p-6 max-w-sm w-full text-center shadow-2xl ios-entrance relative overflow-hidden">
            
            <div class="absolute top-0 left-0 h-[3px] bg-gradient-to-r from-purple-500 to-indigo-500 transition-all linear duration-[10000ms]" id="popup-timer-bar" style="width: 100%;"></div>

            <div class="text-[11px] font-bold text-indigo-400 tracking-widest uppercase mb-4 flex items-center justify-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-indigo-400 animate-pulse"></span>
                <span>✨ New Story Spotlight ✨</span>
            </div>
            
            <div class="w-52 h-52 mx-auto rounded-2xl overflow-hidden bg-black/50 border border-white/10 shadow-xl mb-3 flex items-center justify-center relative ai-scan-active">
                <img id="popup-photo" src="" class="w-full h-full object-contain z-10" alt="Tamu">
            </div>

            <span id="popup-ai-badge" class="inline-block text-[9px] font-bold tracking-wider px-2.5 py-0.5 rounded-full mb-1"></span>
            <h2 id="popup-name" class="text-xl font-semibold text-white mt-1 tracking-tight">Nama</h2>
            <p id="popup-message" class="text-gray-300 text-xs mt-2 leading-relaxed px-2 font-light italic">"Pesan"</p>
            
            <div class="mt-4 p-3 bg-indigo-500/10 border border-indigo-500/20 rounded-2xl text-left ios-entrance">
                <div class="text-[9px] font-bold text-indigo-300 flex items-center gap-1">
                    🤖 AI RESPONSE TO <span id="reply-target-name" class="uppercase">TAMU</span>:
                </div>
                <p id="popup-ai-reply" class="text-[11px] text-gray-200 mt-1 font-light leading-relaxed">Menganalisa pesan untuk meracik balasan terbaik...</p>
            </div>
        </div>
    </div>

    <script>
        const photoContainer = document.getElementById('photo-cluster-container');
        const commentsContainer = document.getElementById('comments-container');
        const overlay = document.getElementById('breaking-news-overlay');
        const popupPhoto = document.getElementById('popup-photo');
        const popupName = document.getElementById('popup-name');
        const popupMessage = document.getElementById('popup-message');
        const popupAiBadge = document.getElementById('popup-ai-badge');
        const popupAiReply = document.getElementById('popup-ai-reply');
        const replyTargetName = document.getElementById('reply-target-name');
        const popupTimerBar = document.getElementById('popup-timer-bar');
        
        const aiStatusText = document.getElementById('ai-status-text');
        const aiStatusBar = document.getElementById('ai-status-bar');

        let currentHighestId = 0; 
        let isPopupActive = false; 

        // 1. DIGITAL LIVE CLOCK iOS
        function updateLiveTime() {
            const sekarang = new Date();
            const opsiTanggal = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('live-date').innerText = sekarang.toLocaleDateString('id-ID', opsiTanggal);
            document.getElementById('live-clock').innerText = ThermalClock(sekarang) + ' WIB';
        }
        function ThermalClock(date) { return date.toLocaleTimeString('id-ID'); }
        setInterval(updateLiveTime, 1000);
        updateLiveTime();

        // 2. SMART AI REACTION ENGINE (Membaca Ucapan & Membuat Balasan Otomatis Secara Real-Time)
        function generateAIResponse(name, text) {
            const txt = text.toLowerCase();
            let score = 0;
            let sentiment = "Happy Vibes ✨";
            let badgeStyle = "bg-zinc-800 text-gray-400 border border-white/5";
            let isGolden = false;

            // Template Balasan Pintar AI
            let aiReply = `Terima kasih banyak atas kehadirannya, Kak ${name}! Doa indahnya sudah tersimpan abadi di hati kedua mempelai. Selamat berpesta! 🎉`;

            const romanticWords = ['cinta', 'langgeng', 'menikah', 'bahagia', 'sakinah', 'mawaddah', 'warahmah', 'selamanya', 'love', 'pasangan'];
            const deepWords = ['ibadah', 'amanah', 'berkah', 'allah', 'tuhan', 'meniti', 'bahtera', 'hidup baru'];
            const funnyWords = ['lucu', 'gokil', 'pawang', 'selimut', 'rebutan', 'misteri', 'wkwk', 'haha'];

            romanticWords.forEach(w => { if(txt.includes(w)) score += 2; });
            deepWords.forEach(w => { if(txt.includes(w)) score += 3; });
            funnyWords.forEach(w => { if(txt.includes(w)) score += 1; });

            if (txt.includes('sakinah') || txt.includes('mawaddah') || txt.includes('barakallah')) {
                sentiment = "Blissful Blessing 🤲";
                badgeStyle = "bg-emerald-500/10 text-emerald-300 border border-emerald-500/20";
                aiReply = `Aamiin ya Rabbal 'Aalamiin. Terima kasih atas doa tulus serta berkah indahnya, Kak ${name}. Semoga kebaikan doa ini berbalik melimpah juga untuk Kakak! ✨`;
            } else if (score >= 5) {
                sentiment = "Deep & Romantic 💎";
                badgeStyle = "bg-amber-500/10 text-amber-300 border border-amber-500/20";
                isGolden = true; 
                aiReply = `Wah, ucapan yang sangat puitis dan menyentuh hati! Terima kasih Kak ${name}, baris kalimat ini sukses membuat pengantin tersenyum haru malam ini. 💕`;
            } else if (score >= 1 && txt.match(/(lucu|gokil|pawang|wkwk|haha)/)) {
                sentiment = "Joyful & Energetic 😂";
                badgeStyle = "bg-pink-500/10 text-pink-300 border border-pink-500/20";
                aiReply = `Haha, ucapan paling segar sejauh ini! Terima kasih Kak ${name} sudah mencairkan suasana. Siap, pengantin dipastikan bakal selalu sabar berdampingan!`;
            } else if (score >= 2) {
                sentiment = "Warm Hearted 🌸";
                badgeStyle = "bg-indigo-500/10 text-indigo-300 border border-indigo-500/20";
                aiReply = `Matur nuwun, Kak ${name}! Ucapan selamatnya hangat sekali. Doa terbaik mengiringi langkah rumah tangga pengantin baru kita malam ini.`;
            }

            return { sentiment, badgeStyle, isGolden, aiReply };
        }

        // 3. CORE SYNC ENGINE (DOM DIFFING - ANTI KEDIP)
        async function fetchLatestWishes() {
            try {
                const response = await fetch("{{ route('api.wishes') }}");
                const data = await response.json();

                if (data.length === 0) return;

                const dataReversed = [...data].reverse();

                dataReversed.forEach((wish) => {
                    const existingPhoto = document.getElementById(`bento-photo-${wish.id}`);
                    
                    if (!existingPhoto) {
                        // A. Masukkan Foto Baru (Stay Tanpa Kedip)
                        const photoDiv = document.createElement('div');
                        photoDiv.id = `bento-photo-${wish.id}`;
                        photoDiv.className = `bento-item ios-entrance relative overflow-hidden rounded-2xl bg-zinc-900 border border-white/5 flex items-center justify-center`;
                        
                        if (currentHighestId !== 0 && wish.id > currentHighestId) {
                            photoDiv.classList.add('ai-scan-active');
                            setTimeout(() => { photoDiv.classList.remove('ai-scan-active'); }, 15000);
                        }

                        photoDiv.innerHTML = `
                            <div class="absolute inset-0 bg-cover bg-center blur-md opacity-30 scale-110" style="background-image: url('${wish.photo_url}')"></div>
                            <img src="${wish.photo_url}" class="w-full h-full object-contain relative z-10">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-100 z-20 flex items-end p-3">
                                <span class="text-[10px] font-medium text-gray-300 truncate w-full">${wish.nama}</span>
                            </div>`;
                        
                        photoContainer.insertBefore(photoDiv, photoContainer.firstChild);

                        // B. Masukkan Komentar Baru (Stay Tanpa Kedip)
                        const aiResult = generateAIResponse(wish.nama, wish.pesan);
                        const commentDiv = document.createElement('div');
                        commentDiv.id = `feed-comment-${wish.id}`;
                        commentDiv.className = `flex gap-3 bg-white/[0.02] border border-white/5 p-3.5 rounded-2xl items-start ios-entrance ${aiResult.isGolden ? 'ios-gold-card' : ''}`;

                        commentDiv.innerHTML = `
                            <div class="shrink-0">
                                <div class="w-8 h-8 rounded-full p-[1px] bg-white/20">
                                    <img src="${wish.photo_url}" class="w-full h-full object-cover rounded-full">
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-xs font-semibold text-white truncate tracking-tight">${wish.nama}</h3>
                                    <span class="text-[9px] text-gray-500 font-mono">${wish.time}</span>
                                </div>
                                <p class="text-xs text-gray-300 mt-1 leading-relaxed font-light">${wish.pesan}</p>
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    <span class="text-[8px] px-2 py-0.5 rounded-md tracking-wider font-medium uppercase ${aiResult.badgeStyle}">
                                        🤖 ${aiResult.sentiment}
                                    </span>
                                </div>
                            </div>`;
                        
                        commentsContainer.insertBefore(commentDiv, commentsContainer.firstChild);
                    }
                });

                // Cek Validasi Pemicu Layar Sorotan Utama
                const newestWish = data[0]; 
                if (currentHighestId !== 0 && newestWish.id > currentHighestId && !isPopupActive) {
                    triggerNewWishPopup(newestWish);
                }
                currentHighestId = newestWish.id; 

            } catch (error) { console.error("Sync Core Error:", error); }
        }

        // 4. DISPLAY POPUP DENGAN SMART REPLIES & SAKRAL JEDA EXACTLY 10 DETIK
        function triggerNewWishPopup(wish) {
            isPopupActive = true;
            
            // Jalankan kalkulasi balasan otomatis AI
            const aiResult = generateAIResponse(wish.nama, wish.pesan);

            // Set Data Dasar Tamu
            popupPhoto.src = wish.photo_url;
            popupName.innerText = wish.nama;
            popupMessage.innerText = `"${wish.pesan}"`;
            replyTargetName.innerText = wish.nama;
            
            // Set Badge Analisis Sentimen AI
            popupAiBadge.innerText = aiResult.sentiment;
            popupAiBadge.className = `inline-block text-[9px] font-bold tracking-wider px-2.5 py-0.5 rounded-full mb-2 ${aiResult.badgeStyle}`;
            
            // Munculkan Balasan Khas AI secara Otomatis
            popupAiReply.innerText = aiResult.aiReply;

            // Naikkan Status Telemetri AI Monitor
            aiStatusText.innerText = `🤖 COMPUTING RESPONSE FOR #${wish.id}...`;
            aiStatusText.className = "text-xs text-amber-300 font-mono mt-0.5 animate-pulse";
            aiStatusBar.style.width = '20%';

            // Reset Visual Progress Bar Timer ke posisi 100% Penuh tanpa animasi instan dulu
            popupTimerBar.style.transition = 'none';
            popupTimerBar.style.width = '100%';

            setTimeout(() => {
                // Aktifkan transisi linier berjalan mundur sepanjang tepat 10000ms (10 Detik)
                popupTimerBar.style.transition = 'width 10000ms linear';
                popupTimerBar.style.width = '0%';
                
                aiStatusText.innerText = `📸 DISPLAY OVERLAY ACTIVE [HOLD 10S]`;
                aiStatusText.className = "text-xs text-purple-400 font-mono mt-0.5";
                aiStatusBar.style.width = '100%';

                overlay.classList.remove('hidden');
                overlay.classList.add('flex');
                setTimeout(() => overlay.classList.add('opacity-100'), 50);
            }, 300);

            // JEDA UTAMA: Kunci Layar Tepat Selama 10000ms (10 Detik Penuh) untuk Dokumentasi Foto/Video Tamu
            setTimeout(() => {
                overlay.classList.remove('opacity-100');
                setTimeout(() => { 
                    overlay.classList.remove('flex'); 
                    overlay.classList.add('hidden'); 
                    isPopupActive = false; 
                    
                    // Kembalikan status sensor AI ke mode standby
                    aiStatusText.innerText = `🧠 CORE: READY // STANDBY`;
                    aiStatusText.className = "text-xs text-indigo-300 font-mono mt-0.5";
                    aiStatusBar.style.width = '100%';
                }, 500);
            }, 10000); // 10 Detik penuh di-hold di layar utama
        }

        fetchLatestWishes();
        setInterval(fetchLatestWishes, 3000);
    </script>
</body>
</html>