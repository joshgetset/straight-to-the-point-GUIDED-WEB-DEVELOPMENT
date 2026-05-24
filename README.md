![Straight to the Point logo](assets/logo-full.svg)

# Straight to the Point

![PHP](https://img.shields.io/badge/PHP-%3E%3D8.0-blue?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-%3E%3D5.7-4479A1?logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-%3C%2F%3E-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-%23F7DF1E-1572B6?logo=css3&logoColor=white)

A responsive local archery booking website built with plain PHP, HTML, CSS, and MySQL. Designed for easy deployment on Laragon or any local PHP development stack.

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Demo Pages](#demo-pages)
- [Technology Stack](#technology-stack)
- [Installation](#installation)
- [Configuration](#configuration)
- [Database](#database)
- [How to Use](#how-to-use)
- [Project Structure](#project-structure)
- [Customization](#customization)
- [License](#license)

## Overview

Straight to the Point is a polished booking interface for an archery fitness studio. It supports user authentication, class selection, booking management, and contact submission using a lightweight PHP backend.

## Features

- Member login and signup flows
- Class browsing with details modal
- Bookings saved to a MySQL database
- User booking dashboard with view and cancel actions
- Contact form with backend handling
- Responsive page layouts for desktop and mobile
- Consistent branding with a custom logo and color palette

## Demo Pages

- `index.html` — Home
- `classes.html` — Class catalog
- `instructors.html` — Instructor profiles
- `about.html` — About the studio
- `contact.html` — Contact form
- `login.html` — Login page
- `signup.html` — Signup page

## Technology Stack

- PHP 8+ (server-side form processing)
- MySQL (data persistence)
- HTML5 / CSS3
- Vanilla JavaScript for modals, carousels, and booking interactions
- Google Fonts: Montserrat, Open Sans

## Installation

1. Clone or copy this repository into your Laragon `www` folder:
   ```bash
   C:\laragon\www\straight_to_the_point
   ```
2. Import the database schema:
   - Use `db.sql` to create the primary schema and tables.
3. Create the app configuration file:
   ```bash
   copy actions\config.sample.php actions\config.php
   ```
4. Update `actions/config.php` with your local database credentials.
5. Start Laragon and open:
   ```text
   http://localhost/straight_to_the_point
   ```

## Configuration

- `actions/config.sample.php` contains sample database connection settings.
- Copy it to `actions/config.php` and update `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD`.
- Default Laragon credentials are typically `root` with an empty password.

## Database

- Main schema: `db.sql`
- Legacy migration helper: `db_update_users.sql`
- Production-ready schema file: `db_staright_to_the_point_db.sql`

### Notes

- Bookings are stored in the `bookings` table.
- User authentication is handled in `actions/login.php`, `actions/signup.php`, and `actions/logout.php`.
- The contact form uses `actions/contact.php`.

## How to Use

- Register a new account via `signup.html`.
- Log in using `login.html`.
- Browse available classes at `classes.html`.
- View class details and book sessions.
- Use `My Classes` to track upcoming bookings.

## Project Structure

- `index.html` — landing page
- `classes.html` — class booking and schedule dashboard
- `instructors.html` — instructor profiles
- `about.html` — company story
- `contact.html` — contact form
- `actions/` — backend PHP handlers
- `assets/` — images and logo assets
- `db.sql` — initial database schema
- `db_staright_to_the_point_db.sql` — final database schema
- `db_update_users.sql` — migration helper for legacy schemas

## Customization

- Update brand colors in `styles.css`
- Replace logos in `assets/logo-full.svg` and `assets/logo-alt-white.svg`
- Add new classes or instructors by editing the HTML and JavaScript data objects

## License

This project is provided as-is for demo and local development purposes.

---

![Logo alternate](assets/logo-alt-white.svg)
