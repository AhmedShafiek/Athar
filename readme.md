# Athar

A simple lost-and-found web application built for university students. Students can post tickets for lost items along with an optional photo and their contact information so anyone who finds an item can reach out directly via WhatsApp, and remove tickets once the item is found.

## Features

- **Report Lost Items:** Submit a ticket with your name, WhatsApp number, lost item name, description, and an optional item photo.
- **View Active Tickets:** Browse reported lost items and attached photos directly on the home page.
- **Mark as Found:** Delete tickets (and their uploaded images) once an item has been returned to its owner.
- **Zero Database Setup:** Stores all tickets automatically in a local `tickets.json` file and uploaded photos in `uploads/`.

## Tech Stack

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Storage:** JSON (`tickets.json`) & local `uploads/` folder

## Project Structure

- `index.html` — Main page with project overview and live ticket board
- `style.css` — Stylesheet for `index.html`
- `create_page.html` — Form page for creating a new lost-item ticket
- `create_page.css` — Stylesheet for the create-ticket form page
- `script.js` — Fetches tickets from `tickets.json`, displays them with images, and sends delete requests
- `backend.php` — Processes new ticket submissions, handles image uploads, and deletes resolved tickets
- `tickets.json` — Auto-generated JSON file storing ticket records
- `uploads/` — Auto-created folder storing uploaded item photos

## How to Run Locally

1. Make sure **PHP** is installed on your machine.
2. Open a terminal in the project folder and start the local PHP server:
   ```bash
   php -S localhost:8000
   ```
3. Open your browser and go to:
   ```text
   http://localhost:8000/index.html
   ```

## Authors

- **Ahmed Shafiek**
- **Adham El-Tantawi**
- **Ahmed Taha**
