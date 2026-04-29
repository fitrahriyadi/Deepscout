@extends('layouts.app')

@section('content')
<style>
    /* Animasi Mengapung untuk Dashboard */
    .dashboard-sub-float {
        animation: float-slow 4s ease-in-out infinite;
    }
    @keyframes float-slow {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(2deg); }
    }

    /* Efek Gelembung */
    .bubble {
        position: absolute;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        animation: bubble-rise 3s infinite;
        pointer-events: none;
    }
    @keyframes bubble-rise {
        0% { transform: translateY(0) scale(0.5); opacity: 0.8; }
        100% { transform: translateY(-150px) scale(1.3); opacity: 0; }
    }

    /* Penyesuaian Propeler */
    .propeller-spin {
        animation: spin 0.4s linear infinite;
    }
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>

<div class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-b from-blue-500 via-blue-900 to-black p-4 overflow-hidden">
    
    <div class="relative mb-12 dashboard-sub-float">
        <div class="absolute top-[80%] left-1/2 -translate-x-1/2 w-[150px] h-[250px] bg-gradient-to-b from-yellow-400/20 to-transparent" 
             style="clip-path: polygon(50% 0%, 0% 100%, 100% 100%); pointer-events: none;">
        </div>

        <div class="relative w-24 h-40 bg-yellow-400 rounded-full border-[6px] border-yellow-600 shadow-[0_0_50px_rgba(234,179,8,0.4)] flex flex-col items-center justify-between py-6 z-10">
            <div class="absolute -top-4 w-16 h-4 bg-yellow-800 rounded-full propeller-spin"></div>
            <div class="absolute -top-6 w-1 h-6 bg-yellow-700"></div>

            <div class="w-16 h-16 bg-blue-950 border-4 border-white rounded-full relative overflow-hidden shadow-inner mt-auto">
                <div class="absolute top-2 left-3 w-4 h-4 bg-white/40 rounded-full"></div>
            </div>

            <div class="absolute left-[-15px] top-1/2 w-4 h-12 bg-yellow-600 rounded-l-lg"></div>
            <div class="absolute right-[-15px] top-1/2 w-4 h-12 bg-yellow-600 rounded-r-lg"></div>
            
            <div class="absolute bottom-2 w-8 h-3 bg-yellow-100 rounded-full blur-[2px]"></div>
        </div>

        <div class="bubble" style="width:12px; height:12px; top:-20px; left: 10px; animation-delay: 0s;"></div>
        <div class="bubble" style="width:18px; height:18px; top:-40px; left: 60px; animation-delay: 1s;"></div>
        <div class="bubble" style="width:10px; height:10px; top:-60px; left: -20px; animation-delay: 2s;"></div>
    </div>

    <div class="text-center mb-10 z-20">
        <h1 class="text-7xl font-black text-white mb-2 tracking-tighter drop-shadow-[0_10px_10px_rgba(0,0,0,0.5)] italic">DEEPSCOUT</h1>
        <p class="text-blue-300 text-lg font-bold tracking-[0.4em] uppercase opacity-80">Ekspedisi Palung Mariana</p>
    </div>

    <div class="bg-black/40 backdrop-blur-xl p-8 rounded-[40px] border border-white/10 w-full max-w-sm shadow-2xl z-20">
        <form action="{{ route('expedition.start') }}" method="POST">
            @csrf
            <button type="submit" class="group relative w-full overflow-hidden bg-blue-600 hover:bg-blue-500 text-white font-black py-6 px-6 rounded-3xl text-2xl transition-all transform hover:scale-105 active:scale-95 shadow-[0_20px_40px_rgba(37,99,235,0.3)]">
                <span class="relative z-10">MULAI EKSPEDISI</span>
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
            </button>
        </form>
        
        <p class="text-center text-blue-400/60 text-xs mt-6 font-mono tracking-widest uppercase">
            Ready for deep dive?
        </p>
    </div>

    <div class="fixed bottom-0 w-full h-32 bg-gradient-to-t from-black to-transparent opacity-60 pointer-events-none"></div>
</div>
@endsection