<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expedition;
use App\Models\Animal;
use App\Models\AnimalClick;
use App\Models\Question;

class ExpeditionController extends Controller
{
    // 1. Tampilkan halaman utama / dashboard
    public function index()
    {
        // Ambil riwayat ekspedisi, urutkan dari yang terbaru
        $expeditions = Expedition::orderBy('created_at', 'desc')->get();
        return view('dashboard', compact('expeditions'));
    }

    // 2. Buat sesi ekspedisi baru
    public function start()
    {
        $expedition = Expedition::create([
            'status' => 'Belum Selesai',
            'skor_akhir' => null
        ]);

        return redirect()->route('expedition.show', $expedition->id);
    }

    // 3. Halaman Menyelam (Ekspedisi Utama)
    public function show($id)
    {
        $expedition = Expedition::findOrFail($id);
        
        // Ambil semua hewan urut berdasarkan kedalaman (dari 0 ke 10927)
        $animals = Animal::orderBy('kedalaman', 'asc')->get();
        
        // Ambil semua soal kuis
        $questions = Question::all();

        // Ambil data hewan apa saja yang sudah diklik user sebelumnya agar progress tidak hilang
        $clickedAnimalIds = AnimalClick::where('expedition_id', $id)
                                       ->pluck('animal_id')
                                       ->toArray();

        return view('expedition', compact('expedition', 'animals', 'questions', 'clickedAnimalIds'));
    }

    // 4. Fungsi untuk mencatat saat user mengklik hewan (Dipanggil via Javascript di background)
    public function clickAnimal(Request $request, $id)
    {
        $animalId = $request->input('animal_id');

        // Pastikan tidak tersimpan ganda jika diklik berkali-kali
        $exists = AnimalClick::where('expedition_id', $id)
                             ->where('animal_id', $animalId)
                             ->exists();

        if (!$exists) {
            AnimalClick::create([
                'expedition_id' => $id,
                'animal_id' => $animalId
            ]);
        }

        return response()->json(['success' => true]);
    }

    // 5. Fungsi untuk menyimpan skor akhir saat sampai di dasar laut
    public function finish(Request $request, $id)
    {
        $expedition = Expedition::findOrFail($id);
        $expedition->update([
            'status' => 'Selesai',
            'skor_akhir' => $request->input('skor')
        ]);

        return response()->json(['success' => true]);
    }
}