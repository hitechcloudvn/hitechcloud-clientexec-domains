<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Tên miền cho ClientExec: Plugin registrar ClientExec bán tên miền .vn và quốc tế"></p>

# HiTechCloud Tên miền cho ClientExec

[English](README.md) · **Tiếng Việt**

Plugin registrar ClientExec **HiTechCloud**. Plugin tra cứu, đăng ký, chuyển về và gia hạn tên miền trên tài khoản đại lý [my.hitechcloud.vn](https://my.hitechcloud.vn) của bạn qua User API công khai, và nhập được các tên miền bạn đang có ở đó. Phần xử lý nằm ở [hitechcloud-clientexec-core](https://github.com/hitechcloudvn/hitechcloud-clientexec-core), đã đóng gói trong zip phát hành.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-clientexec-domains-vi.pptx), [PDF](docs/presentation/hitechcloud-clientexec-domains-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Plugin registrar làm được gì: Tra cứu tên miền; Đăng ký và chuyển về; Gia hạn; Nameserver và khoá; Liên hệ và mã EPP; Nhập tên miền"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Register → Liên hệ và tra cứu → Đặt đơn → Trả tiền"></p>

## Yêu cầu

ClientExec 6.x, PHP 8.1+, tài khoản my.hitechcloud.vn có token cá nhân (`hbuat_…`) và đủ số dư.

## Cài đặt

1. Tải `hitechcloud-clientexec-domains-vX.Y.Z.zip` ở [Releases](https://github.com/hitechcloudvn/hitechcloud-clientexec-domains/releases), giải nén vào `plugins/registrars/` (được `plugins/registrars/hitechcloud/`, thư viện trong `vendor/`).
2. Settings → Plugins → Registrars → **HiTechCloud**: token, bật OTE sandbox trước, trả bằng số dư. Gán cho các đuôi tên miền.

## Ánh xạ chức năng

| ClientExec | HiTechCloud User API |
|---|---|
| checkDomain | `POST /domain/lookup` |
| Register / DomainTransferWithPopup | Tuỳ chọn tạo liên hệ `POST /contact`, `POST /domain/lookup`, `POST /domain/order` (register / transfer + EPP), `POST /invoice/{id}/credit` |
| Renew | `POST /domain/{id}/renew` + trả số dư |
| get/setNameServers | `GET` / `PUT /domain/{id}/ns` |
| get/setRegistrarLock | `GET` / `PUT /domain/{id}/reglock` |
| get/setContactInformation | `GET` / `PUT /domain/{id}/contact` |
| SendTransferKey | Hiện mã EPP từ `GET /domain/{id}/epp` |
| getGeneralInfo, fetchDomains (import) | `GET /domain/{id}`, `GET /domain` |
| Cancel | Tắt tự gia hạn |
| Delete, getTLDsAndPrices, DNS | Không hỗ trợ → báo lỗi rõ |

## Giới hạn

Thao tác User API không có sẽ **báo lỗi rõ ràng**, không giả thành công. Dịch vụ gốc tính tiền vào tài khoản HiTechCloud của bạn từ lúc tạo.

## Đã kiểm thử

Plugin này **chưa** chạy trong một bản ClientExec thật: ClientExec là phần mềm thương mại và không có giấy phép để thử. Đã kiểm: các lời gọi HiTechCloud mà plugin dùng, chạy trên OTE (27/12/2026, tài khoản sandbox): tra cứu, đăng ký .vn kèm liên hệ + trả số dư, nameserver, khoá, mã EPP, gia hạn + trả số dư; phần nối với ClientExec được kiểm bằng kiểm thử đơn vị với ClientExec giả lập và HTTP giả lập, chạy trong CI. Hãy thử trên ClientExec staging với OTE trước.

## Giấy phép

MIT

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.vi.md)
