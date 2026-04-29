@extends('layouts.app')

@section('content')
<style>
    .ocean-world {
        background: linear-gradient(to bottom, 
            #4facfe 0%, #0061ff 5%, #021d44 20%, #000000 50%, #000000 100%
        );
        width: 100%; position: relative;
    }

    .submarine-unit {
        position: fixed; right: 5%; top: 50%; z-index: 100; pointer-events: none;
        animation: sub-float 4s ease-in-out infinite;
    }
    .submarine-body { font-size: 85px; filter: drop-shadow(0 0 25px #3b82f6); }
    @keyframes sub-float {
        0%, 100% { transform: translateY(-50%) translateX(0); }
        50% { transform: translateY(-60%) translateX(5px); }
    }
    .bubble {
        position: absolute; bottom: 10px; left: 10px;
        background: rgba(255,255,255,0.3); border-radius: 50%;
        animation: bubble-rise 3s infinite;
    }
    @keyframes bubble-rise {
        0% { transform: translateY(0) scale(0.5); opacity: 0.8; }
        100% { transform: translateY(-120px) scale(1.3); opacity: 0; }
    }

    #vignette {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        pointer-events: none; z-index: 40;
        background: radial-gradient(circle at center, transparent 35%, rgba(0,0,0,0.8) 100%);
    }
    .marine-snow {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        pointer-events: none; z-index: 10; opacity: 0.25;
        background-image: radial-gradient(2px 2px at 20px 30px, #fff, transparent), radial-gradient(2px 2px at 150px 100px, #fff, transparent);
        background-size: 300px 300px; animation: snow-up 20s linear infinite;
    }
    @keyframes snow-up { from { background-position: 0 0; } to { background-position: 0 -300px; } }

    .zone-marker {
        height: 100vh; width: 100%; display: flex; align-items: center; justify-content: center;
        background: radial-gradient(circle, rgba(30,58,138,0.2) 0%, transparent 70%);
        border-top: 2px solid rgba(59,130,246,0.3); border-bottom: 2px solid rgba(59,130,246,0.3);
        position: relative; overflow: hidden;
    }
    .zone-card {
        padding: 3rem; max-width: 800px; text-align: center;
        background: rgba(0,0,0,0.7); backdrop-filter: blur(15px);
        border: 1px solid rgba(234,179,8,0.5); border-radius: 40px;
        box-shadow: 0 0 50px rgba(0,0,0,0.5);
    }

    .animal-section { height: 100vh; display: flex; align-items: center; justify-content: flex-start; padding-left: 10%; }
    .reveal { opacity: 0; transform: translateY(40px); transition: opacity 1.2s ease, transform 1.2s ease; }
    .reveal.active { opacity: 1; transform: translateY(0); }

    /* TYPEWRITER */
    .typewriter-text::after {
        content: '|';
        animation: blink 0.7s step-end infinite;
        color: #60a5fa;
    }
    .typewriter-text.done::after { display: none; }
    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0; }
    }

    /* LOCK OVERLAY */
    .zone-lock-wrapper {
        position: relative;
        transition: all 0.5s ease;
    }
    .zone-lock-wrapper.locked .lock-blur {
        filter: blur(8px);
        pointer-events: none;
        user-select: none;
    }
    .zone-lock-overlay {
        display: none;
        position: absolute;
        inset: 0;
        z-index: 50;
        align-items: center;
        justify-content: center;
        background: rgba(0,0,0,0.4);
        backdrop-filter: blur(2px);
        border-radius: 50px;
    }
    .zone-lock-wrapper.locked .zone-lock-overlay {
        display: flex;
    }
    .lock-badge {
        background: rgba(0,0,0,0.85);
        border: 2px solid rgba(234,179,8,0.6);
        border-radius: 30px;
        padding: 1.5rem 2.5rem;
        text-align: center;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-10px); }
        75% { transform: translateX(10px); }
    }
    .shake-anim { animation: shake 0.4s ease-in-out; }

    @keyframes correct-glow {
        0% { box-shadow: 0 0 0px rgba(34, 197, 94, 0); }
        50% { box-shadow: 0 0 30px rgba(34, 197, 94, 0.6); }
        100% { box-shadow: 0 0 0px rgba(34, 197, 94, 0); }
    }
    .correct-anim { animation: correct-glow 1s ease-in-out; }

    .feedback-status {
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: scale(0.8); 
        opacity: 0;
    }
    .feedback-status.show { 
        transform: scale(1); 
        opacity: 1; 
    }
</style>

</style>

<div class="ocean-world">
    <div id="vignette"></div>
    <div class="marine-snow"></div>

   <div class="submarine-unit">
    <div class="relative flex flex-col items-center">
        <div class="absolute top-[80%] w-[200px] h-[350px] bg-gradient-to-b from-yellow-400/20 to-transparent" 
             style="clip-path: polygon(50% 0%, 0% 100%, 100% 100%); pointer-events: none;">
        </div>

        <div class="relative w-24 h-40 bg-yellow-400 rounded-full border-[6px] border-yellow-600 shadow-[0_0_50px_rgba(234,179,8,0.3)] flex flex-col items-center justify-between py-6">
            
            <div class="absolute -top-4 w-16 h-4 bg-yellow-800 rounded-full animate-spin" style="animation-duration: 0.4s;"></div>
            <div class="absolute -top-6 w-1 h-6 bg-yellow-700"></div>

            <div class="w-16 h-16 bg-blue-950 border-4 border-white rounded-full relative overflow-hidden shadow-inner mt-auto">
                <div class="absolute top-2 left-3 w-4 h-4 bg-white/40 rounded-full"></div>
            </div>

            <div class="absolute left-[-15px] top-1/2 w-4 h-12 bg-yellow-600 rounded-l-lg"></div>
            <div class="absolute right-[-15px] top-1/2 w-4 h-12 bg-yellow-600 rounded-r-lg"></div>
            
            <div class="absolute bottom-2 w-8 h-3 bg-yellow-100 rounded-full blur-[2px]"></div>
        </div>

        <div class="bubble" style="width:10px; height:10px; top:-20px; animation-delay: 0s;"></div>
        <div class="bubble" style="width:15px; height:15px; top:-40px; left:30px; animation-delay: 1s;"></div>
        <div class="bubble" style="width:8px; height:8px; top:-30px; left:-10px; animation-delay: 2s;"></div>
    </div>
</div>

<style>
    /* Update animasi gelembung agar muncul dari atas kapal selam */
    @keyframes bubble-rise {
        0% { transform: translateY(0) scale(0.5); opacity: 0.8; }
        100% { transform: translateY(-150px) scale(1.3); opacity: 0; }
    }
</style>

    <div class="fixed top-6 left-6 z-50 bg-black/70 backdrop-blur-lg p-5 rounded-3xl border border-blue-500/30">
        <div class="text-blue-400 text-[10px] font-black uppercase tracking-[0.2em] mb-1">Navigation System</div>
        <div class="text-4xl font-black text-white italic">
            <span id="depth-display">0</span><span class="text-blue-500 text-xl ml-1">M</span>
        </div>
    </div>

    <div class="flex flex-col items-center">
        @php
            $zones = [
                1 => ['nama' => 'EPIPELAGIC ZONE', 'alias' => 'Sunlight Zone', 'desc' => 'Kedalaman di mana cahaya matahari masih dominan. Inilah rumah bagi sebagian besar terumbu karang dan mamalia laut.'],
                2 => ['nama' => 'MESOPELAGIC ZONE', 'alias' => 'Twilight Zone', 'desc' => 'Cahaya mulai memudar. Tekanan meningkat drastis, dan hanya makhluk adaptasi khusus yang sanggup bertahan.'],
                3 => ['nama' => 'BATHYPELAGIC ZONE', 'alias' => 'Midnight Zone', 'desc' => 'Kegelapan abadi dimulai di sini. Satu-satunya cahaya berasal dari organisme bioluminesensi.'],
                4 => ['nama' => 'ABYSSAL & HADAL ZONE', 'alias' => 'The Abyss', 'desc' => 'Titik ekstrem bumi. Tekanan sanggup meremukkan baja, menyimpan misteri yang belum terpecahkan.']
            ];
            $currentDisplayedZone = 0;
        @endphp

        @foreach($animals as $index => $animal)
            @if($animal->zona > $currentDisplayedZone)
                <section class="zone-marker" data-zona-marker="{{ $animal->zona }}">
                    <div class="reveal zone-card">
                        <h1 class="text-5xl font-black text-white mb-2 italic tracking-tighter">{{ $zones[$animal->zona]['nama'] }}</h1>
                        <div class="text-blue-400 font-bold mb-6 tracking-widest text-lg">[{{ $zones[$animal->zona]['alias'] }}]</div>
                        <p class="text-gray-300 text-lg leading-relaxed max-w-xl mx-auto">{{ $zones[$animal->zona]['desc'] }}</p>
                    </div>
                </section>
                @php $currentDisplayedZone = $animal->zona; @endphp
            @endif

            {{-- Wrapper dengan lock per hewan --}}
            <section class="animal-section w-full">
                <div class="zone-lock-wrapper w-full" data-zona-animal="{{ $animal->zona }}">
                    {{-- Overlay gembok --}}
                    <div class="zone-lock-overlay">
                        <div class="lock-badge">
                            <div class="text-5xl mb-3">🔒</div>
                            <div class="text-yellow-400 font-black text-sm uppercase tracking-widest">Data Terkunci</div>
                            <div class="text-gray-400 text-xs mt-1">Selesaikan evaluasi zona terlebih dahulu</div>
                        </div>
                    </div>

                    {{-- Konten yang akan di-blur --}}
                    <div class="lock-blur reveal flex flex-col md:flex-row items-center gap-14" data-depth="{{ $animal->kedalaman }}">
                        <div class="text-[160px] drop-shadow-[0_10px_30px_rgba(59,130,246,0.4)]">{{ $animal->ikon_emoji }}</div>
                        <div class="max-w-xl bg-black/50 p-12 rounded-[50px] border border-white/10 backdrop-blur-2xl">
                            <span class="text-blue-400 font-mono font-bold tracking-widest text-lg">{{ number_format($animal->kedalaman, 0, ',', '.') }} METER</span>
                            <h2 class="text-5xl font-black mb-6 text-white">{{ $animal->nama }}</h2>
                            <p class="text-xl text-gray-300 leading-relaxed typewriter-text" data-text="{{ $animal->fakta }}"></p>
                        </div>
                    </div>
                </div>
            </section>

            @if($index == count($animals) - 1 || $animals[$index + 1]->zona > $animal->zona)
                <section class="min-h-screen w-full flex items-center justify-center py-20 quiz-boundary" data-zona="{{ $animal->zona }}">
                    <div class="quiz-overlay flex flex-col items-center justify-center text-center p-12 bg-black/90 backdrop-blur-xl rounded-[70px] border-2 border-yellow-500/50 w-full max-w-4xl shadow-2xl transition-all duration-500">
                        <div class="text-yellow-500 text-6xl mb-6">⚠️</div>
                        <h2 class="text-3xl font-black text-white mb-4 uppercase italic">Evaluasi Sensor Zona {{ $animal->zona }}</h2>
                        <p class="text-gray-400 mb-10 max-w-md">Informasi zona ini akan dikunci sementara selama evaluasi berlangsung. Selesaikan semua soal untuk membuka kembali. Siap?</p>
                        <button onclick="startQuiz(this)" class="bg-yellow-500 text-black px-12 py-5 rounded-full font-black text-xl hover:scale-110 transition-all shadow-lg">YAKIN, MULAI EVALUASI</button>
                    </div>

                    <div class="quiz-content hidden w-full max-w-4xl bg-gray-900/95 border-2 border-yellow-500 rounded-[70px] p-16 shadow-2xl">
                        <div class="text-center mb-12">
                            <h2 class="text-4xl font-black text-yellow-500 tracking-tighter italic uppercase">Zonal Evaluation {{ $animal->zona }}</h2>
                            <p class="text-red-500 font-bold mt-2 text-xs tracking-widest uppercase animate-pulse">Data Dikunci - Selesaikan Semua Soal</p>
                        </div>
                        <div class="space-y-20">
                            @foreach($questions->where('zona', $animal->zona) as $q)
                                <div class="question-item" id="q-{{ $q->id }}" data-answered="false">
                                    <p class="text-2xl font-bold mb-8 text-white">Q: {{ $q->pertanyaan }}</p>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach(['A','B','C','D'] as $opt)
                                            <button onclick="answer(this, '{{ $opt }}', '{{ $q->jawaban_benar }}', {{ $q->id }})" 
                                                class="text-left p-6 bg-white/5 hover:bg-blue-600 rounded-3xl border border-white/5 font-bold transition-all text-lg text-white">
                                                <span class="text-blue-400 mr-2">{{ $opt }}.</span> {{ $q->{'opsi_'.strtolower($opt)} }}
                                            </button>
                                        @endforeach
                                    </div>
                                    <div class="feedback hidden mt-6 font-black text-center text-xl p-4 rounded-3xl"></div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif
        @endforeach

        <section class="h-screen w-full flex flex-col items-center justify-center text-center">
            <div class="reveal" data-depth="10927">
                <div class="text-[180px] mb-8">🏆</div>
                <h1 class="text-7xl font-black mb-6 italic uppercase text-white tracking-tighter">MISSION COMPLETED</h1>
                <button onclick="finish()" class="bg-white text-black px-16 py-7 rounded-full font-black text-2xl hover:bg-blue-500 hover:text-white transition-all transform hover:scale-110">
                    EXIT TO BASE
                </button>
            </div>
        </section>
    </div>
</div>

<script>
    const expeditionId = {{ $expedition->id }};
    let quizScore = 0;
    let currentDepthDisplay = 0;

    // ── TYPEWRITER ──────────────────────────────────────────────
    function typewriterEffect(el) {
        if (el.dataset.typed === 'true') return;
        el.dataset.typed = 'true';
        const text = el.getAttribute('data-text');
        el.textContent = '';
        let i = 0;
        function type() {
            if (i < text.length) {
                el.textContent += text.charAt(i);
                i++;
                setTimeout(type, 25);
            } else {
                el.classList.add('done');
            }
        }
        type();
    }

    // ── SCROLL HANDLER ──────────────────────────────────────────
    window.addEventListener('scroll', () => {
        document.querySelectorAll('.reveal').forEach(el => {
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                el.classList.add('active');
                const targetDepth = parseInt(el.getAttribute('data-depth'));
                if (!isNaN(targetDepth)) animateDepth(targetDepth);
            }
        });

        // Typewriter untuk fakta hewan
        document.querySelectorAll('.typewriter-text').forEach(el => {
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                typewriterEffect(el);
            }
        });
    }, { passive: true });

    // ── DEPTH COUNTER ───────────────────────────────────────────
    function animateDepth(target) {
        if (target === currentDepthDisplay) return;
        const duration = 1200;
        const start = currentDepthDisplay;
        const startTime = performance.now();
        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const easeOutQuad = t => t * (2 - t);
            const current = Math.floor(start + (target - start) * easeOutQuad(progress));
            document.getElementById('depth-display').innerText = current.toLocaleString('id-ID');
            currentDepthDisplay = current;
            if (progress < 1) requestAnimationFrame(update);
        }
        requestAnimationFrame(update);
    }

    // ── LOCK ZONA ───────────────────────────────────────────────
    function lockZona(zona) {
        document.querySelectorAll(`[data-zona-animal="${zona}"]`).forEach(el => {
            el.classList.add('locked');
        });
    }

    function unlockZona(zona) {
        document.querySelectorAll(`[data-zona-animal="${zona}"]`).forEach(el => {
            el.classList.remove('locked');
        });
    }

    // ── START KUIS ──────────────────────────────────────────────
    function startQuiz(btn) {
        const section = btn.closest('.quiz-boundary');
        const zona = section.getAttribute('data-zona');

        section.querySelector('.quiz-overlay').classList.add('hidden');
        section.querySelector('.quiz-content').classList.remove('hidden');

        // Kunci semua hewan di zona ini
        lockZona(zona);

        section.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

   // ── JAWAB SOAL (VERSI INTERAKTIF) ──────────────────────────────
function answer(btn, sel, cor, qid) {
    const block = document.getElementById('q-' + qid);
    const fb = block.querySelector('.feedback');
    const parentSection = btn.closest('.quiz-boundary');
    const zona = parentSection.getAttribute('data-zona');

    let correctAnswerText = "";
    block.querySelectorAll('button').forEach(btnEl => {
        if (btnEl.innerText.trim().startsWith(cor)) {
            correctAnswerText = btnEl.innerText.replace(cor + '.', '').trim();
        }
        btnEl.disabled = true;
        btnEl.classList.add('opacity-50');
    });

    block.dataset.answered = "true";
    fb.classList.remove('hidden');
    setTimeout(() => fb.classList.add('feedback-status', 'show'), 10);

   if (sel === cor) {
        // --- JIKA JAWABAN BENAR ---
        btn.classList.add('bg-green-600');
        fb.innerHTML = `
            <div class="p-2 text-left">
                <span class="text-green-400 font-bold">✔ TEPAT:</span> 
                <span class="text-sm text-gray-200">Jawaban yang benar memang <b>${correctAnswerText}</b>.</span>
            </div>`;
        fb.classList.add('bg-green-500/10', 'border-green-500/30');
        quizScore++;
    } else {
        // --- JIKA JAWABAN SALAH ---
        btn.classList.add('bg-red-600');
        fb.innerHTML = `
            <div class="p-2 text-left">
                <span class="text-red-400 font-bold">✘ KURANG TEPAT:</span> 
                <span class="text-sm text-gray-200">Jawaban yang benar adalah <b>${correctAnswerText}</b>.</span>
            </div>`;
        fb.classList.add('bg-red-500/10', 'border-red-500/30');
    }
    // --- LOGIKA SELESAI ZONA ---
    const allQ = parentSection.querySelectorAll('.question-item');
    const ansQ = parentSection.querySelectorAll('.question-item[data-answered="true"]');

    if (allQ.length === ansQ.length) {
        setTimeout(() => {
            unlockZona(zona);
            const finishMsg = document.createElement('div');
            // Warna dibuat lebih ke arah hologram (Cyan/Blue)
            finishMsg.className = "mt-10 p-6 bg-cyan-500/20 border-2 border-cyan-400 rounded-xl text-center shadow-[0_0_20px_rgba(6,182,212,0.3)] animate-pulse";
            finishMsg.innerHTML = `
                <div class="text-cyan-400 font-black tracking-[0.2em] mb-2 uppercase">Misi Zona Selesai</div>
                <div class="text-white font-bold text-lg italic">🔓 PROTOKOL NAVIGASI PULIH - GERBANG TEKANAN DIBUKA.</div>
            `;
            parentSection.querySelector('.quiz-content').appendChild(finishMsg);
        }, 1200);
    }
}
    // ── FINISH ──────────────────────────────────────────────────
    function finish() {
        const score = Math.round((quizScore / 20) * 100);
        fetch(`/expedition/${expeditionId}/finish`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ skor: score })
        }).then(() => window.location.href = "{{ route('dashboard') }}");
    }
</script>
@endsection