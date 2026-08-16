# PHASE 12 — Seed, README và Final Review

## Deliverables

- `database/schema.sql`: chỉ chứa database structure.
- `database/seed.sql`: dữ liệu demo, import sau schema.
- `README.md`: cài đặt, tài khoản, cấu trúc, workflow, security và tests.
- `docs/DEMO_SCRIPT.md`: kịch bản Author → Editor → Guest → Admin.
- `docs/FINAL_CHECKLIST.md`: checklist nghiệm thu.

## Nguyên tắc nghiệm thu

Static/unit policy tests đạt không thay thế integration test. Các mục phụ thuộc MySQL/Apache/browser chỉ được đánh dấu hoàn tất sau khi chạy trên môi trường XAMPP thật.
