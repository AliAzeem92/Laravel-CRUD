<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Student;

try {
    $student = Student::create([
        'name' => 'Test Student',
        'class_name' => 'Test Class',
        'roll_number' => 'TST123'
    ]);
    
    echo "Created Student ID: " . $student->id . "\n";
    echo "ID Length: " . strlen($student->id) . "\n";
    
    if (strlen($student->id) == 7) {
        echo "VERIFICATION PASSED\n";
    } else {
        echo "VERIFICATION FAILED\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
