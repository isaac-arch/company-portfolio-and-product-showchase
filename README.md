# Isaac Arch Technologies — Company Portfolio & Product Showcase

## Project Title
Isaac Arch Technologies — Company Portfolio & Product Showcase

## Description
A multi-page, offline-ready company portfolio website built with HTML (inline CSS), PHP and MySQL.
This demo project showcases products, services, gallery, team and contact functionality. It is designed
to run locally using XAMPP. No login required.

## Features
- 8 pages: Home, About, Products, Services, Gallery, FAQs, Team, Contact
- Products, gallery and team pages are dynamic and load data from MySQL
- Contact form saves messages to the database
- Inline CSS only, using colors: Blue (#007BFF), Black (#000000), Green (#28A745), Yellow (#FFC107)
- Offline mode: runs fully on localhost with XAMPP

## Folder Structure

company_site/ │ index.php │ about.html │ services.html │ faqs.html │ team.php │ products.php │ gallery.php │ contact.php │ save_message.php │ config.php │ sql_database.sql │ README.md └── images/

## Requirements
- XAMPP (Apache + MySQL)
- Web browser (Chrome, Edge, Firefox)
- Place image files (optional) in `images/` folder for gallery, products and team photos

## Installation & How to Run (step-by-step)
1. Install XAMPP from https://www.apachefriends.org (if not installed).
2. Start **XAMPP Control Panel** and click **Start** beside **Apache** and **MySQL**. They should turn green.
3. Copy the entire `company_site` folder into `C:/xampp/htdocs/`.
4. Open your browser and go to `http://localhost/phpmyadmin`.
5. In phpMyAdmin:
   - Click the **Import** tab
   - Choose the file `sql_database.sql` from the project root
   - Click **Go**
   This will create the `company_db` database and the sample data (products, gallery, team tables).
6. Place any images you want to use into `C:/xampp/htdocs/company_site/images/` using the filenames used in `sql_database.sql` (e.g. product1.jpg).
7. Open the site in your browser:
   - Home: `http://localhost/company_site/` or `http://localhost/company_site/index.php`
   - Products: `http://localhost/company_site/products.php`
   - Gallery: `http://localhost/company_site/gallery.php`
   - Team: `http://localhost/company_site/team.php`
   - Contact: `http://localhost/company_site/contact.php`
8. Use the contact form to submit messages. Messages are saved to `messages` table in the `company_db` database.

## Troubleshooting
- If you see **404 Not Found**, confirm folder name is `company_site` and it is inside `C:/xampp/htdocs/`.
- If you see DB errors, open `config.php` and ensure credentials are correct (`root` with no password for default XAMPP).
- If products or team pages show empty lists, import `sql_database.sql` and/or add content via phpMyAdmin.

## Security Notes
This is a demo project for local/offline use. For production:
- Use prepared statements / parameterized queries
- Hash and secure user credentials (if adding login)
- Sanitize and validate all inputs
- Protect file uploads and restrict file types

## Next steps (optional)
- Add a simple admin panel to manage products and gallery
- Add image upload with file size/type checks
- Add search and product filtering


---

Final instructions — how to proceed right now

1. Create folder C:/xampp/htdocs/company_site/ and subfolder images/.


2. Create files exactly as above (copy+paste contents into corresponding files).


3. Start XAMPP, start Apache and MySQL.


4. Open http://localhost/phpmyadmin and import sql_database.sql.


5. Visit http://localhost/company_site/ to view the site.


6. Place any images you have into company_site/images/ — if none, the site still works.