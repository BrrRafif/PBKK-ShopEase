# ShopEase – Pertemuan 10: Router, Controller, dan View
## Cara memasang
1. Buat project baru:
   ```bash
   composer create-project codeigniter4/appstarter shopease
   cd shopease
   ```
2. Salin folder `app/` dan `public/` dari paket ini ke project. Timpa file yang sama.
3. Hapus file bawaan yang tidak dipakai:
   - `app/Controllers/Home.php`
   - `app/Views/welcome_message.php`
4. Salin `env` menjadi `.env`, lalu isi:
   ```
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'
   app.indexPage = ''
   ```
5. Jalankan `php spark serve`, lalu buka http://localhost:8080
6. Cek daftar route dengan `php spark routes`
