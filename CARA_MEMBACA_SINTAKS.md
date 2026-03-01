# 📖 CARA MEMBACA SINTAKS PHP - Panduan Lengkap

## 🎯 Tujuan Dokumen

Dokumen ini membantu Anda memahami cara membaca dan menginterpretasi kode PHP, khususnya untuk pemula yang baru belajar programming.

---

## 1️⃣ Struktur Dasar PHP

### Tag PHP
```php
<?php
// Kode PHP di sini
?>
```

**Cara Baca:**
- `<?php` = Pembuka tag PHP (mulai kode PHP)
- `?>` = Penutup tag PHP (akhir kode PHP)
- Jika file hanya berisi PHP, `?>` tidak perlu ditulis

### Komentar
```php
// Ini komentar 1 baris

/* 
   Ini komentar
   multi baris
*/

/**
 * Ini komentar dokumentasi
 * Biasanya untuk menjelaskan fungsi
 */
```

**Cara Baca:**
- Komentar = catatan untuk programmer, tidak dijalankan
- `//` = komentar 1 baris
- `/* */` = komentar multi baris

---

## 2️⃣ Variable & Tipe Data

### Variable
```php
$nama = "John";
$umur = 25;
$aktif = true;
```

**Cara Baca:**
- `$` = tanda variable di PHP
- `$nama` = variable bernama "nama"
- `=` = operator assignment (isi variable dengan nilai)
- `;` = akhir statement (wajib!)

### Tipe Data
```php
$string = "Hello";        // String (teks)
$integer = 123;           // Integer (angka bulat)
$float = 12.5;            // Float (angka desimal)
$boolean = true;          // Boolean (true/false)
$array = [1, 2, 3];       // Array (kumpulan data)
$null = null;             // Null (tidak ada nilai)
```

**Cara Baca:**
- Setiap variable punya tipe data
- PHP otomatis mendeteksi tipe data (dynamic typing)

---

## 3️⃣ Operator

### Operator Aritmatika
```php
$a = 10 + 5;   // Penjumlahan = 15
$b = 10 - 5;   // Pengurangan = 5
$c = 10 * 5;   // Perkalian = 50
$d = 10 / 5;   // Pembagian = 2
$e = 10 % 3;   // Modulo (sisa bagi) = 1
```

### Operator Perbandingan
```php
$a == $b   // Sama dengan (nilai)
$a === $b  // Identik (nilai dan tipe)
$a != $b   // Tidak sama dengan
$a !== $b  // Tidak identik
$a > $b    // Lebih besar
$a < $b    // Lebih kecil
$a >= $b   // Lebih besar atau sama dengan
$a <= $b   // Lebih kecil atau sama dengan
```

**Cara Baca:**
- `==` vs `===`: 
  - `5 == "5"` → true (nilai sama)
  - `5 === "5"` → false (tipe berbeda)

### Operator Logika
```php
$a && $b   // AND (keduanya harus true)
$a || $b   // OR (salah satu true)
!$a        // NOT (kebalikan)
```

**Contoh:**
```php
if ($umur >= 18 && $aktif == true) {
    // Jika umur >= 18 DAN aktif = true
}
```

---

## 4️⃣ Conditional (If-Else)

### If Statement
```php
if (kondisi) {
    // Jalankan jika kondisi true
}
```

**Cara Baca:**
1. Cek kondisi di dalam `()`
2. Jika true, jalankan kode di dalam `{}`
3. Jika false, skip

### If-Else
```php
if (kondisi) {
    // Jalankan jika true
} else {
    // Jalankan jika false
}
```

### If-Elseif-Else
```php
if (kondisi1) {
    // Jalankan jika kondisi1 true
} elseif (kondisi2) {
    // Jalankan jika kondisi2 true
} else {
    // Jalankan jika semua false
}
```

**Contoh Nyata:**
```php
$nilai = 85;

if ($nilai >= 90) {
    echo "A";
} elseif ($nilai >= 80) {
    echo "B";  // Ini yang dijalankan
} elseif ($nilai >= 70) {
    echo "C";
} else {
    echo "D";
}
```

**Cara Baca:**
1. Cek `$nilai >= 90` → false, lanjut
2. Cek `$nilai >= 80` → true, jalankan `echo "B"`
3. Stop, tidak cek kondisi berikutnya

---

## 5️⃣ Switch Case

```php
switch ($variable) {
    case 'nilai1':
        // Jalankan jika $variable == 'nilai1'
        break;
    case 'nilai2':
        // Jalankan jika $variable == 'nilai2'
        break;
    default:
        // Jalankan jika tidak ada yang match
        break;
}
```

**Contoh Nyata:**
```php
$page = 'login';

switch ($page) {
    case 'home':
        echo "Halaman Home";
        break;
    case 'login':
        echo "Halaman Login";  // Ini yang dijalankan
        break;
    case 'register':
        echo "Halaman Register";
        break;
    default:
        echo "404 Not Found";
        break;
}
```

**Cara Baca:**
1. Ambil nilai `$page` = 'login'
2. Cek `case 'home'` → tidak match, lanjut
3. Cek `case 'login'` → match! Jalankan kode
4. `break` → keluar dari switch

**Penting:** `break` wajib! Jika tidak ada, akan lanjut ke case berikutnya.

---

## 6️⃣ Loop (Perulangan)

### For Loop
```php
for ($i = 0; $i < 5; $i++) {
    echo $i;
}
```

**Cara Baca:**
1. `$i = 0` → Inisialisasi (mulai dari 0)
2. `$i < 5` → Kondisi (ulangi selama $i < 5)
3. `$i++` → Increment (tambah $i setiap loop)

**Output:** 0 1 2 3 4

### While Loop
```php
$i = 0;
while ($i < 5) {
    echo $i;
    $i++;
}
```

**Cara Baca:**
1. Cek kondisi `$i < 5`
2. Jika true, jalankan kode
3. Ulangi dari step 1

### Foreach Loop
```php
$arr = [1, 2, 3, 4, 5];

foreach ($arr as $item) {
    echo $item;
}
```

**Cara Baca:**
1. Ambil setiap elemen dari `$arr`
2. Simpan ke variable `$item`
3. Jalankan kode
4. Ulangi untuk elemen berikutnya

**Dengan Key:**
```php
$user = ['name' => 'John', 'age' => 25];

foreach ($user as $key => $value) {
    echo "$key: $value";
}
```

**Output:** 
```
name: John
age: 25
```

---

## 7️⃣ Function (Fungsi)

### Deklarasi Function
```php
function namaFungsi($parameter1, $parameter2) {
    // Kode di sini
    return $hasil;
}
```

**Cara Baca:**
1. `function` = keyword untuk membuat fungsi
2. `namaFungsi` = nama fungsi (bebas)
3. `($parameter1, $parameter2)` = input fungsi
4. `return` = output fungsi

### Contoh Nyata
```php
function tambah($a, $b) {
    $hasil = $a + $b;
    return $hasil;
}

$total = tambah(5, 3);  // $total = 8
echo $total;
```

**Cara Baca:**
1. Definisi fungsi `tambah` dengan 2 parameter
2. Panggil fungsi: `tambah(5, 3)`
3. `$a = 5`, `$b = 3`
4. Hitung `$hasil = 5 + 3 = 8`
5. Return `8`
6. Simpan ke `$total`

### Function Tanpa Return
```php
function sapa($nama) {
    echo "Halo, $nama!";
}

sapa("John");  // Output: Halo, John!
```

---

## 8️⃣ Array

### Array Indexed
```php
$buah = ['Apel', 'Jeruk', 'Mangga'];

echo $buah[0];  // Apel
echo $buah[1];  // Jeruk
echo $buah[2];  // Mangga
```

**Cara Baca:**
- Index dimulai dari 0
- `$buah[0]` = elemen pertama

### Array Associative
```php
$user = [
    'name' => 'John',
    'age' => 25,
    'email' => 'john@example.com'
];

echo $user['name'];   // John
echo $user['age'];    // 25
```

**Cara Baca:**
- `'name' => 'John'` → key 'name' punya value 'John'
- `=>` = operator untuk mapping key-value

### Array Multi-Dimensi
```php
$users = [
    ['name' => 'John', 'age' => 25],
    ['name' => 'Jane', 'age' => 23]
];

echo $users[0]['name'];  // John
echo $users[1]['age'];   // 23
```

**Cara Baca:**
- `$users[0]` = array pertama
- `$users[0]['name']` = key 'name' dari array pertama

---

## 9️⃣ MySQLi Prepared Statement

### Struktur Lengkap
```php
// 1. PREPARE - Siapkan query
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");

// 2. BIND - Ikat parameter
mysqli_stmt_bind_param($stmt, "i", $userId);

// 3. EXECUTE - Jalankan query
mysqli_stmt_execute($stmt);

// 4. GET RESULT - Ambil hasil
$result = mysqli_stmt_get_result($stmt);

// 5. FETCH - Ambil data
$user = mysqli_fetch_assoc($result);

// 6. CLOSE - Tutup statement
mysqli_stmt_close($stmt);
```

### Cara Baca Step by Step

#### Step 1: Prepare
```php
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
```

**Baca:**
- `mysqli_prepare()` = fungsi untuk prepare statement
- `$conn` = koneksi database
- `"SELECT * FROM users WHERE id = ?"` = query template
- `?` = placeholder untuk parameter
- `$stmt` = statement object (hasil prepare)

#### Step 2: Bind Parameter
```php
mysqli_stmt_bind_param($stmt, "i", $userId);
```

**Baca:**
- `mysqli_stmt_bind_param()` = fungsi untuk bind parameter
- `$stmt` = statement yang sudah di-prepare
- `"i"` = tipe data parameter (i=integer, s=string, d=double, b=blob)
- `$userId` = nilai parameter yang akan dimasukkan ke `?`

**Contoh dengan Multiple Parameter:**
```php
mysqli_stmt_bind_param($stmt, "iss", $userId, $title, $description);
```

**Baca:**
- `"iss"` = 3 parameter: integer, string, string
- Parameter 1 (`$userId`) → integer
- Parameter 2 (`$title`) → string
- Parameter 3 (`$description`) → string

#### Step 3: Execute
```php
mysqli_stmt_execute($stmt);
```

**Baca:**
- Jalankan query yang sudah di-prepare dan di-bind
- Parameter otomatis dimasukkan ke placeholder `?`

#### Step 4: Get Result (untuk SELECT)
```php
$result = mysqli_stmt_get_result($stmt);
```

**Baca:**
- Ambil hasil query SELECT
- `$result` = result object

#### Step 5: Fetch Data
```php
// Fetch 1 baris
$user = mysqli_fetch_assoc($result);

// Fetch semua baris
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);
```

**Baca:**
- `mysqli_fetch_assoc()` = ambil 1 baris sebagai associative array
- `mysqli_fetch_all()` = ambil semua baris sekaligus
- `MYSQLI_ASSOC` = format associative array

#### Step 6: Close
```php
mysqli_stmt_close($stmt);
```

**Baca:**
- Tutup statement untuk free memory

### Contoh Lengkap dengan Penjelasan

```php
// Ambil user berdasarkan username
function getUserByUsername($username) {
    global $conn;  // Gunakan variable global $conn
    
    // 1. Prepare query dengan placeholder ?
    $stmt = mysqli_prepare($conn, "SELECT id, username, email FROM users WHERE username = ?");
    
    // 2. Bind parameter
    //    "s" = string (karena username adalah string)
    //    $username = nilai yang akan dimasukkan ke ?
    mysqli_stmt_bind_param($stmt, "s", $username);
    
    // 3. Execute query
    mysqli_stmt_execute($stmt);
    
    // 4. Ambil hasil query
    $result = mysqli_stmt_get_result($stmt);
    
    // 5. Fetch 1 baris data
    //    Hasilnya: ['id' => 1, 'username' => 'john', 'email' => 'john@example.com']
    $user = mysqli_fetch_assoc($result);
    
    // 6. Tutup statement
    mysqli_stmt_close($stmt);
    
    // 7. Return hasil
    return $user;
}

// Cara pakai:
$user = getUserByUsername('john');
echo $user['email'];  // john@example.com
```

---

## 🔟 Include & Require

### Include
```php
include 'file.php';
include_once 'file.php';
```

**Cara Baca:**
- `include` = masukkan kode dari file lain
- `include_once` = include hanya 1x (meskipun dipanggil berkali-kali)
- Jika file tidak ada, muncul WARNING (tapi script tetap jalan)

### Require
```php
require 'file.php';
require_once 'file.php';
```

**Cara Baca:**
- `require` = sama seperti include, tapi WAJIB ada
- `require_once` = require hanya 1x
- Jika file tidak ada, muncul FATAL ERROR (script berhenti)

**Kapan Pakai Apa?**
- `require` → untuk file penting (database, config)
- `include` → untuk file optional (template, widget)

---

## 1️⃣1️⃣ Global Variable

```php
$conn = mysqli_connect(...);  // Variable global

function getUser() {
    global $conn;  // Akses variable global
    // Sekarang bisa pakai $conn
}
```

**Cara Baca:**
- Variable di luar function = global scope
- Variable di dalam function = local scope
- `global $conn` = akses variable global dari dalam function

---

## 1️⃣2️⃣ Ternary Operator

```php
$hasil = (kondisi) ? 'jika true' : 'jika false';
```

**Contoh:**
```php
$umur = 20;
$status = ($umur >= 18) ? 'Dewasa' : 'Anak-anak';
echo $status;  // Dewasa
```

**Cara Baca:**
1. Cek kondisi `$umur >= 18`
2. Jika true → return 'Dewasa'
3. Jika false → return 'Anak-anak'

**Sama dengan:**
```php
if ($umur >= 18) {
    $status = 'Dewasa';
} else {
    $status = 'Anak-anak';
}
```

---

## 1️⃣3️⃣ Null Coalescing Operator

```php
$nilai = $variable ?? 'default';
```

**Contoh:**
```php
$nama = $_GET['nama'] ?? 'Guest';
```

**Cara Baca:**
1. Cek apakah `$_GET['nama']` ada dan tidak null
2. Jika ada → gunakan nilainya
3. Jika tidak ada → gunakan 'Guest'

**Sama dengan:**
```php
if (isset($_GET['nama'])) {
    $nama = $_GET['nama'];
} else {
    $nama = 'Guest';
}
```

---

## 1️⃣4️⃣ Arrow Function (PHP 7.4+)

```php
$tambah = fn($a, $b) => $a + $b;
echo $tambah(5, 3);  // 8
```

**Cara Baca:**
- `fn` = keyword untuk arrow function
- `($a, $b)` = parameter
- `=>` = return (otomatis)
- `$a + $b` = expression yang di-return

**Sama dengan:**
```php
function tambah($a, $b) {
    return $a + $b;
}
```

---

## 1️⃣5️⃣ Spread Operator

```php
$arr1 = [1, 2, 3];
$arr2 = [4, 5, 6];
$merged = [...$arr1, ...$arr2];
// Hasil: [1, 2, 3, 4, 5, 6]
```

**Cara Baca:**
- `...` = spread operator
- `...$arr1` = "buka" array dan ambil semua elemennya

---

## 💡 Tips Membaca Kode

### 1. Baca dari Atas ke Bawah
```php
$a = 5;        // Step 1: $a = 5
$b = 10;       // Step 2: $b = 10
$c = $a + $b;  // Step 3: $c = 5 + 10 = 15
echo $c;       // Step 4: Tampilkan 15
```

### 2. Ikuti Alur Function Call
```php
// 1. Mulai dari sini
$result = calculate(5, 3);

// 2. Masuk ke function
function calculate($a, $b) {
    return $a + $b;  // 3. Return 8
}

// 4. $result = 8
echo $result;  // 5. Tampilkan 8
```

### 3. Trace Variable
```php
$x = 5;           // $x = 5
$x = $x + 3;      // $x = 5 + 3 = 8
$x = $x * 2;      // $x = 8 * 2 = 16
echo $x;          // 16
```

### 4. Baca Error Message
```
Parse error: syntax error, unexpected '}' in file.php on line 25
```

**Cara Baca:**
- `Parse error` = jenis error
- `syntax error` = kesalahan sintaks
- `unexpected '}'` = ada `}` yang tidak seharusnya
- `line 25` = di baris 25

**Solusi:** Cek baris 25, mungkin kurang `{` atau ada `}` berlebih

---

## 🎯 Latihan Membaca Kode

### Latihan 1
```php
$nilai = 75;
if ($nilai >= 80) {
    echo "A";
} elseif ($nilai >= 70) {
    echo "B";
} else {
    echo "C";
}
```

**Pertanyaan:** Apa output-nya?
**Jawaban:** B (karena 75 >= 70)

### Latihan 2
```php
function kali($a, $b) {
    return $a * $b;
}

$hasil = kali(4, 5);
echo $hasil + 10;
```

**Pertanyaan:** Apa output-nya?
**Jawaban:** 30 (4 * 5 = 20, 20 + 10 = 30)

### Latihan 3
```php
$arr = [1, 2, 3, 4, 5];
$total = 0;

foreach ($arr as $item) {
    $total = $total + $item;
}

echo $total;
```

**Pertanyaan:** Apa output-nya?
**Jawaban:** 15 (1+2+3+4+5)

---

**Selamat belajar! Semakin sering membaca kode, semakin mudah memahaminya! 🚀**
