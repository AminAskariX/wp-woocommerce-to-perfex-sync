# 🔄 Perfex Sync for WordPress & WooCommerce

[فارسی](#فارسی) · [English](#english)

<a id="فارسی"></a>
## 🇮🇷 فارسی

نمونهٔ افزونهٔ وردپرس برای ارسال دادهٔ کاربران ثبت‌نامی و برخی سفارش‌های ووکامرس به یک API پیکربندی‌شده.

### ⚙️ رفتار فعلی

- هوک `user_register` نام و ایمیل کاربر را ارسال می‌کند.
- هوک `woocommerce_thankyou` فقط برای سفارشی که کاربر ثبت‌نام‌شدهٔ مرتبط دارد تلاش به ارسال اطلاعات می‌کند.
- صفحهٔ «Sync to Perfex» فیلدهای نشانی API و کلید را ذخیره می‌کند؛ درخواست POST با JSON و هدر Bearer ارسال می‌شود.

### 🛠️ نصب و پیکربندی

فایل‌های مخزن را در پوشه‌ای زیر `wp-content/plugins/` بگذارید، افزونه را فعال کنید و در صفحهٔ تنظیمات نشانی endpoint و کلید معتبر را وارد کنید. ابتدا با API آزمایشی و دادهٔ غیرواقعی جریان را بررسی کنید.

### ⚠️ محدودیت‌های مهم

مخزن endpoint مشخصی برای Perfex ارائه نمی‌کند و سازگاری با نصب شما باید بررسی شود. ارسال فقط با آدرس HTTPS عمومی معتبر و کلید تنظیم‌شده انجام می‌شود؛ تغییر مسیر HTTP مجاز نیست. پاسخ‌های خارج از 2xx خطا محسوب می‌شوند و بدنهٔ پاسخ در لاگ ذخیره نمی‌شود. تکرار خودکار و تضمین عدم ارسال تکراری هنوز پیاده‌سازی نشده‌اند. فایل `functions.php` اکنون فقط یک پوستهٔ سازگاری است و تعریف تکراری توابع یا هوک‌ها ندارد.

### 💡 جریان داده

این نمونه برای وصل‌کردن رویدادهای وردپرس به یک endpoint خارجی طراحی شده است. پس از ثبت کاربر، نام و ایمیل او در قالب JSON ارسال می‌شود. در مسیر ووکامرس، هوک صفحهٔ تشکر سفارش را بررسی می‌کند و اگر سفارش به کاربر ثبت‌شده وصل باشد، اطلاعات او را نیز می‌فرستد. پیکربندی از صفحهٔ مدیریت وردپرس خوانده می‌شود.

### 🧩 نقشهٔ فایل‌ها

| فایل | نقش |
| --- | --- |
| `index.php` | نقطهٔ ورود افزونه، تنظیمات و هوک‌های فعال |
| `functions.php` | پوستهٔ سازگاری قدیمی، بدون تعریف توابع یا هوک‌ها |
| `admin.js` و `style.css` | دارایی‌های همراه مخزن |

> 🔎 این کد قرارداد API پرفکس را تأیید نمی‌کند. قبل از اتصال دادهٔ واقعی، ساختار endpoint، مجوز دسترسی، پاسخ‌های خطا و جلوگیری از ارسال تکراری را در محیط آزمایشی بررسی کنید.

### چک‌لیست بررسی پیش از انتشار

- از محیط آزمایشی و کاربران ساختگی استفاده کنید؛ کلید API واقعی را در مخزن یا گزارش خطا منتشر نکنید.
- ثبت‌نام کاربر و سفارش کاربر ثبت‌شده را جداگانه بررسی کنید؛ سفارش مهمان نباید باعث ارسال اطلاعات کاربر شود.
- وضعیت‌های 2xx، 401، 429، 500 و قطعی شبکه را در endpoint آزمایشی بررسی کنید. فقط 2xx باید موفق شناخته شود.
- قبل از استفادهٔ واقعی، سیاست نگهداری اطلاعات، جلوگیری از ارسال تکراری و حذف اطلاعات حساس از لاگ‌ها را بررسی کنید.

### 👤 پدیدآورنده و حقوق نشر

© م.امین عسکری (M. Amin Askari). [GitHub](https://github.com/AminAskariX) · [وب‌سایت](https://aminaskarix.ir)

### 📜 مجوز

این پروژه تحت مجوز MIT منتشر شده است؛ متن کامل در [LICENSE](LICENSE) آمده است.

<a id="english"></a>
## 🇬🇧 English

A WordPress plugin prototype that posts registration data and selected WooCommerce customer data to a configured API.

### ⚙️ Current behavior

- `user_register` sends a registered user's name and email.
- `woocommerce_thankyou` attempts to send customer data only when the order has an associated registered user.
- The “Sync to Perfex” admin page saves an API URL and key; requests are JSON POSTs with a Bearer header.

### 🛠️ Install and configure

Place the repository files in a folder under `wp-content/plugins/`, activate the plugin, and supply a valid endpoint and key in its settings page. First verify the flow against a test API with non-sensitive data.

### ⚠️ Important limitations

The repository does not specify a working Perfex endpoint; verify compatibility with your own installation. A configured public HTTPS endpoint and key are required; redirects are disabled, non-2xx responses are rejected, and response bodies are not logged. Automatic retries and duplicate prevention remain unimplemented. `functions.php` is now a compatibility stub without duplicate functions or hooks.

### 💡 Data flow

This prototype connects WordPress events to an external endpoint. Registration sends a user's name and email as JSON. The WooCommerce thank-you hook also sends data when an order is linked to a registered user. The destination and key come from the WordPress settings page.

### 🧩 Repository map

| File | Purpose |
| --- | --- |
| `index.php` | Plugin entry point, settings, active hooks |
| `functions.php` | Guarded legacy compatibility stub; no hooks or function definitions |
| `admin.js` and `style.css` | Additional checked-in assets |

> 🔎 This code does not prove compatibility with a particular Perfex API contract. Before sending real data, test the endpoint schema, permissions, error responses, and duplicate handling in a staging environment.

### Pre-release staging checklist

- Use a staging installation with synthetic customers; never commit live API credentials or include them in bug reports.
- Exercise registration and a registered customer's order separately. Guest orders should not send registered-user data.
- Exercise 2xx, 401, 429, 500 and network failure responses against a test endpoint. Only 2xx responses should be accepted.
- Verify data retention, duplicate prevention and removal of sensitive data from logs before a live deployment.

### 👤 Author and copyright

Copyright © M. Amin Askari (م.امین عسکری). [GitHub](https://github.com/AminAskariX) · [Website](https://aminaskarix.ir)

### 📜 License

This project is licensed under MIT. See [LICENSE](LICENSE) for the full terms.


## Transport regression checks / آزمون ارتباط

Run `php -l index.php` and `php tests/transport.php` from the repository root. The test stubs WordPress functions and checks transport decisions; a real WordPress/WooCommerce staging environment and your CRM API contract must still be verified. Internal/private destinations are intentionally not supported by this transport.
