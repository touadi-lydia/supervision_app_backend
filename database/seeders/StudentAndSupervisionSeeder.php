<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\ProjectSupervision;

class StudentAndSupervisionSeeder extends Seeder
{
    public function run() {

        // Clear tables in correct order
        // supervisions first because it depends on students
        ProjectSupervision::truncate();
        Student::truncate();

        // ── STUDENTS ────────────────────────────────────────────
        Student::insert([
            [
                'student_id'    => '21/0001',
                'first_name'    => 'Amine',
                'last_name'     => 'Bensalem',
                'institution'   => 'ESI',
                'level'         => 'Master',
                'speciality'    => 'Artificial Intelligence',
                'academic_year' => '2024-2025',
                'status'        => 'active',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'student_id'    => '21/0002',
                'first_name'    => 'Sara',
                'last_name'     => 'Meziani',
                'institution'   => 'ESI',
                'level'         => 'Master',
                'speciality'    => 'Software Engineering',
                'academic_year' => '2024-2025',
                'status'        => 'active',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'student_id'    => '20/0003',
                'first_name'    => 'Yacine',
                'last_name'     => 'Ouali',
                'institution'   => 'ESI',
                'level'         => 'Engineer',
                'speciality'    => 'Networks',
                'academic_year' => '2024-2025',
                'status'        => 'graduated',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'student_id'    => '20/0004',
                'first_name'    => 'Lina',
                'last_name'     => 'Hadjadj',
                'institution'   => 'ESI',
                'level'         => 'Engineer',
                'speciality'    => 'Information Systems',
                'academic_year' => '2024-2025',
                'status'        => 'graduated',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'student_id'    => '22/0005',
                'first_name'    => 'Riad',
                'last_name'     => 'Boudjelida',
                'institution'   => 'ESI',
                'level'         => 'Master',
                'speciality'    => 'Cybersecurity',
                'academic_year' => '2024-2025',
                'status'        => 'active',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'student_id'    => '22/0006',
                'first_name'    => 'Meriem',
                'last_name'     => 'Khelifa',
                'institution'   => 'ESI',
                'level'         => 'Master',
                'speciality'    => 'Data Science',
                'academic_year' => '2024-2025',
                'status'        => 'active',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'student_id'    => '19/0007',
                'first_name'    => 'Hamza',
                'last_name'     => 'Terki',
                'institution'   => 'ESI',
                'level'         => 'PhD',
                'speciality'    => 'Machine Learning',
                'academic_year' => '2023-2024',
                'status'        => 'graduated',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'student_id'    => '19/0008',
                'first_name'    => 'Asma',
                'last_name'     => 'Rahmani',
                'institution'   => 'ESI',
                'level'         => 'PhD',
                'speciality'    => 'Optimization',
                'academic_year' => '2023-2024',
                'status'        => 'active',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);

        // ── PROJECT SUPERVISIONS ─────────────────────────────────
        ProjectSupervision::insert([
            [
                'supervisor1_id' => '2000057',   // KOUDIL Mouloud
                'supervisor2_id' => null,
                'student1_id'    => '21/0001',   // Amine Bensalem
                'student2_id'    => null,
                'type'           => 'thesis',
                'title'          => 'Deep Learning for Hardware Design Optimization',
                'theme'          => 'Codesign',
                'summary'        => 'Research on applying deep learning to optimize hardware-software codesign.',
                'key_words'      => 'deep learning, codesign, optimization, hardware',
                'start_date'     => '2024-09-01',
                'prevented_date' => '2025-06-30',
                'real_end_date'  => null,
                'status'         => 'in_progress',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'supervisor1_id' => '2000020',   // BENATCHBA Karima
                'supervisor2_id' => '2000057',   // KOUDIL as co-supervisor
                'student1_id'    => '21/0002',   // Sara Meziani
                'student2_id'    => null,
                'type'           => 'thesis',
                'title'          => 'Metaheuristic Algorithms for Resource Scheduling',
                'theme'          => 'Optimisation',
                'summary'        => 'Study of metaheuristic approaches for NP-hard scheduling problems.',
                'key_words'      => 'metaheuristic, scheduling, optimization, genetic algorithm',
                'start_date'     => '2024-09-01',
                'prevented_date' => '2025-06-30',
                'real_end_date'  => null,
                'status'         => 'in_progress',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'supervisor1_id' => '2000044',   // GHOMARI Abdessamed
                'supervisor2_id' => null,
                'student1_id'    => '20/0003',   // Yacine Ouali
                'student2_id'    => '20/0004',   // Lina Hadjadj (binome)
                'type'           => 'project',
                'title'          => 'Enterprise Information System for University Management',
                'theme'          => 'Information Systems',
                'summary'        => 'Design and implementation of a complete EIS for university operations.',
                'key_words'      => 'EIS, university, management, information systems',
                'start_date'     => '2023-09-01',
                'prevented_date' => '2024-06-30',
                'real_end_date'  => '2024-06-25',
                'status'         => 'completed',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'supervisor1_id' => '2000032',   // CHALAL Rachid
                'supervisor2_id' => null,
                'student1_id'    => '22/0005',   // Riad Boudjelida
                'student2_id'    => null,
                'type'           => 'dissertation',
                'title'          => 'Formal Verification of Security Protocols',
                'theme'          => 'Sures',
                'summary'        => 'Formal methods applied to verify cryptographic protocols.',
                'key_words'      => 'formal verification, security, protocols, cryptography',
                'start_date'     => '2024-02-01',
                'prevented_date' => '2024-12-30',
                'real_end_date'  => null,
                'status'         => 'cancelled',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'supervisor1_id' => '2000018',   // Fatima Benbouzid-Si Tayeb
                'supervisor2_id' => '2000044',   // GHOMARI as co-supervisor
                'student1_id'    => '22/0006',   // Meriem Khelifa
                'student2_id'    => null,
                'type'           => 'thesis',
                'title'          => 'Decision Support System for Healthcare Management',
                'theme'          => 'Management des systèmes d\'information',
                'summary'        => 'A DSS to assist hospital administrators in resource allocation.',
                'key_words'      => 'decision support, healthcare, management, data analysis',
                'start_date'     => '2024-09-01',
                'prevented_date' => '2025-06-30',
                'real_end_date'  => null,
                'status'         => 'in_progress',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'supervisor1_id' => '2000097',   // KERMI Adel
                'supervisor2_id' => null,
                'student1_id'    => '19/0007',   // Hamza Terki
                'student2_id'    => null,
                'type'           => 'dissertation',
                'title'          => 'Image Segmentation Using Deep Convolutional Networks',
                'theme'          => 'Traitement et interpretation des images',
                'summary'        => 'Medical image segmentation using deep learning architectures.',
                'key_words'      => 'image segmentation, CNN, deep learning, medical imaging',
                'start_date'     => '2020-09-01',
                'prevented_date' => '2023-06-30',
                'real_end_date'  => '2023-07-10',
                'status'         => 'completed',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'supervisor1_id' => '2000020',   // BENATCHBA Karima
                'supervisor2_id' => null,
                'student1_id'    => '19/0008',   // Asma Rahmani
                'student2_id'    => null,
                'type'           => 'dissertation',
                'title'          => 'Swarm Intelligence for Large Scale Optimization',
                'theme'          => 'Optimisation',
                'summary'        => 'Swarm intelligence algorithms for large-scale combinatorial problems.',
                'key_words'      => 'swarm intelligence, optimization, PSO, combinatorial',
                'start_date'     => '2020-09-01',
                'prevented_date' => '2024-06-30',
                'real_end_date'  => null,
                'status'         => 'in_progress',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);
    }
}