1. Prerequisites

Before running the project, make sure you have:
XAMPP installed on your system
PHP 8.x or higher
MySQL
Modern web browser Chrome.

2. Above is the directory structure of my project.

career_website/
│
├── index.php
├── about.php
├── services.php
├── inquiry.php
├── terms.php
├── privacy-policy.php
├── sitemap.php
│
├── /assets/
│ ├── /css/
│ ├── /js/
│ ├── /images/
│
├── /includes/
│ ├── header.php
│ ├── navbar.php
│ ├── footer.php
│
├── /pages/
│ ├── db_connect.php
│ ├── process_inquiry.php
│
└── README.md

This is the actual php files
careerpath/
├── includes/
│ └── navbar.php
├── index.php
├── services.php
├── inquiry.php
├── terms.php
├── privacy.php
├── sitemap.php
└── db.php

3. Database Setup
   Open phpMyAdmin (usually at http://localhost/phpmyadmin/)
   Create a new database named:

business_website

after that create above table
CREATE TABLE inquiries (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
mobile VARCHAR(15),
service VARCHAR(100),
message TEXT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

Ensure table inquiries is created with the following columns:
id, name, email, mobile, service, message, created_at

Before using this website or project you need to have this project setup.
So create this table before starting it;otherwise it can show php errors.

4. you need to have this connection which is also present in db_connect.php file.

5. Running the Website Locally
   Copy the project folder into htdocs XAMPP
   Start Apache and MySQL from XAMPP control panel
   Open browser and visit:
   http://localhost/career_website/
   Navigate through pages:
   Home → About → Services → Inquiry Form → Terms → Privacy → Sitemap

6. Inquiry Form
   Submits data to MySQL table inquiries
   On success, a confirmation message is displayed
   Test by submitting sample inquiries

7. Optional Features
   WhatsApp “ICON” floating button
   Google Maps embed
   most important dark theme is also available.

8. Notes
   Fully responsive across mobile, tablet, and desktop

9. AI Content
   All text content was generated using ChatGPT targeting business-specific keywords
   Keywords per page example:
   Discover Your True Potential,Empowering students and professionals with personalized career guidance. Achieve your dreams with India’s trusted career consultants.

10. Page-wise Time Taken (Development Log)

Home Page – 2.5 hours
(Hero banner, services, testimonials, CTA, responsiveness)

About Page – 1 hour
(Company overview, mission, vision, team section)

Services Page – 1.5 hours
(Service cards, icons, layout, responsiveness)

Inquiry Form Page – 3 hours
(Form UI, validation, database insert, success message)

Terms & Conditions Page – 30 minutes
(Static content formatting)

Privacy Policy Page – 30 minutes
(Static content formatting)

Sitemap Page – 45 minutes
(Dynamic PHP sitemap listing all URLs)

Header / Footer / Navbar Includes – 1 hour
(Modular PHP structure with include files)

Database Setup – 45 minutes
(Table creation, config, SQL export)

On-Page SEO – 1 hour
(Meta tags, heading structure, alt tags, internal links)

Schema Markup (JSON-LD) – 45 minutes
(LocalBusiness, Contact & Services schema)

Testing & Debugging – 1 hour
(Cross-browser and responsive testing)

Documentation & Final Packaging – 30 minutes
(README, SQL, ZIP, final validation)

Total Time Spent: ~15 hours

11. I would like to mention that I am fully capable of building a much larger and more UI-rich website. However, for this assignment, instead of expanding the UI unnecessarily, I chose to focus on functionality, quality, clean structure, and real-world features.

All the required functionalities mentioned in the project scope have been implemented, and I have also included the optional enhancements you suggested. My priority was to deliver a fully working, responsive, optimized, and professional website that aligns with the expectations of actual business clients.

THANK YOU !!
