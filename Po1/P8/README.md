# Modul VIII — Membuat Kelas (PO1)

Source code hasil transkripsi Modul 8 PO1 di folder program, dan penyelesaian
tugasnya di folder `Tugas/`.

## Struktur

| Folder | Isi | Keterangan |
|---|---|---|
| `StudentRecord/` | `StudentRecord.java`, `StudentRecordExample.java`, `StudentRecordExample2.java` | Program VIII-1 s.d. VIII-4 apa adanya dari modul (masih ada TODO) |
| `Package/schoolClasses/` | `StudentRecord.java` | Program VIII-5, package `schoolClasses` |
| `Package/` | `SchoolClassesTest.java` | **Tugas VIII-5**: class yang meng-import `schoolClasses.StudentRecord` |
| `Elevator/` | `PublicElevator.java`, `PublicElevatorTest.java` | Program VIII-6, VIII-7 |
| `ElevatorPrivate/` | `PrivateElevator1.java`, `PrivateElevator1Test.java` | Program VIII-8, VIII-9 (test gagal kompilasi, itu materi modul) |
| `Shirt/` | `PrivateShirt1.java`, `PrivateShirt1Test.java`, `PrivateShirt2.java`, `PrivateShirt2Test.java` | Program VIII-10 s.d. VIII-13 (TODO tugas) |
| `Tugas/` | 8 file lengkap + test | **Semua tugas sudah dikerjakan** |

## Penyelesaian tugas

| Tugas | File | Isi |
|---|---|---|
| VIII.1-2 | `Tugas/StudentRecordLengkap.java`, `Tugas/StudentRecordExampleLengkap.java` | 5 konstruktor overloading (default, `String`, `String,String`, `double,double,double`, `String,char`), counter `STUDENTCOUNT`, 2 siswa lain dilengkapi |
| VIII.3 | `Tugas/StudentRecordLengkap.java` | Seluruh getter/setter (`address`, `age`, `mathGrade`, `englishGrade`, `scienceGrade`, `average`, `jenisKelamin`), method `getTotal()`, overload `print` |
| VIII.4 | `Tugas/StudentRecordExample2Lengkap.java` | Seluruh konstruktor baru dipakai; variabel jenis kelamin `M` ditambahkan |
| VIII-5 | `Package/SchoolClassesTest.java` | `import schoolClasses.StudentRecord;` lalu objek dipakai |
| VIII-9 | `Tugas/PrivateElevator1Encapsulated.java` + test | Field private, method `bukaPintu()`, `tutupPintu()`, `naikLantai()`, `turunLantai()`, `keLantai()`, `tambahBerat()` dengan validasi kapasitas/lantai |
| VIII-10 | `Tugas/PrivateShirt1Lengkap.java` + test | Getter/setter `idBaju`, `keterangan`, `harga`, `jmlStok` (tanpa validasi) |
| VIII-12 | `Tugas/PrivateShirt2Lengkap.java` + test | Getter/setter lengkap + validasi (`kodeWarna` R/G/B/U, harga & stok tidak negatif, id > 0, keterangan tidak kosong) |

## Kompilasi dan jalan

```bash
cd Tugas && javac *.java
java StudentRecordExampleLengkap        # Anna / Beah / Cris / Count=3
java StudentRecordExample2Lengkap       # Count=7, rata-rata 91.83, total 275.5
java PrivateElevator1EncapsulatedTest
java PrivateShirt1LengkapTest
java PrivateShirt2LengkapTest

cd Package && javac schoolClasses/*.java SchoolClassesTest.java && java SchoolClassesTest
```

Folder program asli juga bisa dikompilasi sendiri (`Elevator`, `Shirt`), kecuali
`StudentRecordExample2` (butuh konstruktor yang jadi tugas) dan
`PrivateElevator1Test` (sengaja mengakses field private).

## Catatan transkripsi

- Program VIII-4 memakai nama class `StudentRecordExample` (sama dengan VIII-2), di folder program diganti `StudentRecordExample2`.
- Modul menulis `studentCount` / `getStudentRecord()`, sedangkan VIII-2 memanggil `getStudentCount()`. Diseragamkan menjadi `STUDENTCOUNT` / `getStudentCount()`.
- `setName('Anna')` dan `setAge("15")` di modul bertipe salah; diubah ke `setName("Anna")` dan `setAge(15)`.
- Baris `recordAnna.print(...)` di VIII-4 adalah sisa modul; diganti memakai `annaRecord`.
