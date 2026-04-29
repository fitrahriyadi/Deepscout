<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Animal;
use App\Models\Question;

class DeepScoutSeeder extends Seeder
{
    public function run(): void
    {
        // 1. DATA 28 TITIK EKSPEDISI (ANIMALS) - SESUAI TRANSKRIP VIDEO SISI TERANG
        $animals = [
            // ZONA 1 (Epipelagik)
            ['kedalaman' => 0, 'nama' => 'Permukaan Laut', 'fakta' => 'Berbagai jenis ikan dan hewan laut lainnya berkeliaran di sini, beserta orang-orang yang berenang melambaikan tangan.', 'ikon_emoji' => '🌊', 'zona' => 1],
            ['kedalaman' => 20, 'nama' => 'Terumbu Karang', 'fakta' => 'Dunia baru mulai terlihat. Terumbu karang di perairan dangkal nan cantik berada tidak jauh dari bibir pantai.', 'ikon_emoji' => '🪸', 'zona' => 1],
            ['kedalaman' => 40, 'nama' => 'Batas Penyelam Rekreasi', 'fakta' => 'Tekanan air mulai berbahaya. Ini adalah kedalaman maksimum yang diperbolehkan bagi para penyelam biasa.', 'ikon_emoji' => '🤿', 'zona' => 1],
            ['kedalaman' => 60, 'nama' => 'Paus Orca', 'fakta' => 'Paus orca pertama. Paus-paus ini hidup di perairan yang relatif dangkal dan tidak memiliki musuh alami.', 'ikon_emoji' => '🐋', 'zona' => 1],
            ['kedalaman' => 70, 'nama' => 'Hiu Paus', 'fakta' => 'Spesies ikan terbesar dengan berat mencapai 60 ton. Siapa sangka Hiu Paus dapat hidup hingga 130 tahun.', 'ikon_emoji' => '🦈', 'zona' => 1],
            ['kedalaman' => 100, 'nama' => 'Gurita Pasifik Raksasa', 'fakta' => 'Penyelam profesional harus sangat berhati-hati agar tidak dekompresi. Gurita pasifik raksasa hidup di perairan dingin dari sini hingga 2.000m.', 'ikon_emoji' => '🐙', 'zona' => 1],
            ['kedalaman' => 150, 'nama' => 'Bagian Gelap Samudra', 'fakta' => 'Hanya 1% cahaya dari permukaan yang dapat mencapai kedalaman ini. Sisanya telah diserap oleh air laut.', 'ikon_emoji' => '🕶️', 'zona' => 1],
            ['kedalaman' => 200, 'nama' => 'Ikan Oar Raksasa', 'fakta' => 'Sering dilihat sebagai penampakan ular laut karena panjangnya dapat mencapai 11 meter. Cukup membuat bulu kuduk berdiri.', 'ikon_emoji' => '🐉', 'zona' => 1],

            // ZONA 2 (Mesopelagik)
            ['kedalaman' => 300, 'nama' => 'Kepiting Laba-laba Jepang', 'fakta' => 'Besar, ceking, dan bergerak aneh. Tubuh kepiting jenis ini biasanya hanya berukuran 0,5 meter dan didominasi rentang kakinya.', 'ikon_emoji' => '🦀', 'zona' => 2],
            ['kedalaman' => 500, 'nama' => 'Paus Biru', 'fakta' => 'Ini adalah kedalaman maksimum yang dapat mereka lalui meski makanannya di perairan dangkal. Paus biru adalah makhluk terbesar yang pernah hidup di bumi.', 'ikon_emoji' => '🐳', 'zona' => 2],
            ['kedalaman' => 600, 'nama' => 'Paus Sirip (Saluran SOFAR)', 'fakta' => 'Kecepatan suara berada pada titik terendah. Gelombang suara paus sirip dapat merambat hingga bermil-mil sebelum menghilang.', 'ikon_emoji' => '🔊', 'zona' => 2],
            ['kedalaman' => 830, 'nama' => 'Burj Khalifa', 'fakta' => 'Titik di mana Burj Khalifa, bangunan tertinggi di dunia, akan tenggelam seluruhnya jika dibangun di bawah laut.', 'ikon_emoji' => '🏢', 'zona' => 2],
            ['kedalaman' => 900, 'nama' => 'Cumi-cumi Raksasa', 'fakta' => 'Hewan bermata seukuran piringan frisbee. Paus kepala kotak selalu memburu cumi-cumi legendaris ini.', 'ikon_emoji' => '🦑', 'zona' => 2],

            // ZONA 3 (Batipelagik)
            ['kedalaman' => 1100, 'nama' => 'Gunung Api West Mada', 'fakta' => 'Salah satu gunung api terdalam di dunia. Erupsi terakhirnya terjadi pada tahun 2009 dan direkam kapal selam tanpa awak.', 'ikon_emoji' => '🌋', 'zona' => 3],
            ['kedalaman' => 1280, 'nama' => 'Hiu Putih Raksasa', 'fakta' => 'Predator terganas ini merasa nyaman di sini. Penglihatannya agak buruk, jadi mereka bergerak murni mengandalkan penciuman.', 'ikon_emoji' => '🦈', 'zona' => 3],
            ['kedalaman' => 1500, 'nama' => 'Jaring Raksasa', 'fakta' => 'Metode menjaring semuanya digunakan di sini. Jaring diseret sepanjang dasar laut yang sangat merugikan kehidupan samudra.', 'ikon_emoji' => '🕸️', 'zona' => 3],
            ['kedalaman' => 1830, 'nama' => 'Titik Terendah Grand Canyon', 'fakta' => 'Jika kita berada di Grand Canyon, ini adalah titik terendahnya. Bayangkan seluruh ceruk tebingnya terisi penuh dengan air.', 'ikon_emoji' => '🏜️', 'zona' => 3],
            ['kedalaman' => 2000, 'nama' => 'Ikan Naga Hitam', 'fakta' => 'Makhluk menyeramkan yang terlihat seperti sesuatu dari film horor. Lebih baik jangan sampai berpapasan dengannya.', 'ikon_emoji' => '🐉', 'zona' => 3],
            ['kedalaman' => 2250, 'nama' => 'Paus Kepala Kotak', 'fakta' => 'Panjangnya mencapai 19 meter menjadikannya paus bergigi terbesar di dunia. Ini kedalaman maksimum yang mampu diselami mereka.', 'ikon_emoji' => '🐋', 'zona' => 3],
            ['kedalaman' => 3000, 'nama' => 'Terumbu Karang Laut Dalam', 'fakta' => 'Tanpa lampu sorot kapal selam yang kuat, kita tidak akan bisa menikmati kecantikan terumbu karang laut dalam yang menakjubkan ini.', 'ikon_emoji' => '🪸', 'zona' => 3],
            ['kedalaman' => 3700, 'nama' => 'Kedalaman Rata-rata Samudra', 'fakta' => 'Dasar laut rata-rata telah terlewati. Mulai sekarang, ekspedisi ke kedalaman yang sesungguhnya dimulai untuk mempelajari zona abisal.', 'ikon_emoji' => '📉', 'zona' => 3],

            // ZONA 4 (Abisal & Hadal)
            ['kedalaman' => 4000, 'nama' => 'Batas Atas Zona Abisal', 'fakta' => 'Tekanan di sini terasa seperti seluruh resimen gajah menginjakmu. Kamu bahkan tidak akan sempat merasakannya jika keluar tanpa kapal selam.', 'ikon_emoji' => '🐘', 'zona' => 4],
            ['kedalaman' => 4500, 'nama' => 'Ikan Sungut & Swallower', 'fakta' => 'Ikan sungut dengan gigi bengkok dan antena penarik mangsa. Serta monster mirip belut berperut elastis yang bisa menelan mangsa 2x lebih besar darinya.', 'ikon_emoji' => '🐠', 'zona' => 4],
            ['kedalaman' => 5760, 'nama' => 'Bangkai SS Rio Grande', 'fakta' => 'Bangkai kapal terdalam yang tenggelam di Atlantik Selatan pada tahun 1941. Tidak heran kapal ini baru ditemukan 55 tahun kemudian.', 'ikon_emoji' => '🚢', 'zona' => 4],
            ['kedalaman' => 6000, 'nama' => 'Palung Mariana', 'fakta' => 'Bagian terdalam dan tergelap samudra dimulai. Tempat yang paling tidak tereksplorasi sekaligus paling diminati ilmuwan.', 'ikon_emoji' => '🕳️', 'zona' => 4],
            ['kedalaman' => 7900, 'nama' => 'Ikan Siput (Snailfish)', 'fakta' => 'Ikan paling dalam yang pernah ditemukan. Tubuhnya transparan, kamu bisa melihat menembus kulitnya, dan kebal terhadap tekanan ekstrem.', 'ikon_emoji' => '🐟', 'zona' => 4],
            ['kedalaman' => 8000, 'nama' => 'Batas Hewan Vertebrata', 'fakta' => 'Tekanan di sini terlalu besar untuk makhluk bertulang belakang. Hanya ada udang, invertebrata, dan mikroba.', 'ikon_emoji' => '🦴', 'zona' => 4],
            ['kedalaman' => 10927, 'nama' => 'Kedalaman Challenger', 'fakta' => 'Dasar Palung Mariana. Kita telah tiba di dasar bumi. Tak banyak orang yang pernah ke sini dan tak banyak yang diketahui tentangnya.', 'ikon_emoji' => '🏆', 'zona' => 4],
        ];

        foreach ($animals as $animal) {
            Animal::create($animal);
        }

        // 2. DATA 20 SOAL KUIS (5 Per Zona)
        $questions = [
            // KUIS ZONA 1
            ['zona'=>1, 'pertanyaan'=>'Berapa kedalaman maksimum yang diperbolehkan bagi penyelam rekreasi biasa?', 'opsi_a'=>'20 m', 'opsi_b'=>'40 m', 'opsi_c'=>'60 m', 'opsi_d'=>'100 m', 'jawaban_benar'=>'B'],
            ['zona'=>1, 'pertanyaan'=>'Mamalia apa yang menjadi predator puncak dan hidup di kedalaman 60m?', 'opsi_a'=>'Hiu Paus', 'opsi_b'=>'Gurita Pasifik', 'opsi_c'=>'Paus Orca', 'opsi_d'=>'Oarfish', 'jawaban_benar'=>'C'],
            ['zona'=>1, 'pertanyaan'=>'Berapa berat spesies ikan terbesar (Hiu Paus) yang ada di kedalaman 70m?', 'opsi_a'=>'30 ton', 'opsi_b'=>'60 ton', 'opsi_c'=>'100 ton', 'opsi_d'=>'150 ton', 'jawaban_benar'=>'B'],
            ['zona'=>1, 'pertanyaan'=>'Berapa persen cahaya matahari yang mencapai kedalaman 150 meter?', 'opsi_a'=>'1%', 'opsi_b'=>'5%', 'opsi_c'=>'10%', 'opsi_d'=>'0%', 'jawaban_benar'=>'A'],
            ['zona'=>1, 'pertanyaan'=>'Ikan apa yang panjangnya 11 meter dan sering dikira penampakan ular laut?', 'opsi_a'=>'Anglerfish', 'opsi_b'=>'Hiu Paus', 'opsi_c'=>'Ikan Oar Raksasa', 'opsi_d'=>'Ikan Siput', 'jawaban_benar'=>'C'],

            // KUIS ZONA 2
            ['zona'=>2, 'pertanyaan'=>'Hewan apa di kedalaman 300m yang memiliki kaki seperti laba-laba?', 'opsi_a'=>'Gurita Pasifik', 'opsi_b'=>'Kepiting Laba-laba Jepang', 'opsi_c'=>'Cumi-cumi Raksasa', 'opsi_d'=>'Anglerfish', 'jawaban_benar'=>'B'],
            ['zona'=>2, 'pertanyaan'=>'Berapa kedalaman maksimal yang biasa dilalui oleh Paus Biru?', 'opsi_a'=>'300 m', 'opsi_b'=>'500 m', 'opsi_c'=>'800 m', 'opsi_d'=>'1000 m', 'jawaban_benar'=>'B'],
            ['zona'=>2, 'pertanyaan'=>'Bangunan apa yang puncaknya akan tenggelam sepenuhnya di kedalaman 830m?', 'opsi_a'=>'Menara Eiffel', 'opsi_b'=>'Monas', 'opsi_c'=>'Burj Khalifa', 'opsi_d'=>'Piramida Giza', 'jawaban_benar'=>'C'],
            ['zona'=>2, 'pertanyaan'=>'Hewan apa yang memiliki mata seukuran frisbee di kedalaman 900m?', 'opsi_a'=>'Cumi-cumi Raksasa', 'opsi_b'=>'Paus Sperma', 'opsi_c'=>'Oarfish', 'opsi_d'=>'Ikan Naga Hitam', 'jawaban_benar'=>'A'],
            ['zona'=>2, 'pertanyaan'=>'Saluran komunikasi apa yang digunakan Paus Sirip agar suaranya merambat jauh?', 'opsi_a'=>'SONAR', 'opsi_b'=>'RADAR', 'opsi_c'=>'SOFAR', 'opsi_d'=>'WIFI', 'jawaban_benar'=>'C'],

            // KUIS ZONA 3
            ['zona'=>3, 'pertanyaan'=>'Gunung api apa yang terletak di kedalaman 1100m?', 'opsi_a'=>'Krakatau', 'opsi_b'=>'West Mada', 'opsi_c'=>'Mauna Loa', 'opsi_d'=>'Fuji', 'jawaban_benar'=>'B'],
            ['zona'=>3, 'pertanyaan'=>'Karena penglihatannya buruk di zona gelap, Hiu Putih mengandalkan apa untuk berburu?', 'opsi_a'=>'Sonar', 'opsi_b'=>'Pendengaran', 'opsi_c'=>'Penciuman', 'opsi_d'=>'Bioluminesensi', 'jawaban_benar'=>'C'],
            ['zona'=>3, 'pertanyaan'=>'Di kedalaman 2000m, terdapat makhluk menyeramkan seperti monster. Ikan apakah itu?', 'opsi_a'=>'Oarfish', 'opsi_b'=>'Ikan Naga Hitam', 'opsi_c'=>'Anglerfish', 'opsi_d'=>'Hiu Paus', 'jawaban_benar'=>'B'],
            ['zona'=>3, 'pertanyaan'=>'Paus bergigi terbesar yang batas menyelamnya sampai 2250m adalah...', 'opsi_a'=>'Paus Biru', 'opsi_b'=>'Paus Orca', 'opsi_c'=>'Paus Sirip', 'opsi_d'=>'Paus Kepala Kotak', 'jawaban_benar'=>'D'],
            ['zona'=>3, 'pertanyaan'=>'Berapa kedalaman rata-rata Samudra secara global?', 'opsi_a'=>'2000 m', 'opsi_b'=>'3000 m', 'opsi_c'=>'3700 m', 'opsi_d'=>'4500 m', 'jawaban_benar'=>'C'],

            // KUIS ZONA 4
            ['zona'=>4, 'pertanyaan'=>'Ikan yang memiliki antena bercahaya di kepalanya (Anglerfish) ditemukan di kedalaman...', 'opsi_a'=>'2000 m', 'opsi_b'=>'3000 m', 'opsi_c'=>'4500 m', 'opsi_d'=>'6000 m', 'jawaban_benar'=>'C'],
            ['zona'=>4, 'pertanyaan'=>'Kapal tenggelam SS Rio Grande berada di kedalaman 5760m. Kapan kapal ini tenggelam?', 'opsi_a'=>'1912', 'opsi_b'=>'1941', 'opsi_c'=>'1960', 'opsi_d'=>'1990', 'jawaban_benar'=>'B'],
            ['zona'=>4, 'pertanyaan'=>'Ikan terdalam yang pernah ditemukan dengan tubuh transparan di kedalaman 7900m adalah...', 'opsi_a'=>'Snailfish (Ikan Siput)', 'opsi_b'=>'Anglerfish', 'opsi_c'=>'Ikan Naga', 'opsi_d'=>'Oarfish', 'jawaban_benar'=>'A'],
            ['zona'=>4, 'pertanyaan'=>'Mengapa tidak ada hewan bertulang belakang di kedalaman lebih dari 8000m?', 'opsi_a'=>'Tidak ada makanan', 'opsi_b'=>'Suhu terlalu panas', 'opsi_c'=>'Tekanan terlalu besar', 'opsi_d'=>'Tidak ada oksigen', 'jawaban_benar'=>'C'],
            ['zona'=>4, 'pertanyaan'=>'Apa nama titik terdalam di dasar palung bumi (10.927m)?', 'opsi_a'=>'Mariana Trench', 'opsi_b'=>'Kedalaman Challenger', 'opsi_c'=>'Abyssal Zone', 'opsi_d'=>'Twilight Zone', 'jawaban_benar'=>'B'],
        ];

        foreach ($questions as $question) {
            Question::create($question);
        }
    }
}