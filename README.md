# متجر نظارات بووردبريس + ووكومرس (محلي عبر Docker)

## المتطلبات
- تثبيت Docker Desktop على ويندوز

## التشغيل السريع
1) انسخ ملف البيئة:
```bash
copy .env.example .env
```

2) من داخل مجلد المشروع شغّل:
```bash
docker compose up -d
```

3) افتح المتصفح:
- ووردبريس: `http://localhost:8080`
- phpMyAdmin: `http://localhost:8081`

4) أكمل معالج تنصيب ووردبريس.

5) فعّل WooCommerce من الإضافات.

6) فعّل القالب الطفل: المظهر > القوالب > **Eyewa Child** (تفعيل).

7) من القوائم > أضف جديدًا: أنشئ قائمة رئيسية واربطها بموقع "القائمة الرئيسية".

8) إعدادات الإضافة (WooCommerce > تجربة النظارات):
- سعر بلوكت وسعر فوتوكروميك.
- خيار تفعيل FaceMesh (تجريبي).

9) داخل صفحة المنتج: فعّلي التجربة وارفعي صورة إطار PNG شفاف.

10) استيراد المنتجات: WooCommerce > المنتجات > استيراد > اختر `docs/products-sample.csv`.

## أوامر مفيدة
```bash
docker compose down
```
```bash
docker compose up -d
```
```bash
docker compose logs -f wordpress
```
