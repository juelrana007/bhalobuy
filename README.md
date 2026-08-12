# BhaloBuy - Dynamic E-commerce System

## 🚀 বৈশিষ্ট্য

### Admin Panel Features
- **সম্পূর্ণ Dynamic** - সাইটের নাম, লোগো, ডেলিভারি চার্জ, বাটন টেক্সট সব এডমিন প্যানেল থেকে পরিবর্তনযোগ্য
- প্রোডাক্ট, ক্যাটাগরি, ব্র্যান্ড ম্যানেজমেন্ট
- অর্ডার ম্যানেজমেন্ট (স্ট্যাটাস ট্র্যাকিং)
- কাস্টমার ম্যানেজমেন্ট
- কুপন সিস্টেম
- স্লাইডার/ব্যানার ম্যানেজমেন্ট
- SEO সেটিংস
- সোশ্যাল মিডিয়া সেটিংস
- পেমেন্ট মেথড কনফিগারেশন
- ডাটাবেজ ব্যাকআপ
- অ্যাক্টিভিটি লগ
- মাল্টি-অ্যাডমিন সাপোর্ট

### User Panel Features
- রেসপনসিভ ডিজাইন
- প্রোডাক্ট ক্যাটাগরি ও সার্চ
- শপিং কার্ট
- অর্ডার প্রসেস
- হোয়াটসঅ্যাপ/মেসেঞ্জার ইন্টিগ্রেশন
- নিউজলেটার সাবস্ক্রিপশন

## 📋 ইনস্টলেশন গাইড

### ধাপ ১: সার্ভার সেটআপ
XAMPP/WAMP/MAMP ইনস্টল করুন এবং Apache + MySQL চালু করুন।

### ধাপ ২: ফাইল কপি
`bhalobuy` ফোল্ডারটি `htdocs` (XAMPP) বা `www` (WAMP) এ কপি করুন।

### ধাপ ৩: ডাটাবেজ তৈরি
1. phpMyAdmin খুলুন (http://localhost/phpmyadmin)
2. `database.sql` ফাইল ইমপোর্ট করুন

### ধাপ ৪: কনফিগারেশন
`includes/config.php` ফাইলে আপনার ডাটাবেজ তথ্য দিন:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'bhalobuy');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', 'http://localhost/bhalobuy');
```

### ধাপ ৫: এডমিন লগইন
- URL: http://localhost/bhalobuy/admin/
- ইমেইল: admin@bhalobuy.com
- পাসওয়ার্ড: password

## 🎯 Dynamic ফিচার ব্যবহার

এডমিন প্যানেলে যেকোনো সেটিংস পরিবর্তন করলে সাইটে অটো রিফ্লেক্ট হবে:

1. **সাইটের নাম** → সেটিংস > সাধারণ
2. **ডেলিভারি চার্জ** → সেটিংস > ডেলিভারি
3. **বাটন টেক্সট** → সেটিংস > বাটন
4. **পেমেন্ট** → সেটিংস > পেমেন্ট
5. **রঙ** → সেটিংস > ডিজাইন
6. **SEO** → সেটিংস > SEO

## 📂 ফাইল কাঠামো

```
bhalobuy/
├── admin/              # অ্যাডমিন প্যানেল
│   ├── includes/       # Header, Footer, Sidebar
│   ├── assets/         # Admin CSS/JS
│   └── *.php           # Admin Pages
├── api/                # AJAX API
├── assets/             # Site CSS/JS
├── includes/           # Config, Functions, Header, Footer
├── uploads/            # Uploaded files
├── *.php               # User-facing pages
├── database.sql        # Database structure
└── .htaccess           # URL rewriting
```

## 🔧 প্রয়োজনীয়

- PHP 7.4+
- MySQL 5.7+
- Apache with mod_rewrite
- XAMPP/WAMP/MAMP

## 📝 লাইসেন্স

MIT License
