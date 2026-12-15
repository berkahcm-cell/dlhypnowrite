<?php

namespace Database\Seeders;

use App\Enums\MaterialStatus;
use App\Enums\ResearchIdeaStatus;
use App\Enums\SubmissionStatus;
use App\Enums\UserRole;
use App\Models\AcademicYear;
use App\Models\Assignment;
use App\Models\ClassRoom;
use App\Models\Course;
use App\Models\DiscussionPost;
use App\Models\DiscussionTopic;
use App\Models\Enrollment;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\HypnoContent;
use App\Models\LearningMaterial;
use App\Models\MaterialCategory;
use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\Reflection;
use App\Models\ResearchDataset;
use App\Models\ResearchIdea;
use App\Models\ResearchInnovation;
use App\Models\ResearchMilestone;
use App\Models\ResearchOpportunity;
use App\Models\ResearchProject;
use App\Models\ResearchPublication;
use App\Models\ResearchReference;
use App\Models\ResearchTask;
use App\Models\Submission;
use App\Models\User;
use App\Notifications\AssignmentPublishedNotification;
use App\Notifications\SubmissionGradedNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $lecturer = User::updateOrCreate(
            ['email' => 'mimin@dlhypnowrite.test'],
            [
                'name' => 'Dr. Mimin Sahmini, M.Pd.',
                'identifier' => 'NIDN-04120001',
                'role' => UserRole::Lecturer,
                'program' => 'Pendidikan Bahasa Indonesia',
                'bio' => 'Dosen, peneliti, dan pengembang literasi kreatif. Fokus pada hypno-literacy, menulis kreatif, dan inovasi pembelajaran.',
                'password' => 'password',
                'is_active' => true,
            ],
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin@dlhypnowrite.test'],
            [
                'name' => 'Administrator dlhypnowrite',
                'identifier' => 'ADM-001',
                'role' => UserRole::Admin,
                'password' => 'password',
                'is_active' => true,
            ],
        );

        $students = collect([
            ['name' => 'Alya Putri', 'email' => 'alya@dlhypnowrite.test', 'identifier' => '2026001'],
            ['name' => 'Bagas Pratama', 'email' => 'bagas@dlhypnowrite.test', 'identifier' => '2026002'],
            ['name' => 'Citra Lestari', 'email' => 'citra@dlhypnowrite.test', 'identifier' => '2026003'],
        ])->map(fn (array $data) => User::updateOrCreate(
            ['email' => $data['email']],
            [
                ...$data,
                'role' => UserRole::Student,
                'program' => 'Pendidikan Bahasa Indonesia',
                'password' => 'password',
                'is_active' => true,
            ],
        ));

        $year = AcademicYear::updateOrCreate(
            ['name' => '2026/2027 Ganjil'],
            [
                'starts_on' => '2026-09-01',
                'ends_on' => '2027-01-31',
                'is_active' => true,
            ],
        );

        $courses = collect([
            [
                'code' => 'PBI-301',
                'name' => 'Menulis Kreatif',
                'description' => 'Mengembangkan keterampilan menulis esai, cerpen, puisi, dan narasi melalui latihan terstruktur serta refleksi.',
                'credits' => 3,
                'semester' => 3,
            ],
            [
                'code' => 'PBI-302',
                'name' => 'Literasi Digital',
                'description' => 'Membangun literasi kritis, etika digital, dan kebiasaan belajar yang fokus di lingkungan digital.',
                'credits' => 2,
                'semester' => 3,
            ],
            [
                'code' => 'PBI-401',
                'name' => 'Metodologi Penelitian',
                'description' => 'Menyusun ide, proposal, dan proyek penelitian pendidikan bahasa dengan standar ilmiah.',
                'credits' => 3,
                'semester' => 5,
            ],
        ])->map(fn (array $data) => Course::updateOrCreate(
            ['code' => $data['code']],
            [
                ...$data,
                'slug' => Str::slug($data['name']),
                'lecturer_id' => $lecturer->id,
                'is_published' => true,
            ],
        ));

        $classes = collect([
            ['course' => 0, 'name' => 'Kelas A', 'code' => 'MK-A', 'schedule' => 'Senin, 08.00–10.30', 'room' => 'Ruang 2.3', 'enrollment_code' => 'MENULIS-A'],
            ['course' => 1, 'name' => 'Kelas A', 'code' => 'LD-A', 'schedule' => 'Rabu, 13.00–14.40', 'room' => 'Lab Literasi', 'enrollment_code' => 'LITERASI-A'],
            ['course' => 2, 'name' => 'Kelas A', 'code' => 'MET-A', 'schedule' => 'Kamis, 09.00–11.30', 'room' => 'Ruang 1.2', 'enrollment_code' => 'RISET-A'],
        ])->map(fn (array $data) => ClassRoom::updateOrCreate(
            ['code' => $data['code']],
            [
                'course_id' => $courses[$data['course']]->id,
                'academic_year_id' => $year->id,
                'lecturer_id' => $lecturer->id,
                'name' => $data['name'],
                'schedule' => $data['schedule'],
                'room' => $data['room'],
                'enrollment_code' => $data['enrollment_code'],
                'is_active' => true,
            ],
        ));

        foreach ($classes as $class) {
            foreach ($students as $student) {
                Enrollment::updateOrCreate(
                    ['class_id' => $class->id, 'user_id' => $student->id],
                    ['status' => 'active', 'enrolled_at' => now()],
                );
            }
        }

        $categories = collect([
            ['name' => 'Modul Ajar', 'slug' => 'modul-ajar', 'color' => '#6d28d9'],
            ['name' => 'Rekaman Kelas', 'slug' => 'rekaman-kelas', 'color' => '#0ea5e9'],
            ['name' => 'Sumber Referensi', 'slug' => 'sumber-referensi', 'color' => '#d4af37'],
        ])->map(fn (array $data) => MaterialCategory::updateOrCreate(['slug' => $data['slug']], $data));

        $materials = [
            [
                'class_id' => $classes[0]->id,
                'category_id' => $categories[0]->id,
                'title' => 'Menemukan Ide dalam Keheningan',
                'type' => 'text',
                'content' => "Menulis dimulai dari memperhatikan. Sebelum menulis, ambil jeda tiga menit: tarik napas, catat lima detail di sekitar, lalu pilih satu detail yang paling menghantui pikiran.\n\nLatihan 1: Tulis satu paragraf yang dimulai dari detail tersebut tanpa menyebutkan nama benda.\n\nLatihan 2: Ubah paragraf itu menjadi sudut pandang orang pertama dan bandingkan efeknya.\n\nTujuan latihan ini bukan menghasilkan tulisan sempurna, tetapi melatih kepekaan dan keberanian memulai.",
                'estimated_minutes' => 15,
            ],
            [
                'class_id' => $classes[0]->id,
                'category_id' => $categories[2]->id,
                'title' => 'Kerangka Esai Naratif',
                'type' => 'text',
                'content' => "Gunakan kerangka berikut untuk esai naratif:\n\n1. Pembuka: adegan konkret yang memancing rasa ingin tahu.\n2. Konteks: siapa, di mana, kapan, dan mengapa peristiwa penting.\n3. Ketegangan: hambatan, pilihan, dan konsekuensi.\n4. Refleksi: apa yang berubah dalam cara pandang penulis.\n5. Penutup: kalimat yang menggema, bukan ringkasan.\n\nPeriksa setiap bagian dengan pertanyaan: apakah pembaca dapat melihat, mendengar, atau merasakan adegan ini?",
                'estimated_minutes' => 12,
            ],
            [
                'class_id' => $classes[1]->id,
                'category_id' => $categories[0]->id,
                'title' => 'Literasi Digital dan Fokus Belajar',
                'type' => 'text',
                'content' => "Literasi digital bukan hanya kemampuan menggunakan perangkat, tetapi juga kemampuan memilih, memverifikasi, dan mengelola perhatian.\n\nTiga kebiasaan yang dapat dimulai hari ini:\n- Tetapkan satu sesi belajar tanpa notifikasi.\n- Verifikasi satu informasi dari dua sumber kredibel.\n- Catat satu pertanyaan yang muncul selama membaca.\n\nEvaluasi: pada skala 1–5, seberapa fokus Anda selama sesi hari ini?",
                'estimated_minutes' => 10,
            ],
            [
                'class_id' => $classes[2]->id,
                'category_id' => $categories[0]->id,
                'title' => 'Dari Masalah ke Rumusan Penelitian',
                'type' => 'text',
                'content' => "Rumusan masalah yang baik lahir dari kesenjangan yang dapat dijelaskan, bukan dari keinginan menulis panjang.\n\nGunakan pola:\n- Apa yang seharusnya terjadi?\n- Apa yang terjadi saat ini?\n- Mengapa kesenjangan itu penting?\n- Pertanyaan apa yang belum terjawab?\n\nTulis satu rumusan dalam bentuk pertanyaan yang spesifik, terukur, dan dapat dijawab dengan data.",
                'estimated_minutes' => 20,
            ],
        ];

        foreach ($materials as $data) {
            $categoryId = $data['category_id'];
            unset($data['category_id']);
            LearningMaterial::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    ...$data,
                    'material_category_id' => $categoryId,
                    'created_by' => $lecturer->id,
                    'slug' => Str::slug($data['title']),
                    'status' => MaterialStatus::Published,
                    'published_at' => now(),
                ],
            );
        }

        foreach ([
            ['title' => 'Napas untuk Memulai', 'category' => 'relaxation', 'description' => 'Latihan pernapasan singkat untuk menenangkan pikiran sebelum belajar.', 'audio_path' => 'audio/napas-untuk-memulai.wav', 'duration_seconds' => 30],
            ['title' => 'Fokus 10 Menit', 'category' => 'focus', 'description' => 'Sesi fokus terpandu untuk membersihkan distraksi.', 'audio_path' => 'audio/fokus-10-menit.wav', 'duration_seconds' => 30],
            ['title' => 'Instrumental Senja', 'category' => 'instrumental', 'description' => 'Musik instrumental lembut untuk menemani menulis.', 'audio_path' => 'audio/instrumental-senja.wav', 'duration_seconds' => 30],
            ['title' => 'Pintu Masuk Ide', 'category' => 'writing_prep', 'description' => 'Sugesti positif dan latihan imajinasi sebelum menulis kreatif.', 'audio_path' => 'audio/pintu-masuk-ide.wav', 'duration_seconds' => 30],
        ] as $data) {
            HypnoContent::updateOrCreate(['title' => $data['title']], [...$data, 'is_published' => true]);
        }

        $assignment = Assignment::updateOrCreate(
            ['title' => 'Cerpen Mini: Detail yang Mengubah Segalanya', 'class_id' => $classes[0]->id],
            [
                'created_by' => $lecturer->id,
                'instructions' => "Tulis cerpen mini 600–900 kata. Mulailah dari satu detail konkret dan biarkan detail itu mengubah arah cerita.\n\nKriteria:\n- Orisinalitas dan kejutan naratif.\n- Struktur yang utuh.\n- Bahasa yang hidup dan efisien.\n- Kedalaman emosi.\n\nKumpulkan dalam format teks pada editor. Anda dapat menyimpan draft sebelum mengirim.",
                'type' => 'creative_writing',
                'due_at' => now()->addDays(10),
                'max_score' => 100,
                'allow_late' => true,
                'is_published' => true,
            ],
        );

        $assignment2 = Assignment::updateOrCreate(
            ['title' => 'Refleksi Literasi Digital', 'class_id' => $classes[1]->id],
            [
                'created_by' => $lecturer->id,
                'instructions' => 'Tulis refleksi 300–500 kata tentang satu kebiasaan digital yang ingin Anda ubah dan langkah konkret untuk melakukannya.',
                'type' => 'reflection',
                'due_at' => now()->addDays(5),
                'max_score' => 100,
                'allow_late' => false,
                'is_published' => true,
            ],
        );

        $submission = Submission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'user_id' => $students[0]->id],
            [
                'status' => SubmissionStatus::Submitted,
                'content' => 'Di ujung gang, lampu kuning berkedip seperti ingin mengatakan sesuatu. Aku berhenti, dan untuk pertama kalinya aku mendengar suara kota yang selama ini kuhindari.',
                'submitted_at' => now()->subDay(),
            ],
        );

        Submission::updateOrCreate(
            ['assignment_id' => $assignment2->id, 'user_id' => $students[1]->id],
            [
                'status' => SubmissionStatus::Graded,
                'content' => 'Saya menyadari bahwa membuka ponsel setiap kali merasa bosan telah memecah perhatian saya. Saya akan mencoba satu sesi 25 menit tanpa ponsel setiap pagi.',
                'submitted_at' => now()->subDays(3),
                'score' => 88,
                'feedback' => 'Refleksi tajam dan langkah konkret. Pertajam bagian evaluasi dengan data pengalaman satu minggu.',
                'graded_at' => now()->subDays(2),
                'graded_by' => $lecturer->id,
            ],
        );

        $topic = DiscussionTopic::updateOrCreate(
            ['class_id' => $classes[0]->id, 'title' => 'Detail apa yang membuat cerita terasa nyata?'],
            [
                'user_id' => $students[0]->id,
                'body' => 'Saya sedang menulis cerita tentang pulang ke rumah. Detail apa yang biasanya membuat sebuah adegan terasa nyata bagi pembaca?',
                'is_pinned' => true,
            ],
        );

        DiscussionPost::updateOrCreate(
            ['discussion_topic_id' => $topic->id, 'user_id' => $lecturer->id, 'body' => 'Mulailah dari detail yang melibatkan lebih dari satu indra. Bau, suhu, atau bunyi sering lebih kuat daripada deskripsi visual semata.'],
            ['parent_id' => null],
        );

        Reflection::updateOrCreate(
            ['user_id' => $students[0]->id, 'prompt' => 'Apa yang membantu saya tetap fokus hari ini?'],
            [
                'class_id' => $classes[0]->id,
                'body' => 'Mendengarkan audio fokus selama sepuluh menit membuat saya lebih mudah masuk ke latihan menulis. Saya masih terganggu notifikasi, jadi besok akan mencoba mode senyap.',
                'mood' => 'tenang',
                'concentration_score' => 4,
                'is_private' => true,
            ],
        );

        $portfolioCategory = PortfolioCategory::updateOrCreate(['slug' => 'cerpen'], ['name' => 'Cerpen']);
        Portfolio::updateOrCreate(
            ['title' => 'Lampu di Ujung Gang', 'user_id' => $students[0]->id],
            [
                'portfolio_category_id' => $portfolioCategory->id,
                'description' => 'Cerpen mini tentang pulang, kehilangan, dan cahaya yang tertinggal.',
                'status' => 'public',
                'is_featured' => true,
                'published_at' => now(),
            ],
        );

        $idea = ResearchIdea::updateOrCreate(
            ['title' => 'Hypno-Literacy untuk Kesiapan Menulis Mahasiswa', 'user_id' => $students[0]->id],
            [
                'background' => 'Mahasiswa sering mengalami hambatan memulai tulisan meskipun memiliki ide.',
                'problem' => 'Belum diketahui pengaruh latihan fokus singkat terhadap kesiapan menulis.',
                'objective' => 'Mengukur pengaruh latihan fokus terhadap waktu mulai menulis dan kualitas draft pertama.',
                'novelty' => 'Menggabungkan latihan fokus berbasis audio dengan proses menulis kreatif di kelas.',
                'keywords' => 'hypno-literacy, kesiapan menulis, mahasiswa',
                'field' => 'Pendidikan Bahasa Indonesia',
                'status' => ResearchIdeaStatus::Submitted,
            ],
        );

        $project = ResearchProject::updateOrCreate(
            ['code' => 'RISET-2026-001'],
            [
                'title' => 'Ekosistem Literasi Kreatif Digital',
                'leader_id' => $lecturer->id,
                'description' => 'Penelitian pengembangan ekosistem pembelajaran literasi kreatif berbasis PWA.',
                'field' => 'Pendidikan Bahasa',
                'status' => 'in_progress',
                'start_date' => '2026-09-01',
                'end_date' => '2027-02-28',
                'progress' => 45,
                'funding_source' => 'Hibah Internal',
                'budget' => 15000000,
            ],
        );

        $project->members()->syncWithoutDetaching([
            $students[0]->id => ['role' => 'researcher'],
            $students[1]->id => ['role' => 'assistant'],
        ]);

        ResearchTask::updateOrCreate(
            ['research_project_id' => $project->id, 'title' => 'Menyusun instrumen observasi'],
            ['assignee_id' => $students[0]->id, 'due_at' => now()->addDays(7), 'status' => 'in_progress', 'sort_order' => 1],
        );

        ResearchMilestone::updateOrCreate(
            ['research_project_id' => $project->id, 'title' => 'Proposal disetujui'],
            ['due_at' => '2026-10-15', 'completed_at' => '2026-10-12', 'status' => 'completed'],
        );

        ResearchReference::updateOrCreate(
            ['title' => 'Literasi digital dan pembelajaran abad ke-21', 'user_id' => $lecturer->id],
            [
                'authors' => 'Sahmini, M.; Pratama, B.',
                'year' => 2025,
                'journal' => 'Jurnal Pendidikan Bahasa',
                'doi' => null,
                'url' => 'https://brin.go.id/',
                'source' => 'BRIN',
                'category' => 'Jurnal',
                'notes' => 'Rujukan awal untuk kerangka literasi digital.',
                'accessed_at' => now()->toDateString(),
            ],
        );

        ResearchDataset::updateOrCreate(
            ['title' => 'Data Survei Kebiasaan Menulis Mahasiswa 2026', 'owner_id' => $lecturer->id],
            [
                'research_project_id' => $project->id,
                'description' => 'Data survei anonim kebiasaan menulis dan fokus belajar.',
                'category' => 'Survei',
                'source' => 'Kelas Menulis Kreatif',
                'year' => 2026,
                'method' => 'Kuesioner daring',
                'license' => 'restricted',
                'access_level' => 'restricted',
            ],
        );

        ResearchPublication::updateOrCreate(
            ['title' => 'Menulis di Tengah Distraksi: Strategi Fokus untuk Mahasiswa', 'user_id' => $lecturer->id],
            [
                'type' => 'journal',
                'authors' => 'Mimin Sahmini',
                'abstract' => 'Artikel ini membahas strategi fokus sederhana untuk mendukung kebiasaan menulis akademik.',
                'keywords' => 'menulis, fokus, literasi',
                'status' => 'writing',
            ],
        );

        ResearchInnovation::updateOrCreate(
            ['title' => 'PWA Literasi Kreatif Terintegrasi', 'user_id' => $lecturer->id],
            [
                'problem' => 'Materi pembelajaran tersebar dan sulit diakses saat koneksi terbatas.',
                'solution' => 'Aplikasi PWA yang menyatukan materi, draft menulis, dan portofolio.',
                'target_users' => 'Dosen dan mahasiswa pendidikan bahasa',
                'status' => 'prototype',
                'potential' => 'Dapat diadaptasi oleh program studi lain.',
            ],
        );

        ResearchOpportunity::updateOrCreate(
            ['title' => 'Hibah Penelitian Pendidikan 2027'],
            [
                'created_by' => $lecturer->id,
                'type' => 'grant',
                'organizer' => 'Lembaga Pendanaan Pendidikan',
                'description' => 'Pendanaan untuk penelitian pengembangan pembelajaran inovatif.',
                'requirements' => 'Proposal, tim peneliti, dan rencana anggaran.',
                'deadline' => now()->addMonths(2)->toDateString(),
                'source_url' => 'https://brin.go.id/',
                'verified_at' => now(),
            ],
        );

        $quiz = Quiz::updateOrCreate(
            [
                'class_id' => $classes[0]->id,
                'title' => 'Kuis Pemahaman Menulis Kreatif',
            ],
            [
                'created_by' => $lecturer->id,
                'description' => 'Kuis singkat untuk mengukur pemahaman tentang detail, struktur esai naratif, dan penutup yang menggema. Timer 15 menit, maksimal 3 percobaan.',
                'type' => 'quiz',
                'duration_minutes' => 15,
                'max_attempts' => 3,
                'is_published' => true,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addMonth(),
            ],
        );

        $quizQuestions = [
            [
                'type' => 'multiple_choice',
                'question' => 'Langkah pertama yang disarankan saat memulai cerpen dari detail konkret adalah…',
                'options' => [
                    'Menjelaskan seluruh latar sejak awal',
                    'Memilih satu detail yang dapat dilihat, didengar, atau dirasakan',
                    'Menyebutkan nama semua tokoh',
                    'Menulis kesimpulan terlebih dahulu',
                ],
                'correct_answer' => '1',
                'points' => 25,
                'explanation' => 'Detail konkret yang melibatkan indra memberi pembaca pegangan untuk masuk ke adegan.',
                'sort_order' => 1,
            ],
            [
                'type' => 'true_false',
                'question' => 'Dalam esai naratif, bagian refleksi menjelaskan apa yang berubah dalam cara pandang penulis.',
                'options' => null,
                'correct_answer' => 'true',
                'points' => 25,
                'explanation' => 'Refleksi menghubungkan peristiwa dengan perubahan cara pandang, bukan sekadar merangkum ulang.',
                'sort_order' => 2,
            ],
            [
                'type' => 'short_answer',
                'question' => 'Sebutkan satu indra lain selain penglihatan yang dapat membuat adegan terasa nyata.',
                'options' => null,
                'correct_answer' => 'bau|suara|bunyi|suhu|sentuhan',
                'points' => 25,
                'explanation' => 'Bau, suara, suhu, dan sentuhan sering lebih kuat daripada deskripsi visual semata.',
                'sort_order' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question' => 'Kalimat penutup esai naratif sebaiknya…',
                'options' => [
                    'Mengulang seluruh isi tulisan',
                    'Menggema dan membuka makna tanpa merangkum semuanya',
                    'Berisi daftar pustaka',
                    'Menjelaskan biodata penulis',
                ],
                'correct_answer' => '1',
                'points' => 25,
                'explanation' => 'Penutup yang baik menggema, bukan mengulang seluruh isi.',
                'sort_order' => 4,
            ],
        ];

        foreach ($quizQuestions as $data) {
            QuizQuestion::updateOrCreate(
                ['quiz_id' => $quiz->id, 'question' => $data['question']],
                $data,
            );
        }

        $attempt = QuizAttempt::updateOrCreate(
            [
                'quiz_id' => $quiz->id,
                'user_id' => $students[1]->id,
                'attempt_number' => 1,
            ],
            [
                'status' => 'submitted',
                'started_at' => now()->subHour(),
                'submitted_at' => now()->subMinutes(40),
                'expires_at' => now()->subMinutes(45),
            ],
        );

        $seededAnswers = ['1', 'true', 'bau', '0'];
        $score = 0;
        $maxScore = 0;

        foreach ($quiz->questions()->get() as $index => $question) {
            $answer = $seededAnswers[$index] ?? null;
            $graded = $question->grade($answer);
            $score += $graded['points'];
            $maxScore += (float) $question->points;

            QuizAnswer::updateOrCreate(
                [
                    'quiz_attempt_id' => $attempt->id,
                    'quiz_question_id' => $question->id,
                ],
                [
                    'answer' => $answer,
                    'is_correct' => $graded['is_correct'],
                    'points_awarded' => $graded['points'],
                ],
            );
        }

        $attempt->update(['score' => $score, 'max_score' => $maxScore]);

        if ($students[0]->notifications()->count() === 0) {
            Notification::send($students[0], new AssignmentPublishedNotification($assignment));
        }

        if ($students[1]->notifications()->count() === 0) {
            $gradedSubmission = Submission::where('user_id', $students[1]->id)
                ->where('status', SubmissionStatus::Graded)
                ->first();

            if ($gradedSubmission) {
                $students[1]->notify(new SubmissionGradedNotification($gradedSubmission));
            }
        }

        $workshop = Event::updateOrCreate(
            ['slug' => 'workshop-menulis-kreatif-berbantuan-ai'],
            [
                'type' => 'workshop',
                'title' => 'Workshop Menulis Kreatif Berbantuan AI',
                'description' => "Workshop praktis untuk memanfaatkan kecerdasan artifisial secara etis dalam proses menulis kreatif.\n\nPeserta akan belajar menyusun prompt, mengembangkan ide, dan tetap menjaga suara penulis sendiri. Sesi mencakup latihan menulis, diskusi etika AI, dan umpan balik kelompok.\n\nPeserta disarankan membawa laptop.",
                'speaker' => 'Dr. Mimin Sahmini, M.Pd.',
                'speaker_affiliation' => 'Pendidikan Bahasa Indonesia',
                'mode' => 'hybrid',
                'location' => 'Ruang 2.3, Kampus',
                'meeting_url' => 'https://meet.example.com/dlhypnowrite-workshop',
                'starts_at' => now()->addDays(7)->setTime(9, 0),
                'ends_at' => now()->addDays(7)->setTime(12, 0),
                'registration_deadline' => now()->addDays(5)->setTime(23, 59),
                'capacity' => 30,
                'status' => 'published',
                'created_by' => $lecturer->id,
            ],
        );

        Event::updateOrCreate(
            ['slug' => 'seminar-literasi-digital-dan-kecerdasan-artifisial'],
            [
                'type' => 'seminar',
                'title' => 'Seminar Literasi Digital & Kecerdasan Artifisial',
                'description' => 'Seminar tentang literasi digital, etika penggunaan kecerdasan artifisial, dan implikasinya bagi pembelajaran bahasa di perguruan tinggi.',
                'speaker' => 'Dr. Mimin Sahmini, M.Pd.',
                'speaker_affiliation' => 'Pendidikan Bahasa Indonesia',
                'mode' => 'online',
                'location' => null,
                'meeting_url' => null,
                'starts_at' => now()->subDays(14)->setTime(13, 0),
                'ends_at' => now()->subDays(14)->setTime(15, 0),
                'registration_deadline' => now()->subDays(15)->setTime(23, 59),
                'capacity' => 100,
                'status' => 'completed',
                'created_by' => $lecturer->id,
            ],
        );

        EventRegistration::updateOrCreate(
            ['event_id' => $workshop->id, 'user_id' => $students[1]->id],
            [
                'status' => 'registered',
                'registered_at' => now()->subDay(),
            ],
        );
    }
}
