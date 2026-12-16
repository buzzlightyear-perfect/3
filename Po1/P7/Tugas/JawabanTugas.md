# Jawaban Tugas Modul 7

## Tugas VII-1
`i` tetap bernilai **10**.

`i` bertipe `int` (primitif) sehingga dikirim ke method `test` **by value**: yang dikirim
hanya salinan nilainya. Di dalam `test`, parameter `j` diubah menjadi 33, tetapi `j` adalah
variabel milik method `test` sendiri. Setelah method selesai, salinan itu dibuang dan `i`
di `main` tidak tersentuh.

## Tugas VII-2
`ages` berubah dari `{10, 11, 12}` menjadi **`{50, 51, 52}`**.

Array adalah objek. Variabel `ages` menyimpan **referensi** (alamat) ke objek array, sehingga
saat dikirim ke method `test`, yang dikirim adalah referensi yang sama (by reference). Di
dalam `test`, `arr[i] = i + 50` mengubah isi array yang ditunjuk referensi tersebut. Karena
`arr` dan `ages` menunjuk objek yang sama, perubahan terlihat di `main`.

## Tugas VII.1-3
1. Operator `==` pada objek membandingkan **identitas/alamat referensi**: apakah kedua
   variabel menunjuk objek yang sama di memori. Pada tipe primitif, `==` membandingkan nilai.
2. `==` membandingkan referensi (objek yang sama?), sedangkan `equals()` membandingkan
   **isi/nilai** objek (untuk `String`, isi teksnya).
3. Hasil analisa:
   - `str2 = str1` -> `str1 == str2` bernilai `true` karena keduanya menunjuk objek yang sama.
   - `str2 = new String(str1)` -> `str1 == str2` bernilai `false` karena `new` membuat objek
     baru di memori, walaupun isi teksnya sama.
   - `str1.equals(str2)` bernilai `true` karena isi teks kedua objek sama.

## Tugas VII-8
1. Hasil kompilasi **gagal (error)**.

   Jika semua atribut `Elevator` diubah menjadi `private`, kelas `ElevatorTest` tidak bisa
   lagi mengakses atribut tersebut secara langsung, misalnya baris:
   ```java
   myElevator.setFloor(myElevator.TOP_FLOOR);
   ```
   akan menghasilkan error seperti:
   ```
   error: TOP_FLOOR has private access in Elevator
   ```
   Atribut `doorOpen`, `currentFloor`, `TOP_FLOOR`, dan `BOTTOM_FLOOR` juga tidak dapat
   dibaca/ditulis langsung dari luar kelas.

2. Perbaikannya: tambahkan method `public` sebagai jembatan akses (getter/setter) di
   `Elevator`, lalu ubah `ElevatorTest` agar memakai method tersebut, bukan atribut langsung.
   Contoh: `getTopFloor()`, `getBottomFloor()`, `getFloor()`, `checkDoorStatus()`.
   Implementasi ada di `ElevatorEncapsulated.java` + `ElevatorTestEncapsulated.java`.
