<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\AktivitasDosenController;
use Illuminate\Http\Request;

// Test 1: Valid data
echo "Test 1: Valid data\n";
$request = new Request();
$request->merge(['dosen_id' => 1, 'jenis_aktivitas' => 'Mengajar', 'jumlah' => 10, 'honor_satuan' => 50000]);

$controller = new AktivitasDosenController();
try {
    $validated = $request->validate([
        'dosen_id' => 'required',
        'jenis_aktivitas' => 'required',
        'jumlah' => 'required|integer|min:1',
        'honor_satuan' => 'required|integer|min:10000',
    ]);
    $aktivitas = \App\Models\AktivitasDosen::create($validated);
    echo "Success: AktivitasDosen created with ID " . $aktivitas->id . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test 2: Invalid data - missing required field
echo "\nTest 2: Invalid data - missing dosen_id\n";
$request2 = new Request();
$request2->merge(['jenis_aktivitas' => 'Mengajar', 'jumlah' => 10, 'honor_satuan' => 50000]);

$controller2 = new AktivitasDosenController();
try {
    $response2 = $controller2->store($request2);
    echo "Unexpected success\n";
} catch (Exception $e) {
    echo "Expected error: " . $e->getMessage() . "\n";
}

// Test 3: Invalid data - jumlah not integer
echo "\nTest 3: Invalid data - jumlah not integer\n";
$request3 = new Request();
$request3->merge(['dosen_id' => 1, 'jenis_aktivitas' => 'Mengajar', 'jumlah' => 'ten', 'honor_satuan' => 50000]);

$controller3 = new AktivitasDosenController();
try {
    $response3 = $controller3->store($request3);
    echo "Unexpected success\n";
} catch (Exception $e) {
    echo "Expected error: " . $e->getMessage() . "\n";
}

// Test 4: Invalid data - honor_satuan below minimum
echo "\nTest 4: Invalid data - honor_satuan below minimum\n";
$request4 = new Request();
$request4->merge(['dosen_id' => 1, 'jenis_aktivitas' => 'Mengajar', 'jumlah' => 10, 'honor_satuan' => 5000]);

$controller4 = new AktivitasDosenController();
try {
    $response4 = $controller4->store($request4);
    echo "Unexpected success\n";
} catch (Exception $e) {
    echo "Expected error: " . $e->getMessage() . "\n";
}

// Test 5: Mass assignment attempt (should fail if extra fields)
echo "\nTest 5: Mass assignment attempt\n";
$request5 = new Request();
$request5->merge(['dosen_id' => 1, 'jenis_aktivitas' => 'Mengajar', 'jumlah' => 10, 'honor_satuan' => 50000, 'extra_field' => 'should not be assigned']);

$controller5 = new AktivitasDosenController();
try {
    $response5 = $controller5->store($request5);
    echo "Success: Redirect response. Checking database for extra field...\n";
    $aktivitas = \App\Models\AktivitasDosen::latest()->first();
    if ($aktivitas && isset($aktivitas->extra_field)) {
        echo "Mass assignment vulnerability detected!\n";
    } else {
        echo "No mass assignment vulnerability.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nTesting complete.\n";
