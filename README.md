# API Resep Makanan Dinda

RESTful API untuk mengelola data resep makanan yang dibangun menggunakan **CodeIgniter 4**, **PostgreSQL (Neon.tech)**, dan di-deploy menggunakan **Docker** pada **Microsoft Azure Web App**.

## Base URL
`https://api-resepmakanan-dinda-hsg6gqfeg4bafyha.eastasia-01.azurewebsites.net`

## Autentikasi
Setiap request ke endpoint `/api/resep` wajib menyertakan header berikut:
- `X-API-KEY`: `RAHASIA-TOKO-SEMBAKO-2026`
- `Content-Type`: `application/json` (khusus untuk `POST`, `PUT`, dan `PATCH`)

## Daftar Endpoint

| Method | Endpoint | Auth | Keterangan |
| :--- | :--- | :---: | :--- |
| `GET` | `/api/status` | Tidak | Cek status server |
| `GET` | `/api/resep` | Ya | Ambil semua data resep |
| `GET` | `/api/resep/{id}` | Ya | Ambil detail resep berdasarkan ID |
| `POST` | `/api/resep` | Ya | Tambah resep baru |
| `PUT` / `PATCH` | `/api/resep/{id}` | Ya | Ubah data resep |
| `DELETE` | `/api/resep/{id}` | Ya | Hapus data resep |

## Contoh Request Body (`POST` / `PUT`)
```json
{
  "judul": "Nasi Goreng Spesial",
  "jumlah_suka": 10,
  "url": "/id/resep/nasi-goreng-spesial"
}

fetch("https://api-resepmakanan-dinda-hsg6gqfeg4bafyha.eastasia-01.azurewebsites.net/api/resep", {
  method: "GET",
  headers: {
    "X-API-KEY": "RAHASIA-TOKO-SEMBAKO-2026",
    "Content-Type": "application/json"
  }
})
  .then(res => res.json())
  .then(data => console.log(data));