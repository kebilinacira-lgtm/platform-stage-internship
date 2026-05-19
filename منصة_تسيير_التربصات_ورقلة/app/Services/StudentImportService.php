<?php

namespace App\Services;

use App\Models\Student;
use Illuminate\Support\Facades\DB;

class StudentImportService {
    public function importFromCsv(string $filePath): array {
        $importedCount = 0;
        $updatedCount = 0;
        
        if (($handle = fopen($filePath, "r")) !== FALSE) {
            $headers = fgetcsv($handle, 1000, ",");
            
            // Find indexes based on your exact CSV layout
            // "Mat. Etudiant" or "Matricule", "اللقب", "الإسم", "specialité", "المستوى"
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                // Mapping using fallback index checks or direct mapping
                $matricule = trim($data[3] ?? ''); // Mat. Etudiant is 4th column index 3
                $nomAr = trim($data[49] ?? '');    // اللقب
                $prenomAr = trim($data[50] ?? ''); // الإسم
                $specialite = trim($data[21] ?? 'رياضيات و إعلام آلي'); // specialité
                $niveau = trim($data[65] ?? 'L1');     // المستوى
                
                if (empty($matricule)) continue;

                $student = Student::updateOrCreate(
                    ['matricule' => $matricule],
                    [
                        'nom_ar' => $nomAr,
                        'prenom_ar' => $prenomAr,
                        'specialite' => $specialite,
                        'niveau' => $niveau
                    ]
                );

                if ($student->wasRecentlyCreated) $importedCount++;
                else $updatedCount++;
            }
            fclose($handle);
        }
        return ['imported' => $importedCount, 'updated' => $updatedCount];
    }
}
