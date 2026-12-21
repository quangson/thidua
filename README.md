# hosocanhan — Module Thi đua – Khen thưởng (Giai đoạn 1)

## Yêu cầu hệ thống

| Thành phần | Phiên bản |
|---|---|
| Laravel | 10.x (`^10.0`) |
| PHP | 8.1 |
| MySQL | 8.0 |
| Breeze (UI đăng nhập) | **1.x** — bản 2.x cần PHP 8.2, KHÔNG dùng với PHP 8.1 |

Đây là **module đầu tiên** của hệ thống lớn hơn: **hosocanhan (Hồ sơ cá nhân)**.
Toàn bộ dữ liệu dùng chung **1 database duy nhất** tên `hosocanhan`. Giai đoạn
hiện tại database chỉ chứa các bảng của module Thi đua – Khen thưởng. Các
module sau (hồ sơ lý lịch, hợp đồng, đào tạo...) sẽ thêm bảng mới vào cùng
database này qua migration riêng, không cần tạo database mới.

---

## CÀI ĐẶT TỪ ĐẦU — làm đúng thứ tự, đủ 10 bước

### Bước 1 — Kiểm tra môi trường
```
php -v          (phải >= 8.1, ví dụ 8.1.x)
composer -V
mysql --version
node -v
```

### Bước 2 — Tắt tính năng chặn cảnh báo bảo mật của Composer
Làm bước này **trước khi tạo project**, tránh lỗi
`Your requirements could not be resolved... security advisories`:
```
composer config --global audit.block-insecure false
```

### Bước 3 — Tạo project Laravel
```
composer create-project laravel/laravel:^10.0 hosocanhan
cd hosocanhan
php -v
php artisan --version   (phải hiện Laravel Framework 10.x)
```

### Bước 4 — Cài Laravel Breeze (UI đăng nhập) — ĐÚNG PHIÊN BẢN
⚠️ Đây là bước hay lỗi nhất: **không được chạy `composer require laravel/breeze --dev` suông**,
vì composer sẽ tự lấy bản mới nhất (2.x) — bản này cần PHP 8.2, sẽ báo lỗi
`requires php ^8.2.0 which is not satisfied` và khiến `routes/auth.php`
không được tạo ra (dẫn tới lỗi 404 ở trang `/login` sau này).

Chạy đúng lệnh có ghi rõ phiên bản:
```
composer require laravel/breeze:"^1.0" --dev
php artisan breeze:install blade
npm install
npm run build
```

### Bước 5 — Tạo database MySQL
Dùng HeidiSQL (có sẵn trong Laragon: chuột phải → Database) hoặc dòng lệnh:
```sql
CREATE DATABASE hosocanhan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Bước 6 — Cấu hình .env
Copy `.env.example` có sẵn trong file zip này (đã điền đúng `DB_DATABASE=hosocanhan`)
đè lên `.env` của project, chỉ cần sửa `DB_USERNAME`/`DB_PASSWORD` cho khớp máy bạn
(Laragon mặc định: `root` / để trống mật khẩu):
```
copy .env.example .env
php artisan key:generate
```

### Bước 7 — Copy mã nguồn module Thi đua – Khen thưởng
Giải nén file zip, copy đè 3 thư mục sau vào đúng vị trí gốc của project
(giữ nguyên đường dẫn con bên trong):
- `app/`
- `database/migrations/` (4 file, xem danh sách bên dưới)
- `database/seeders/AdminUserSeeder.php`
- `routes/web.php` (file này đã được ghép sẵn: vừa có route đăng nhập của Breeze,
  vừa có route quản lý thi đua — **thay thế toàn bộ** `routes/web.php` mặc định)
- `resources/views/admin/`, `resources/views/employee/`

Danh sách 4 file migration (đã gộp để tránh lỗi thứ tự tạo bảng):
```
2024_01_01_000001_create_employees_and_update_users_table.php
2024_01_01_000002_create_annual_records_table.php
2024_01_01_000003_create_achievements_table.php
2024_01_01_000004_create_emulation_logs_table.php
```

Sau khi copy xong, chạy:
```
composer dump-autoload
```

### Bước 8 — Đăng ký middleware, policy, listener
Trong `app/Http/Kernel.php`, thêm vào mảng `$middlewareAliases`:
```php
'admin' => \App\Http\Middleware\EnsureIsAdmin::class,
'force.password.change' => \App\Http\Middleware\RedirectIfMustChangePassword::class,
```

Trong `app/Providers/AuthServiceProvider.php`, thêm:
```php
protected $policies = [
    \App\Models\AnnualRecord::class => \App\Policies\AnnualRecordPolicy::class,
];
```

Đăng ký listener khoá tài khoản: file `app/Providers/EventServiceProvider.php`
trong zip đã điền sẵn — chỉ cần copy đè là xong (không cần sửa tay).

### Bước 9 — Chạy migration và tạo tài khoản admin
```
php artisan migrate:fresh
php artisan db:seed --class=AdminUserSeeder
```
Nếu thấy toàn bộ dòng chạy qua đều màu xanh "DONE" là thành công.

Tài khoản admin mặc định: `admin@benhvien.vn` / `doi-mat-khau-ngay`
→ **Đổi mật khẩu ngay sau khi đăng nhập lần đầu.**

### Bước 10 — Chạy thử
```
php artisan serve
```
Mở `http://127.0.0.1:8000/login`, đăng nhập bằng tài khoản admin, vào
`/admin/employees` để thêm nhân viên đầu tiên và cấp tài khoản cho họ.

---

## Nội dung module đã hoàn thành

- Nhập dữ liệu thi đua theo năm cho từng nhân viên (xếp loại, đề tài/sáng kiến).
- Tự động tính: Lao động tiên tiến, Giấy khen, Chiến sĩ thi đua, và cảnh báo
  (nháy đỏ) đề xuất Bằng khen UBND khi đủ điều kiện 2 năm liền kề. Toàn bộ
  công thức nằm trong `app/Services/EmulationEvaluator.php`, tự chạy qua
  `AnnualRecordObserver` mỗi khi lưu dữ liệu.
- Ghi log mỗi lần thay đổi danh hiệu vào bảng `emulation_logs`.
- **Phân quyền theo tài khoản**: mỗi nhân viên có 1 tài khoản riêng
  (`users.employee_id`), chỉ xem được thành tích của chính mình tại
  `/thanh-tich-cua-toi`. Quản trị viên toàn quyền tại `/admin/annual-records`.
- **Quản lý nhân viên & tài khoản**: `/admin/employees` — thêm/sửa/xoá nhân
  viên, xoá nhiều cùng lúc (chọn checkbox), cấp tài khoản (kể cả nút cấp
  nhanh ngay trong danh sách), đặt lại mật khẩu, khoá/mở khoá, phân quyền
  (Nhân viên ↔ Quản trị viên).
- **Trang chủ admin** (`/admin`): 2 nút điều hướng nhanh tới "Danh sách nhân
  viên" và "Quản lý Thi đua – Khen thưởng".
- **Import Excel danh sách nhân viên**: tại `/admin/employees`, tải file mẫu
  CSV (đã tách riêng từng cột: mã NV, họ tên, khoa/phòng, chức vụ, ngày vào
  làm, email, password, role), điền dữ liệu, upload lại. Nếu điền cột email,
  hệ thống tạo **luôn cả tài khoản đăng nhập** cùng lúc với hồ sơ nhân viên
  (bỏ trống password để tự sinh). **Cần cài thêm 1 thư viện** (xem mục dưới).
- **Nhân viên tự sửa thông tin cá nhân**: tại `/thong-tin-ca-nhan/sua` —
  sửa được họ tên, khoa/phòng, chức vụ (mã NV và ngày vào làm do admin quản
  lý). Đổi mật khẩu dùng trang "Hồ sơ tài khoản" có sẵn của Breeze (`/profile`).

## Cài thêm thư viện Import Excel (bắt buộc để dùng tính năng import)

```
composer require maatwebsite/excel
```

Không cần publish config gì thêm — package tự động được Laravel nhận diện.
Sau khi cài xong, chạy lại `composer dump-autoload` rồi thử tính năng import
tại `/admin/employees`.

## Đăng nhập bằng CCCD & mật khẩu mặc định (mới)

- **Đăng nhập đổi từ email sang số CCCD (12 số)** — cả trang `/login` lẫn toàn bộ
  form tạo tài khoản (thêm người dùng, cấp tài khoản, import Excel) đều dùng
  cột `cccd` thay cho `email`.
- **Mật khẩu mặc định cho tài khoản mới**: `Admin@123` (hằng số
  `User::DEFAULT_PASSWORD`) — áp dụng khi admin để trống ô mật khẩu lúc tạo/cấp
  tài khoản, khi import Excel không điền cột `password`, và khi admin bấm
  "Đặt lại mật khẩu".
- **Bắt buộc đổi mật khẩu ở lần đăng nhập đầu tiên**: mọi tài khoản quyền
  Nhân viên được tạo với mật khẩu mặc định sẽ có cờ `must_change_password = true`.
  Đăng nhập vào sẽ bị chặn ở mọi trang khác, tự động đưa về trang
  `/doi-mat-khau-bat-buoc` cho đến khi đặt mật khẩu mới.
- **Tài khoản admin gốc** (`AdminUserSeeder`) đổi CCCD thành `000000000001`,
  mật khẩu mặc định `Admin@123`, cũng bị bắt đổi mật khẩu ở lần đăng nhập đầu.

⚠️ Vì đổi cơ chế đăng nhập, các file sau của Breeze cũng bị **ghi đè hoàn
toàn** trong zip này — không phải file do mình tự viết ban đầu:
`app/Http/Requests/Auth/LoginRequest.php`, `resources/views/auth/login.blade.php`.

## Giao diện AdminLTE (mới)

Toàn bộ giao diện chuyển từ Tailwind (mặc định của Breeze) sang khung
**[AdminLTE 3](https://adminlte.io/)** — sidebar bên trái, navbar trên cùng,
card/table kiểu dashboard quản trị quen thuộc. AdminLTE được nạp qua **CDN**
(`adminlte-layout.blade.php` và `adminlte-guest.blade.php` trong
`resources/views/components/`) nên:
- **Không cần chạy lại `npm run build`** cho các trang đã chuyển sang AdminLTE.
- **Máy chạy trình duyệt cần có internet** để tải CSS/JS từ CDN (server Laragon
  chạy local vẫn bình thường, chỉ trình duyệt cần mạng để hiển thị đẹp).

Các trang đã chuyển hẳn sang AdminLTE: đăng nhập, đổi mật khẩu bắt buộc, trang
chủ admin, danh sách/thêm/sửa người dùng, danh sách/thêm/sửa thi đua, thông
tin cá nhân nhân viên, thông báo.

⚠️ Trang "Quên mật khẩu" và "Đăng ký" (nếu bạn có bật) do Breeze tạo sẵn vẫn
đang dùng giao diện Tailwind cũ (`x-guest-layout`), vì hệ thống hiện không
dùng luồng này (tài khoản do admin cấp, không tự đăng ký). Nếu cần đồng bộ
giao diện cho các trang đó, báo mình làm tiếp.

## Cảnh báo & thông báo tự động (mới)

Sau mỗi lần admin nhập/sửa dữ liệu thi đua (xếp loại, đề tài/sáng kiến),
`EmulationEvaluator` tự sinh 1 đoạn "Ghi chú" cho biết:
- Còn thiếu gì để đạt Lao động tiên tiến / Giấy khen / Chiến sĩ thi đua.
- Nếu năm nay đã đạt 1 nửa điều kiện Bằng khen UBND (2 năm liền kề), cảnh báo
  trước: năm sau cần giữ vững để đủ điều kiện.
- Nếu đã đủ điều kiện đề xuất Bằng khen, báo rõ luôn.

Ghi chú này hiển thị trong bảng cho cả admin (`/admin/annual-records`) và
nhân viên (`/thanh-tich-cua-toi`). Đồng thời, mỗi khi ghi chú thay đổi, hệ
thống **tự gửi 1 thông báo trong hệ thống** cho tài khoản nhân viên đó — xem
tại trang **Thông báo** (`/thong-bao`).

Migration mới cần chạy thêm: cột `ghi_chu` trong bảng `annual_records`, và
bảng `notifications` chuẩn của Laravel — chỉ cần `php artisan migrate` là đủ,
không cần `migrate:fresh`.

## Import file theo dõi thi đua nhiều năm (mới)

Tại `/admin/annual-records` có ô import dành cho file tổng hợp dạng bảng ngang
(giống "FILE THEO DÕI THI ĐUA" của bệnh viện):

- Dòng 1: năm, đặt ở ô đầu mỗi khối 6 cột. Dòng 2: tiêu đề
  `ĐGXL, ĐT/SK, LĐTT, GK, CSTĐ, BK`. Cột A–D: `STT, HỌ VÀ TÊN, NGÀY THÁNG NĂM SINH, CCCD`.
- Ghép người theo **CCCD**; ai chưa có trong hệ thống sẽ được tạo hồ sơ nhân viên
  kèm tài khoản đăng nhập (mật khẩu mặc định `Admin@123`, bắt buộc đổi lần đầu).
- Đọc được **mọi sheet** trong file, và nhận cả cách ghi viết tắt (`XS`, `T`, `HT`, `KHT`)
  lẫn ghi đầy đủ (`Xuất sắc`, `Tốt`, `Hoàn thành`, `Không hoàn thành`).
- Import lại cùng người + năm sẽ **cập nhật đè**, không tạo trùng.
- `LĐTT`, `CSTĐ` trong file không nạp trực tiếp — hệ thống tự tính lại từ `ĐGXL`
  và `ĐT/SK`. `GK` tick nhưng không phải Xuất sắc → ghi nhận "Giấy khen đặc biệt".
  `BK` → nạp vào cột "Bằng khen Bộ/ngành/tỉnh".

Hai file mẫu Excel tải ngay trong giao diện (đều có sheet "Hướng dẫn"):
- `/admin/annual-records` → mẫu theo dõi thi đua nhiều năm.
- `/admin/employees` → mẫu tạo tài khoản nhân viên hàng loạt.

## Import danh sách nhân viên (cập nhật)

Tại `/admin/employees`, ô import nhận **cả 2 kiểu tiêu đề cột** (không phân biệt
hoa thường, có dấu hay không):

- Tiếng Việt như file nhân sự của bệnh viện: `Họ và tên`, `Khoa/Phòng`,
  `Đối tượng`, `Vị trí việc làm`, `Chức danh`, `Số điện thoại`, `CCCD`, `Ghi chú`.
- Tên cột kỹ thuật như file mẫu tải từ hệ thống: `ho_ten`, `khoa_phong`, `cccd`...

Quy tắc:
- **CCCD là khoá duy nhất** và cũng là tên đăng nhập. CCCD đã có trong hệ thống
  sẽ được **cập nhật thông tin**, không tạo trùng.
- Bỏ trống `ma_nhan_vien` thì hệ thống dùng luôn số CCCD làm mã nhân viên.
- Khoa/phòng chưa có sẽ được **tự thêm vào Danh mục Khoa/phòng**.
- Mật khẩu để trống -> dùng mặc định `Admin@123`, bắt buộc đổi ở lần đăng nhập đầu.

Hồ sơ nhân viên có thêm các trường: ngày sinh, đối tượng, vị trí việc làm,
chức danh, số điện thoại, ghi chú.

## Tìm kiếm & Theo dõi danh hiệu (mới)

- **Tìm kiếm**: tại `/admin/annual-records`, ô tìm theo tên/mã nhân viên + lọc theo năm.
- **Màn hình riêng "Theo dõi danh hiệu sắp đạt"** (`/admin/annual-records-tracking`,
  nút "Theo dõi danh hiệu sắp đạt" ở đầu trang danh sách):
  - **Đỏ** — năm liền trước đã đạt Chiến sĩ thi đua, chỉ cần năm hiện tại thực tế
    cũng đạt Chiến sĩ thi đua là đủ điều kiện đề xuất Bằng khen UBND.
  - **Xanh** — năm hiện tại thực tế đã đủ điều kiện đề xuất Bằng khen UBND.
  - Dùng đúng quy tắc hiện có trong `EmulationEvaluator` (chỉ xét năm hiện tại
    thực tế và năm liền trước, không tính lại các cặp năm cũ).

## Định hướng phát triển tiếp theo

1. Gửi mật khẩu qua email thay vì hiển thị trên màn hình.
2. Hồ sơ cá nhân dạng timeline: gộp `annual_records` + `achievements` theo từng năm.
3. Upload minh chứng cho đề tài/sáng kiến (cột `file_minh_chung` đã có sẵn).
4. Workflow đề xuất & duyệt Bằng khen UBND.
5. Gửi thông báo qua email/Zalo bên cạnh thông báo trong hệ thống hiện có.
6. Báo cáo, thống kê, export Excel/PDF theo khoa/phòng.

Vì `EmulationEvaluator` tách riêng khỏi Controller, khi quy định thi đua thay
đổi, chỉ cần sửa 1 file này, không ảnh hưởng phần còn lại hệ thống.

## Lỗi thường gặp

| Lỗi | Nguyên nhân | Cách sửa |
|---|---|---|
| `security advisories` khi composer create-project | Chưa làm Bước 2 | Chạy `composer config --global audit.block-insecure false` rồi thử lại |
| `requires php ^8.2.0` khi cài Breeze | Cài nhầm Breeze 2.x | Chạy `composer require laravel/breeze:"^1.0" --dev` |
| `/login` báo 404 | Thiếu dòng `require __DIR__.'/auth.php';` trong `routes/web.php` (do Breeze chưa cài hoặc web.php bị ghi đè) | Cài Breeze đúng cách (Bước 4), rồi copy lại `routes/web.php` trong zip |
| `Unknown column 'role'` hoặc `Failed to open the referenced table 'employees'` | File migration copy thiếu hoặc chạy migrate trước khi copy đủ file | Đảm bảo copy đủ 4 file migration (Bước 7), sau đó chạy `php artisan migrate:fresh` |
| `Target class [AdminUserSeeder] does not exist` | Chưa chạy `composer dump-autoload` sau khi copy file mới | Chạy `composer dump-autoload` |
| `Target class [admin] does not exist` khi vào `/admin` | Chưa đăng ký middleware (Bước 8) | Thêm alias vào `Kernel.php` |
| Đăng nhập báo sai dù đúng mật khẩu, hoặc `/login` đòi nhập "Email" thay vì "Số CCCD" | Chưa copy đè `app/Http/Requests/Auth/LoginRequest.php` và `resources/views/auth/login.blade.php` | Copy lại đúng 2 file này, chạy `php artisan route:clear` |
| Vòng lặp redirect liên tục về `/doi-mat-khau-bat-buoc` dù đã đổi mật khẩu | Chưa đăng ký middleware `force.password.change` trong `Kernel.php` (Bước 8) | Thêm dòng alias thứ 2 vào `$middlewareAliases` |
