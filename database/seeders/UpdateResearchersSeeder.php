<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Researcher;
use Illuminate\Support\Facades\Hash;

class UpdateResearchersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $data = [
    ['last' => 'ARTABAZ', 'first' => 'Saliha', 'email' => 's_artabaz@esi.dz', 'degree' => 'Master', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'BOUKHEDIMI', 'first' => 'Sohila', 'email' => 's_boukhedimi@esi.dz', 'degree' => 'Master', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'BALLA', 'first' => 'Amar', 'email' => 'a_balla@esi.dz', 'degree' => "Docterat d'Etat", 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'BOUSAHA', 'first' => 'Rima', 'email' => 'r_bousaha@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'BENATCHBA', 'first' => 'Karima', 'email' => 'k_benatchba@esi.dz', 'degree' => "Docterat d'Etat", 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'BENBOUZID-SI TAYEB', 'first' => 'Fatima', 'email' => 'f_sitayeb@esi.dz', 'degree' => 'Docterat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'AMROUCHE', 'first' => 'Hakim', 'email' => 'h_amrouche@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'BESSEDIK', 'first' => 'Malika', 'email' => 'm_bessedik@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'DAHAMNI', 'first' => 'Foudil', 'email' => 'f_dahamni@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'DEKICHE', 'first' => 'Narimane', 'email' => 'n_dekichet@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'ZAKARIA', 'first' => 'chahinaz', 'email' => 'c_zakaria@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'BOUKHADRA', 'first' => 'Adel', 'email' => 'a_boukhadra@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'KECHIDE', 'first' => 'amine', 'email' => 'am_kechide@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'BOUSBIA', 'first' => 'Nabila', 'email' => 'n_bousbia@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'KHELIFATI', 'first' => 'Si larabi', 'email' => 's_khelifati@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'CHALAL', 'first' => 'Rachid', 'email' => 'r_chalal@esi.dz', 'degree' => "Docterat d'Etat", 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'DELLYS', 'first' => 'elhachmi', 'email' => 'el_dellys@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'FAYCEL', 'first' => 'Touka', 'email' => 't_facial@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'HAROUNE', 'first' => 'Hayet', 'email' => 'y_ghezal@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'GHOMARI', 'first' => 'Abdessamed Réda', 'email' => 'a_ghomari@esi.dz', 'degree' => "Docterat d'Etat", 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'HAMANI', 'first' => 'Nacer', 'email' => 'n_hamani@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'GUERROUT', 'first' => 'Elhachmi', 'email' => 'e_guerrout@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'HASSINII', 'first' => 'Sabrina', 'email' => 's_hassini@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'CHERID', 'first' => 'Nacera', 'email' => 'n_cherid@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'KERMI', 'first' => 'Adel', 'email' => 'a_kermi@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'KHALDI', 'first' => 'Amina', 'email' => 'fa_khaldi@esi.dz', 'degree' => 'Ing/Master', 'institution' => 'ESI', 'role' => 'phd_student'],
    ['last' => 'KHENFOUCI', 'first' => 'Yamina', 'email' => 'y_khenfouci@esi.dz', 'degree' => 'Ing/Master', 'institution' => 'USTHB', 'role' => 'phd_student'],
    ['last' => 'KHENIFAR', 'first' => 'Afra', 'email' => 'a_khenifar@esi.dz', 'degree' => 'Ing/Master', 'institution' => 'ESI', 'role' => 'phd_student'],
    ['last' => 'KOUDIL', 'first' => 'Mouloud', 'email' => 'm_koudil@esi.dz', 'degree' => "Docterat d'Etat", 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'MAHIOU', 'first' => 'Ramdane', 'email' => 'r_mahiou@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'MAOUCHE', 'first' => 'Hanane', 'email' => 'eh_maouche@esi.dz', 'degree' => 'Ing/Master', 'institution' => 'ESI', 'role' => 'phd_student'],
    ['last' => 'MOUMENI', 'first' => 'Chadia', 'email' => 'c_moumeni@esi.dz', 'degree' => 'Master', 'institution' => 'ESI', 'role' => 'phd_student'],
    ['last' => 'NADER', 'first' => 'Fahima', 'email' => 'f_nader@esi.dz', 'degree' => "Docterat d'Etat", 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'NADJEH', 'first' => 'Nibel', 'email' => 'n_nadjeh@esi.dz', 'degree' => 'Master', 'institution' => 'ESI', 'role' => 'phd_student'],
    ['last' => 'NAEM', 'first' => 'Mohammed Sharief Abdelrahman', 'email' => 'm_naem@esi.dz', 'degree' => 'Master', 'institution' => 'ESI', 'role' => 'phd_student'],
    ['last' => 'ABDELAOUI', 'first' => 'sabrina', 'email' => 's_abdelaoui@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'BELAHRECHE', 'first' => 'hakim', 'email' => 'h_belahreche@esi.dz', 'degree' => 'Doctorat', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'KHELOUAT', 'first' => 'Boualem', 'email' => 'b_khelouat@esi.dz', 'degree' => 'Master', 'institution' => 'ESI', 'role' => 'teacher_researcher'],
    ['last' => 'SADEG', 'first' => 'Souhila', 'email' => 's_sadeg@esi.dz', 'degree' => 'Ing/Master', 'institution' => 'ESI', 'role' => 'teacher_researcher']
];
    
        // step 1 : get all the researchers
    $researchers = Researcher::with('user')->orderBy('researcher_id') ->get();

    $count = min($researchers->count(), count($data));

    for ($i = 0; $i < $count; $i++) {

        $researcher = $researchers[$i];
        $item = $data[$i];

        $firstName = $item['first'];
        $lastName  = $item['last'];
        $fullName  = trim($lastName . ' ' . $firstName);
        $oldEmail = $researcher->email;
        $newEmail = $item['email'];

        // username logic
        $username = strtolower(str_replace([' ', '-'], '_', $lastName)). '_' . strtolower(str_replace([' ', '-'], '_', $firstName));

        // 1. Update researchers table
        $researcher->update([
            'full_name' => $fullName,
            'email' => $item['email'],
            'degree' => $item['degree'],
            'original_institution' => $item['institution'],
            'role' => $item['role'],
        ]);

        // 2. Update linked user (if exists)
        if ($researcher->user) {
            $researcher->user->update([
                'first_name' => $firstName,
                'last_name'  => $lastName,
                'username'   => $username,
                'email'      => $item['email'],
                'password'   => Hash::make('password'),
                'updated_at' => now(),
            ]);
        }
         $this->command->info("  [#" . ($i + 1) . "] {$fullName}: {$oldEmail} → {$newEmail}");
    }
     $this->command->info("\n✔ Done. {$count} researcher(s) updated.");
}
}
