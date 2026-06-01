<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Digital - Wedding</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f2f2f7; }
        .ios-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.5); }
        .glass-input { background: rgba(118, 118, 128, 0.08); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <!-- Form Utama -->
    <div id="form-container" class="ios-card w-full max-w-sm p-6 rounded-3xl shadow-xl transition-all duration-500">
        <div class="text-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Buku Tamu Digital</h2>
            <p class="text-gray-500 text-sm">Bagikan ucapan dan foto terbaikmu</p>
        </div>

        <form id="wish-form" action="{{ route('wish.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="text-[10px] font-bold uppercase tracking-wider text-gray-400 pl-1 mb-1 block">Nama Lengkap</label>
                <input type="text" name="nama_tamu" placeholder="Siapa namamu?" required
                    class="w-full glass-input rounded-2xl px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="text-[10px] font-bold uppercase tracking-wider text-gray-400 pl-1">Pesan & Doa</label>
                    <button type="button" onclick="toggleAITones()" class="text-[10px] font-bold text-indigo-600">✨ Bantuan AI</button>
                </div>
                <!-- Opsi AI -->
                <div id="ai-tones" class="hidden grid grid-cols-3 gap-2 mb-2">
                    <button type="button" onclick="applyAITone('romantis')" class="bg-white py-1 rounded-xl border border-gray-100 text-[9px] font-semibold hover:border-indigo-300">💕 Romantis</button>
                    <button type="button" onclick="applyAITone('lucu')" class="bg-white py-1 rounded-xl border border-gray-100 text-[9px] font-semibold hover:border-indigo-300">😂 Lucu</button>
                    <button type="button" onclick="applyAITone('puitis')" class="bg-white py-1 rounded-xl border border-gray-100 text-[9px] font-semibold hover:border-indigo-300">✍️ Puitis</button>
                </div>
                <textarea id="kesan_pesan" name="kesan_pesan" rows="3" required placeholder="Tuliskan harapanmu untuk mempelai..."
                    class="w-full glass-input rounded-2xl px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500 transition-all resize-none"></textarea>
            </div>

            <div>
                <label class="text-[10px] font-bold uppercase tracking-wider text-gray-400 pl-1 mb-1 block">Upload Foto</label>
                <input type="file" name="foto" accept="image/*" required onchange="previewPhoto(event)"
                    class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-indigo-50 file:text-indigo-700 cursor-pointer">
            </div>

            <button type="submit" id="submit-btn" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl shadow-lg active:scale-[0.98] transition-all">
                Kirim Ucapan 🚀
            </button>
        </form>
    </div>

    <!-- Popup Terima Kasih -->
    <div id="success-popup" class="hidden fixed inset-0 flex items-center justify-center p-4 z-50 animate-in fade-in zoom-in duration-300">
        <div class="ios-card w-full max-w-sm p-8 rounded-[2rem] text-center shadow-2xl">
            <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">✓</div>
            <h2 class="text-2xl font-bold text-gray-800">Pesan Terkirim!</h2>
            <p class="text-gray-500 mt-2 text-sm leading-relaxed">Terima kasih atas kehadiran dan doa tulusnya. Pesanmu sudah tersimpan di buku tamu digital kami.</p>
            <button onclick="location.reload()" class="mt-6 w-full py-3 bg-gray-900 text-white rounded-xl font-bold text-sm">Selesai</button>
        </div>
    </div>

    <script>
        const aiDatabase = {
            romantis: ["Selamat menempuh hidup baru! Semoga cinta kalian abadi selamanya. 💕", "Bahagia melihat kalian bersatu. Semoga selalu diberikan keberkahan! ✨"],
            lucu: ["Akhirnya ada yang mau juga sama kamu! Selamat menempuh hidup baru ya! 😂", "Happy Wedding! Jangan lupa bagi-bagi makanan enak ya! 😋"],
            puitis: ["Barakallahu lakuma, semoga cinta kalian menjadi saksi kebaikan dunia akhirat. 🤲", "Selamat meniti bahtera rumah tangga, semoga damai senantiasa menyertai."]
        };

        function toggleAITones() { document.getElementById('ai-tones').classList.toggle('hidden'); }
        function applyAITone(tone) { 
            document.getElementById('kesan_pesan').value = aiDatabase[tone][Math.floor(Math.random() * aiDatabase[tone].length)];
            document.getElementById('ai-tones').classList.add('hidden');
        }

        // Penanganan Pengiriman Data
        document.getElementById('wish-form').onsubmit = async (e) => {
            e.preventDefault();
            const btn = document.getElementById('submit-btn');
            btn.innerText = "Sedang Mengirim...";
            
            const formData = new FormData(e.target);
            
            try {
                await fetch(e.target.action, { method: 'POST', body: formData });
                document.getElementById('form-container').classList.add('hidden');
                document.getElementById('success-popup').classList.remove('hidden');
            } catch (err) {
                alert("Maaf, terjadi kendala. Silakan coba lagi.");
                btn.innerText = "Kirim Ucapan 🚀";
            }
        };
    </script>
</body>
</html>