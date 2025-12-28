# Blog Management Application (Laravel)

![Project Preview](./public/images/preview_img.png)

A modern and user-friendly **Blog Management System** built with **Laravel**, designed to manage blog posts, categories, users, and more with ease. This project is ideal for learning and deploying a full-stack Laravel application.

---

## Features

- Create, edit, and delete blog posts  
- Category management  
- User authentication & sessions  
- Image upload for posts  
- SEO-friendly slugs  
- Secure authentication system  
- Dashboard for admins  
- Fast & scalable using Laravel MVC

---

## Tech Stack

- **Backend:** Laravel  
- **Frontend:** Blade, Bootstrap  
- **Database:** MySQL  
- **Auth:** Laravel built-in auth  
- **Server:** PHP Artisan  

---

## Environment Configuration

Create a `.env` file in the root directory and configure it like below:

```env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=base64:your_app_key_here
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog_application
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```


## Installation Guide

1. Clone the repository

git clone https://github.com/sumonprodhan-dev/blog-application


2. Go to project directory

cd blog-application


3. Install dependencies

composer install
npm install && npm run dev


4. Generate app key

php artisan key:generate


5. Run migrations

php artisan migrate


6. Start the server

php artisan serve
