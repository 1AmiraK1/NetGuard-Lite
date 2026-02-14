# NetGuard - WordPress HTTP Request Blocker

**NetGuard** is a lightweight, high-performance WordPress plugin designed to block unwanted outbound HTTP requests using flexible wildcard patterns.

![License](https://img.shields.io/badge/license-GPLv3-blue.svg)
![Version](https://img.shields.io/badge/version-1.0.0-green.svg)
![WordPress](https://img.shields.io/badge/WordPress-6.9%2B-blue.svg)

---

## 🇮🇷 معرفی (فارسی)

**نت‌گارد (NetGuard)** یک افزونه بسیار سبک و تخصصی برای وردپرس است که به شما اجازه می‌دهد کنترل کاملی بر روی درخواست‌های خروجی (Outbound HTTP Requests) سایت خود داشته باشید.

بسیاری از افزونه‌ها و قالب‌ها بدون اطلاع شما به سرورهای خارجی (برای تبلیغات، جمع‌آوری داده، یا چک کردن لایسنس) متصل می‌شوند که باعث **کندی پیشخوان** و **کاهش امنیت** می‌شود. نت‌گارد با هوک زدن به هسته وردپرس (`pre_http_request`)، این درخواست‌ها را قبل از ارسال مسدود می‌کند.

### ✨ ویژگی‌های کلیدی

* **🚀 فوق‌العاده سبک:** بدون فایل CSS یا JS اضافی در فرانت‌اند سایت.
* **🎯 پشتیبانی از Wildcard:** قابلیت مسدود کردن دامنه‌ها با الگوی ستاره (مثلاً `*.google.com` یا `ads.*`).
* **⚡ پرفرمنس بالا:** پردازش و نرمال‌سازی داده‌ها در زمان "ذخیره" انجام می‌شود تا در زمان "اجرا" هیچ فشاری روی سرور نباشد.
* **🎚️ سوئیچ فعال‌سازی (Toggle):** امکان غیرفعال کردن موقت یک قانون بدون نیاز به حذف آن.
* **🛡️ منطق دقیق:** جلوگیری از خطای انسانی با تمیزکاری خودکار ورودی‌ها (حذف http/https و اسلش‌های اضافی).

---

## 🇬🇧 Introduction (English)

**NetGuard** gives you full control over your WordPress site's outbound connections. It allows you to block specific domains or patterns to improve privacy, security, and dashboard performance.

### Key Features

* **Wildcard Support:** Block entire subdomains or patterns (e.g., `*.ads.com`).
* **Toggle Switch:** Enable/Disable rules instantly without deleting them.
* **Performance Optimized:** Data is pre-processed on save; runtime overhead is near zero.
* **Dev-Friendly:** Returns a standard `WP_Error` object for blocked requests (visible in Query Monitor).

---

## 📦 نصب و راه‌اندازی (Installation)

1.  فایل zip افزونه را دانلود کنید.
2.  در پنل وردپرس به مسیر **افزونه‌ها > افزودن** بروید.
3.  پلاگین را آپلود و فعال کنید.
4.  به منوی **تنظیمات > NetGuard** بروید.

---

## ⚙️ راهنمای استفاده (Usage Examples)

در صفحه تنظیمات، می‌توانید قوانین مسدودسازی را وارد کنید. این افزونه از دو حالت پشتیبانی می‌کند، اما حالت **Wildcard** پیشنهاد می‌شود.

### مثال‌های کاربردی (Common Patterns)

| ورودی کاربر | توضیحات |
| :--- | :--- |
| `example.com` | فقط درخواست‌ها به `example.com` مسدود می‌شوند. |
| `*.example.com` | تمام ساب‌دامین‌ها (مثل `api.example.com`, `cdn.example.com`) مسدود می‌شوند. |
| `ads.*` | تمام دامنه‌هایی که با `ads.` شروع شوند مسدود می‌شوند. |
| `*track*` | هر دامنه‌ای که کلمه `track` در آن باشد مسدود می‌شود (استفاده با احتیاط!). |

> **نکته:** نیازی به وارد کردن `http://` یا `https://` نیست. پلاگین به صورت خودکار آنها را حذف می‌کند.

---

## 🛠️ توسعه‌دهندگان (For Developers)

این پلاگین از فیلتر `pre_http_request` استفاده می‌کند. اگر درخواستی مسدود شود، یک آبجکت `WP_Error` با کد `netguard_blocked` برگردانده می‌شود.

برای مشاهده درخواست‌های مسدود شده در محیط توسعه، پیشنهاد می‌شود از افزونه **Query Monitor** استفاده کنید. درخواست‌های بلاک شده با رنگ قرمز در بخش "HTTP API" نمایش داده می‌شوند.

```php
// Example of the error object returned
if ( is_wp_error( $response ) && $response->get_error_code() === 'netguard_blocked' ) {
    // Request was blocked by NetGuard
}