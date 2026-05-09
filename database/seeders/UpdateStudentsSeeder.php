<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class UpdateStudentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // List of 30 girls and 30 boys (60 total) Algerian names
        $data = [
    // Girls (30)
    ['first' => 'Lydia', 'last' => 'TOUADI', 'email' => 'lydia.touadi@esi.dz'],
    ['first' => 'Sirine', 'last' => 'LALLALI', 'email' => 'sirine.lallali@esi.dz'],
    ['first' => 'Yasmine', 'last' => 'BOUZNADA', 'email' => 'yasmine.bouznada@esi.dz'],
    ['first' => 'Meriem', 'last' => 'LAMRI', 'email' => 'meriem.lamri@esi.dz'],
    ['first' => 'Ilham', 'last' => 'KHENE', 'email' => 'ilham.khene@esi.dz'],
    ['first' => 'Ines', 'last' => 'HADJADJ', 'email' => 'ines.hadjadj@esi.dz'],
    ['first' => 'Meriem', 'last' => 'BENZAID', 'email' => 'meriem.benzaid@esi.dz'],
    ['first' => 'Hana', 'last' => 'GHERBI', 'email' => 'hana.gherbi@esi.dz'],
    ['first' => 'Malak', 'last' => 'BELHADJ', 'email' => 'malak.belhadj@esi.dz'],
    ['first' => 'Sofia', 'last' => 'RAMDANE', 'email' => 'sofia.ramdane@esi.dz'],
    ['first' => 'Lamia', 'last' => 'BENSAID', 'email' => 'lamia.bensaid@esi.dz'],
    ['first' => 'Amina', 'last' => 'SEKHRI', 'email' => 'amina.sekhri@esi.dz'],
    ['first' => 'Wissem', 'last' => 'LOUNIS', 'email' => 'wissem.lounis@esi.dz'],
    ['first' => 'Imane', 'last' => 'KOULOUGHLI', 'email' => 'imane.kouloughli@esi.dz'],
    ['first' => 'Asma', 'last' => 'FERHAT', 'email' => 'asma.ferhat@esi.dz'],
    ['first' => 'Rania', 'last' => 'BOUCHERIT', 'email' => 'rania.boucherit@esi.dz'],
    ['first' => 'Siham', 'last' => 'MIMOUNI', 'email' => 'siham.mimouni@esi.dz'],
    ['first' => 'Nadia', 'last' => 'BENYAHIA', 'email' => 'nadia.benyahia@esi.dz'],
    ['first' => 'Hanane', 'last' => 'ABDELI', 'email' => 'hanane.abdel@esi.dz'],
    ['first' => 'Kenza', 'last' => 'BENMOHMED', 'email' => 'kenza.benmohmed@esi.dz'],
    ['first' => 'Sabrina', 'last' => 'HADDAF', 'email' => 'sabrina.haddaf@esi.dz'],
    ['first' => 'Mouna', 'last' => 'DAHMANE', 'email' => 'mouna.dahmane@esi.dz'],
    ['first' => 'Nesrine', 'last' => 'KHELIFA', 'email' => 'nesrine.khelifa@esi.dz'],
    ['first' => 'Djahida', 'last' => 'MOKHTARI', 'email' => 'djahida.mokhtari@esi.dz'],
    ['first' => 'Radia', 'last' => 'BENNAMANE', 'email' => 'radia.bennamane@esi.dz'],
    ['first' => 'Feriel', 'last' => 'BELAID', 'email' => 'feriel.belaid@esi.dz'],
    ['first' => 'Sonia', 'last' => 'HAMMADI', 'email' => 'sonia.hammadi@esi.dz'],
    ['first' => 'Salima', 'last' => 'ZERROUKI', 'email' => 'salima.zerrouki@esi.dz'],
    ['first' => 'Nawel', 'last' => 'BENNABI', 'email' => 'nawel.bennabi@esi.dz'],
    ['first' => 'Myriam', 'last' => 'DERRADJI', 'email' => 'myriam.derradji@esi.dz'],
    
    // Boys (30)
    ['first' => 'Mohamed', 'last' => 'BENSAID', 'email' => 'mohamed.bensaid@esi.dz'],
    ['first' => 'Ahmed', 'last' => 'BELKACEMI', 'email' => 'ahmed.belkacemi@esi.dz'],
    ['first' => 'Youcef', 'last' => 'KHELIFI', 'email' => 'youcef.khelifi@esi.dz'],
    ['first' => 'Karim', 'last' => 'HADJADJ', 'email' => 'karim.hadjadj@esi.dz'],
    ['first' => 'Amine', 'last' => 'MOKHTARI', 'email' => 'amine.mokhtari@esi.dz'],
    ['first' => 'Reda', 'last' => 'BENYAHIA', 'email' => 'reda.benyahia@esi.dz'],
    ['first' => 'Sofiane', 'last' => 'BOUDIAF', 'email' => 'sofiane.boudiaf@esi.dz'],
    ['first' => 'Omar', 'last' => 'RAMDANE', 'email' => 'omar.ramdane@esi.dz'],
    ['first' => 'Mehdi', 'last' => 'SAIDI', 'email' => 'mehdi.saidi@esi.dz'],
    ['first' => 'Hamza', 'last' => 'BENALI', 'email' => 'hamza.benali@esi.dz'],
    ['first' => 'Yacine', 'last' => 'FERHAT', 'email' => 'yacine.ferhat@esi.dz'],
    ['first' => 'Abdelkader', 'last' => 'KADRI', 'email' => 'abdelkader.kadri@esi.dz'],
    ['first' => 'Rayan', 'last' => 'SEKHRI', 'email' => 'rayan.sekhri@esi.dz'],
    ['first' => 'Zakaria', 'last' => 'LOUNIS', 'email' => 'zakaria.lounis@esi.dz'],
    ['first' => 'Ilyes', 'last' => 'BOUCHERIT', 'email' => 'ilyes.boucherit@esi.dz'],
    ['first' => 'Adam', 'last' => 'MIMOUNI', 'email' => 'adam.mimouni@esi.dz'],
    ['first' => 'Fares', 'last' => 'GHERBI', 'email' => 'fares.gherbi@esi.dz'],
    ['first' => 'Nassim', 'last' => 'BENZAID', 'email' => 'nassim.benzaid@esi.dz'],
    ['first' => 'Imad', 'last' => 'KOULOUGHLI', 'email' => 'imad.kouloughli@esi.dz'],
    ['first' => 'Anis', 'last' => 'BELHADJ', 'email' => 'anis.belhadj@esi.dz'],
    ['first' => 'Hichem', 'last' => 'MERAD', 'email' => 'hichem.merad@esi.dz'],
    ['first' => 'Rachid', 'last' => 'BENSAID', 'email' => 'rachid.bensaid@esi.dz'],
    ['first' => 'Djamel', 'last' => 'HADDAF', 'email' => 'djamel.haddaf@esi.dz'],
    ['first' => 'Salim', 'last' => 'DAHMANE', 'email' => 'salim.dahmane@esi.dz'],
    ['first' => 'Walid', 'last' => 'KHELIFA', 'email' => 'walid.khelifa@esi.dz'],
    ['first' => 'Sami', 'last' => 'BENNAMANE', 'email' => 'sami.bennamane@esi.dz'],
    ['first' => 'Mourad', 'last' => 'BELAID', 'email' => 'mourad.belaid@esi.dz'],
    ['first' => 'Tahar', 'last' => 'HAMMADI', 'email' => 'tahar.hammadi@esi.dz'],
    ['first' => 'Lyès', 'last' => 'ZERROUKI', 'email' => 'lyes.zerrouki@esi.dz'],
    ['first' => 'Hocine', 'last' => 'BENNABI', 'email' => 'hocine.bennabi@esi.dz'],
    ];
        
        // step 1 : get all the students
        $students = Student::orderBy('id')->get();
        
        $count = min($students->count(), count($data));
        
        for ($i = 0; $i < $count; $i++) {
            $student = $students[$i];
            $item = $data[$i];
            
            $firstName = $item['first'];
            $lastName = $item['last'];
            $fullName = trim($firstName . ' ' . $lastName);
            $oldEmail = $student->email;
            $newEmail = $item['email'];
            
            // 1. Update students table
            $student->update([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $newEmail,
            ]);
            
            $this->command->info("  [#" . ($i + 1) . "] {$fullName}: {$oldEmail} → {$newEmail}");
        }
        
        $this->command->info("\n✔ Done. {$count} student(s) updated.");
    }
}