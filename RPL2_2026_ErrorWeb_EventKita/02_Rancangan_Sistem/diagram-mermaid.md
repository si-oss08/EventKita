# Diagram Sistem EventKita (Mermaid)

Dokumen ini menyajikan diagram sistem EventKita dalam format Mermaid agar mudah dibaca langsung di GitHub atau editor Markdown. Diagram yang sama tersedia sebagai SVG dan `.drawio` di folder [`Diagram/`](Diagram).

| No | Diagram | SVG | Draw.io |
| ---: | --- | --- | --- |
| 1 | DFD Konteks | [`01-dfd-konteks.svg`](Diagram/01-dfd-konteks.svg) | [`01-dfd-konteks.drawio`](Diagram/01-dfd-konteks.drawio) |
| 2 | DFD Level 0 | [`02-dfd-level-0.svg`](Diagram/02-dfd-level-0.svg) | [`02-dfd-level-0.drawio`](Diagram/02-dfd-level-0.drawio) |
| 3 | ERD | [`03-erd.svg`](Diagram/03-erd.svg) | [`03-erd.drawio`](Diagram/03-erd.drawio) |
| 4 | Use Case | [`04-uml-use-case.svg`](Diagram/04-uml-use-case.svg) | [`04-uml-use-case.drawio`](Diagram/04-uml-use-case.drawio) |
| 5 | Class Diagram | [`05-uml-class.svg`](Diagram/05-uml-class.svg) | [`05-uml-class.drawio`](Diagram/05-uml-class.drawio) |
| 6 | Activity Pendaftaran | [`06-activity-pendaftaran.svg`](Diagram/06-activity-pendaftaran.svg) | [`06-activity-pendaftaran.drawio`](Diagram/06-activity-pendaftaran.drawio) |
| 7 | Activity Verifikasi | [`07-activity-verifikasi.svg`](Diagram/07-activity-verifikasi.svg) | [`07-activity-verifikasi.drawio`](Diagram/07-activity-verifikasi.drawio) |
| 8 | Activity Kelola Event | [`08-activity-kelola-event.svg`](Diagram/08-activity-kelola-event.svg) | [`08-activity-kelola-event.drawio`](Diagram/08-activity-kelola-event.drawio) |
| 9 | Activity Registrasi Akun | [`09-activity-registrasi-akun.svg`](Diagram/09-activity-registrasi-akun.svg) | [`09-activity-registrasi-akun.drawio`](Diagram/09-activity-registrasi-akun.drawio) |

Seluruh diagram juga digabung dalam satu berkas: [`EventKita-semua-diagram.drawio`](Diagram/EventKita-semua-diagram.drawio) (9 halaman/tab).

## 1. DFD Diagram Konteks

DFD konteks memetakan EventKita sebagai satu proses utama bernomor `0` dengan dua entitas eksternal: Peserta dan Admin.

```mermaid
flowchart LR
    P["Peserta"]
    A["Admin"]
    S(("0<br/>Sistem Informasi<br/>EventKita"))

    P -->|"Data registrasi akun<br/>& pendaftaran event"| S
    S -->|"Informasi event, e-tiket<br/>& status pendaftaran"| P
    A -->|"Data event & keputusan<br/>verifikasi pendaftar"| S
    S -->|"Daftar pendaftar &<br/>rekap event"| A
```

| Entitas | Aliran masuk ke sistem | Aliran keluar dari sistem |
| --- | --- | --- |
| Peserta | Data registrasi akun, kredensial login, data pendaftaran event | Informasi event, e-tiket, status pendaftaran |
| Admin | Data event, keputusan verifikasi | Daftar pendaftar, rekap event, notifikasi hasil |

## 2. DFD Level 0

DFD Level 0 mendekomposisi sistem menjadi lima proses dan empat penyimpanan data.

```mermaid
flowchart LR
    P["Peserta"]
    A["Admin"]

    P1["1<br/>Autentikasi & Akun"]
    P2["2<br/>Kelola Event"]
    P3["3<br/>Pendaftaran Event"]
    P4["4<br/>Verifikasi Pendaftar"]
    P5["5<br/>Informasi & E-Tiket"]

    D1[("D1 users")]
    D2[("D2 admins")]
    D3[("D3 events")]
    D4[("D4 registrasis")]

    P -->|"data akun & kredensial"| P1
    P1 -->|"sesi login"| P
    P1 -->|"akun & kredensial"| D1
    P1 -->|"data admin"| D2

    A -->|"data event"| P2
    P2 -->|"konfirmasi"| A
    P2 -->|"event"| D3

    P -->|"pilih & daftar event"| P3
    P3 -->|"validasi kuota & event"| D3
    P3 -->|"simpan registrasi"| D4

    A -->|"keputusan verifikasi"| P4
    P4 -->|"update status"| D4
    P4 -->|"rekap pendaftar"| A

    P5 -->|"info event, tiket & riwayat"| P
    P5 -->|"baca event"| D3
    P5 -->|"baca registrasi"| D4

    D1 -.-> P5
    D2 -.-> P2
```

### Keterangan proses

| Proses | Nama | Penjelasan |
| --- | --- | --- |
| P1 | Autentikasi & Akun | Registrasi, login, logout, dan pembaruan profil peserta/admin |
| P2 | Kelola Event | Membuat dan memperbarui event oleh admin |
| P3 | Pendaftaran Event | Membuat registrasi peserta dengan status awal `pending` |
| P4 | Verifikasi Pendaftar | Mengubah status menjadi `diterima` atau `ditolak` |
| P5 | Informasi & E-Tiket | Menampilkan daftar event, detail, riwayat, dan tiket |

| Penyimpanan | Tabel | Isi |
| --- | --- | --- |
| D1 | `users` | Akun peserta |
| D2 | `admins` | Akun admin |
| D3 | `events` | Data event |
| D4 | `registrasis` | Data pendaftaran |

## 3. ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    USERS ||--o{ REGISTRASIS : "melakukan"
    ADMINS ||--o{ EVENTS : "mengelola"
    EVENTS ||--o{ REGISTRASIS : "mendaftar"

    USERS {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at
        varchar password
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    ADMINS {
        bigint id PK
        varchar nama_admin
        varchar username UK
        varchar email UK
        varchar password
        boolean is_active
        timestamp last_login_at
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    EVENTS {
        bigint id PK
        bigint admin_id FK
        varchar judul
        varchar slug UK
        text deskripsi
        varchar lokasi
        datetime tanggal_mulai
        datetime tanggal_selesai
        integer kuota
        decimal harga
        varchar poster
        enum status
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    REGISTRASIS {
        bigint id PK
        bigint user_id FK
        bigint event_id FK
        varchar kode_registrasi UK
        enum status
        text catatan
        timestamp tanggal_daftar
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }
```

| Relasi | Kardinalitas | Foreign key | Keterangan |
| --- | --- | --- | --- |
| Admin → Event | 1 : N | `events.admin_id` | Satu admin mengelola banyak event |
| User → Registrasi | 1 : N | `registrasis.user_id` | Satu peserta memiliki banyak registrasi |
| Event → Registrasi | 1 : N | `registrasis.event_id` | Satu event memiliki banyak pendaftar |

## 4. UML: Use Case Diagram

```mermaid
flowchart LR
    P(("Peserta"))
    A(("Admin"))

    subgraph S["Sistem EventKita"]
        UC1["Registrasi Akun"]
        UC2["Login User"]
        UC3["Lihat Daftar Event"]
        UC4["Lihat Detail Event"]
        UC5["Daftar Event"]
        UC6["Lihat E-Tiket"]
        UC7["Riwayat Pendaftaran"]
        UC8["Kelola Profil"]
        UC9["Login Admin"]
        UC10["Kelola Event (CRUD)"]
        UC11["Verifikasi Pendaftar"]
    end

    P --> UC1
    P --> UC2
    P --> UC3
    P --> UC4
    P --> UC5
    P --> UC6
    P --> UC7
    P --> UC8

    A --> UC9
    A --> UC10
    A --> UC11

    UC5 -.->|"include"| UC2
    UC6 -.->|"include"| UC2
    UC7 -.->|"include"| UC2
    UC8 -.->|"include"| UC2
```

Catatan: `Daftar Event`, `Lihat E-Tiket`, `Riwayat Pendaftaran`, dan `Kelola Profil` mensyaratkan peserta sudah login.

## 5. UML: Class Diagram

```mermaid
classDiagram
    class AuthController {
        +showLogin()
        +showRegister()
        +register(Request)
        +login(Request)
        +logout(Request)
        +showAdminLogin()
        +adminLogin(Request)
        +adminLogout(Request)
        +showProfile()
        +updateProfile(Request)
    }

    class EventController {
        +index()
        +show(slug)
        +dashboard()
        +create()
        +store(Request)
        +edit(Event)
        +update(Request, Event)
    }

    class RegistrasiController {
        +index()
        +store(Request, id)
        +showTicket(kode)
        +adminPendaftar()
        +verifikasi(Request, id)
    }

    class User {
        -id
        -name
        -email
        -password
        +registrasis()
    }

    class Admin {
        -id
        -nama_admin
        -username
        -email
        -password
        -is_active
        +events()
    }

    class Event {
        -id
        -admin_id
        -judul
        -slug
        -deskripsi
        -lokasi
        -tanggal_mulai
        -tanggal_selesai
        -kuota
        -harga
        -poster
        -status
        +admin()
        +registrasis()
    }

    class Registrasi {
        -id
        -user_id
        -event_id
        -kode_registrasi
        -status
        -catatan
        -tanggal_daftar
        +user()
        +event()
    }

    AuthController ..> User : menggunakan
    AuthController ..> Admin : menggunakan
    EventController ..> Event : menggunakan
    RegistrasiController ..> Registrasi : menggunakan

    User "1" --> "0..*" Registrasi
    Admin "1" --> "0..*" Event
    Event "1" --> "0..*" Registrasi
```

Garis putus-putus menunjukkan dependensi controller ke model; garis solid menunjukkan asosiasi antar model.

## 6. Activity Diagram: Pendaftaran Event oleh Peserta

```mermaid
flowchart TD
    S(["Mulai"]) --> A["Membuka halaman detail event"]
    A --> B{"Sudah login?"}
    B -->|"Tidak"| C["Login / Registrasi"]
    C --> D{"Sudah pernah mendaftar?"}
    B -->|"Ya"| D
    D -->|"Ya"| E["Tampilkan pesan sudah terdaftar"]
    D -->|"Tidak"| F["Klik tombol Daftar Sekarang"]
    F --> G["Sistem membuat kode registrasi unik"]
    G --> H["Simpan registrasi - status PENDING"]
    H --> I["Tampilkan dashboard & e-tiket"]
    E --> Z(["Selesai"])
    I --> Z
```

## 7. Activity Diagram: Verifikasi Pendaftar

```mermaid
flowchart TD
    S(["Mulai"]) --> A["Login sebagai Admin"]
    A --> B{"Kredensial valid?"}
    B -->|"Tidak"| C["Tampilkan pesan error"]
    C --> Z(["Selesai"])
    B -->|"Ya"| D["Buka menu Verifikasi Pendaftar"]
    D --> E["Sistem menampilkan daftar pendaftar"]
    E --> F["Pilih pendaftar & baca detail"]
    F --> G{"Setujui pendaftaran?"}
    G -->|"Ya"| H["Status → diterima"]
    G -->|"Tidak"| I["Status → ditolak"]
    H --> J["Simpan status & tampilkan notifikasi"]
    I --> J
    J --> Z
```

## 8. Activity Diagram: Kelola Event oleh Admin

```mermaid
flowchart TD
    S(["Mulai"]) --> A["Login sebagai Admin"]
    A --> B{"Kredensial valid?"}
    B -->|"Tidak"| C["Tampilkan pesan error"]
    C --> Z(["Selesai"])
    B -->|"Ya"| D["Buka Dashboard Admin"]
    D --> E["Pilih Tambah Event / Edit Event"]
    E --> F["Isi form data event"]
    F --> G["Sistem memvalidasi input"]
    G --> H{"Input valid?"}
    H -->|"Tidak"| I["Tampilkan error validasi"]
    I --> F
    H -->|"Ya"| J["Upload poster (opsional)"]
    J --> K["Simpan event (draft / publish)"]
    K --> L["Tampilkan dashboard + notifikasi sukses"]
    L --> Z
```

## 9. Activity Diagram: Registrasi Akun

```mermaid
flowchart TD
    S(["Mulai"]) --> A["Buka halaman Registrasi"]
    A --> B["Isi nama, email, password & konfirmasi"]
    B --> C["Sistem memvalidasi input"]
    C --> D{"Input valid?"}
    D -->|"Tidak"| E["Tampilkan error validasi"]
    E --> B
    D -->|"Ya"| F["Simpan akun pengguna baru"]
    F --> G["Login otomatis setelah daftar"]
    G --> H["Arahkan ke Dashboard"]
    H --> Z(["Selesai"])
```
