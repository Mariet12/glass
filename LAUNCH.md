# إطلاق المشروع ونشره

## محليًا
1) انسخ `.env.example` إلى `.env` وعدّل القيم عند الحاجة.
2) شغّل الحاويات:
```bash
docker compose up -d
```
3) ادخل إلى `http://localhost:8080` وأكمل التنصيب.
4) فعّل WooCommerce وفعّل إضافة `Glass Try-On & Lens Selection`.

## رفع المنتجات (نموذج CSV)
- استخدم WooCommerce > المنتجات > استيراد.
- ملف نموذج CSV سيكون في `docs/products-sample.csv`.

## على الخادم (Production)
- جهّز خادم بـ Docker وTraefik/NGINX.
- عرّف متغيرات البيئة الآمنة.
- فعّل النسخ الاحتياطي لقاعدة البيانات ووسائط `wp-content/uploads`.

## ملاحظات أمنية
- غيّر كلمات المرور الافتراضية.
- فعّل HTTPS.
- حدّث ووردبريس والإضافات دوريًا.
