# Ecommerce Hasil Pertanian API (Laravel)

API sederhana berbasis Laravel untuk mengelola data produk hasil pertanian seperti beras, cabai, jagung, dan lainnya.
Project ini dibuat untuk memenuhi tugas UTP TIS dengan konsep backend ecommerce tanpa database (menggunakan JSON).

---

## Daftar Endpoint

### GET semua produk

```
GET /api/items
```

---

### GET produk berdasarkan ID

```
GET /api/items/{id}
```

Contoh:

```
GET /api/items/1
```

---

### POST (tambah produk)

```
POST /api/items
```

Body:

```json
{
  "name": "Jagung",
  "price": 8000,
  "stock": 40,
  "category": "Sayuran"
}
```

---

### PUT (update semua data)

```
PUT /api/items/{id}
```

Body:

```json
{
  "name": "Beras Super",
  "price": 15000,
  "stock": 60,
  "category": "Pangan"
}
```

---

### PATCH (update sebagian)

```
PATCH /api/items/{id}
```

Body:

```json
{
  "price": 17000
}
```

---

### DELETE (hapus produk)

```
DELETE /api/items/{id}
```

---

## Error Handling

Jika ID tidak ditemukan:

```json
{
  "message": "Produk dengan ID {id} tidak ditemukan"
}
```

Jika validasi gagal:

```json
{
  "errors": {
    "name": ["The name field is required."]
  }
}
```

---

Nama: Anggita Putri Savelya Nadeak
NIM: 245150700111026

---
