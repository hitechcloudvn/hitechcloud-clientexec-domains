<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Tên miền cho ClientExec"></p>

# Showcase: HiTechCloud Tên miền cho ClientExec

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Plugin registrar ClientExec bán tên miền .vn và quốc tế.

Tải về: [PowerPoint](hitechcloud-clientexec-domains-vi.pptx) · [PDF](hitechcloud-clientexec-domains-vi.pdf)

## Một registrar cho cả .vn và .com

| Trước đây | Với dự án này |
| --- | --- |
| Đơn tên miền phải nhập lại bằng tay ở cổng nhà cung cấp | Register đặt tên miền và trả bằng số dư của bạn |
| Tên miền có sẵn không nằm trong ClientExec | fetchDomains liệt kê tên miền trong tài khoản để nhập vào |
| Thao tác không hỗ trợ im lặng bỏ qua | Delete, giá TLD và DNS trả về lỗi rõ ràng |

## Plugin registrar làm được gì

<img src="images/features-vi.png" alt="Tra cứu tên miền; Đăng ký và chuyển về; Gia hạn; Nameserver và khoá; Liên hệ và mã EPP; Nhập tên miền">

## Từ đơn hàng đến tên miền đã đăng ký

<img src="images/flow-vi.png" alt="Register → Liên hệ và tra cứu → Đặt đơn → Trả tiền">

## Plugin gồm những gì

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/PluginHitechcloud.php | Lớp registrar mà ClientExec nạp |
| BaseRegistrarPlugin (core) | Toàn bộ xử lý registrar, đóng gói trong vendor/ |
| Cấu hình plugin | Token API, bật tắt OTE sandbox, trả bằng số dư |

## Cài lên ClientExec

1. Giải nén zip phát hành vào plugins/registrars/
2. Điền token, bật OTE sandbox ở Plugins, Registrars
3. Gán registrar cho các đuôi tên miền

```bash
cd /path/to/clientexec
unzip hitechcloud-clientexec-domains-vX.Y.Z.zip \
  -d plugins/registrars/

# Settings > Plugins > Registrars > HiTechCloud
#   API token: hbuat_...
#   OTE sandbox: yes
```

## Tình trạng và giới hạn

- **Chưa chạy trên ClientExec thật.** Chưa có giấy phép. Lời gọi API đã chạy trên OTE, phần nối ClientExec mới kiểm bằng stub. Hãy thử staging trước
- **Huỷ chỉ dừng gia hạn.** Cancel tắt tự gia hạn; tên miền còn đến khi hết hạn
- **Giá đặt bằng tay.** Plugin không trả về giá TLD. Cần ClientExec 6.x và PHP 8.1+

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-clientexec-domains-vi.pdf)
