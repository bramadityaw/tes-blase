# Aturan Umum Interaksi dengan Database
Semua tabel memiliki id UUID dan setiap kolom tidak dihapus secara permanen (soft deletes).
Harap semua interaksi dengan tabel database dilakukan melalui model Eloquent.
Semua model Eloquent di codebase ini diturunkan oleh App\Models\Model, bukan yang diberikan oleh Illuminate.

# UserSeeder
Disediakan class Seeder yang akan membuat akun dummy yang dapat digunakan untuk testing. Password setiap akun dummy memiliki format sesuai role user sebagai berikut.
| role             | password              |
| ---------------- | --------------------- |
| admin/superadmin | "pw_" . $username     |
| employee         | $username . "_employ" |
| supervisor       | $username . "_super"  |

# User dan Role
Untuk menekankan "_type safety_", setiap role didefinisikan oleh _backed enum_ App\UserRole. Dalam skema migration, property ini diimplementasi dengan kolom enum `role` yang hanya dapat diisi oleh backing value App\UserRole.

Setiap role memiliki model yang merupakan subclass dari User. Setiap subclass mengimplementasikan kumpulan method yang berbeda-beda yang mencerminkan proses bisnis. Untuk mengubah instance User biasa (seperti yang disediakan oleh facade `Auth::user()`) menjadi subclass-nya, dapat memanggil method `into()` yang akan memanggil method `find` dari subclass yang.

Untuk membuat role baru, perlu menambahkan case ke UserRole, membuat class turunan User, dan mengupdate kolom role dengan nilai UserRole baru.

# Testing
Untuk menjaga agar codebase dapat dipelihara secara berkelanjutan, setiap fitur yang dibuat harap dibarengi dengan tes yang
menguji fitur tersebut. Rob Pike (pemrakarsa UTF-8 dan bahasa Go) menekankan pentingnya testing dalam [kuliahnya mengenai
Software Engineering](https://www.youtube.com/watch?v=SlasmhEcXDo&t=5126s).

Laravel telah menyediakan fitur testing yang memadai. Repository ini juga menyediakan GitHub workflow yang menguji
keseluruhan aplikasi setiap _push_. Harap dimanfaatkan sebaik-baiknya.

## Unit Testing
Fungsi yang tidak bergantung dengan database atau service Laravel lainnya diuji dengan menggunakan library property-based
testing bernama Eris. Library ini men-generate input uji dengan _range_ seluas mungkin, yang membantu memfokuskan
pengujian kepada sifat fungsi yang diuji dan menemukan _edge case_.
