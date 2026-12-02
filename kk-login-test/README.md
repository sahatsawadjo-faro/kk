# KK Login Test (WordPress plugin)

Landing page หน้า Login สำหรับ WordPress ชื่อ **KK Login Test**

## วิธีติดตั้ง

1. zip โฟลเดอร์ `kk-login-test/` (หรือคัดลอกไปไว้ที่ `wp-content/plugins/`)
2. WordPress Admin → Plugins → เปิดใช้งาน **KK Login Test**
3. plugin จะสร้างหน้า **KK Login Test** (slug: `kk-login-test`) ให้อัตโนมัติ
   เปิดดูที่ `https://your-site.com/kk-login-test/`

## การใช้งาน

- หน้า landing เต็มจอ (hero + ฟอร์ม login) ใช้ template ของ plugin ไม่ผูกกับ theme
- ใช้ฟอร์มเฉพาะใน page/post อื่นได้ด้วย shortcode: `[kk_login_test redirect="/dashboard"]`
- Login ใช้ระบบของ WordPress (`wp-login.php`) ถ้าผิดพลาดจะกลับมาแสดง error ที่หน้าเดิม
- รองรับมือถือ, โหมดมืด, ปุ่มแสดง/ซ่อนรหัสผ่าน, ลิงก์ลืมรหัสผ่าน/สมัครสมาชิก (ถ้าเปิดในระบบ)

## ข้อควรรู้

- plugin ไม่ได้ทดสอบบน WordPress จริงในรอบนี้ (ตรวจแค่ PHP syntax) ควรลองบน staging ก่อนขึ้น production
- ควรเปิด HTTPS และพิจารณาใส่ rate limit / plugin กัน brute-force (เช่น Limit Login Attempts) เมื่อใช้งานจริง
