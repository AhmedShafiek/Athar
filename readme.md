# Athar

A simple lost-and-found web application built for university students. Students can post tickets for lost items along with their contact information so anyone who finds an item can reach out directly via WhatsApp, and remove tickets once the item is found.

## Features

- **Report Lost Items:** Submit a ticket with your name, WhatsApp number, lost item name, and description.
- **View Active Tickets:** Browse reported lost items directly on the home page.
- **Mark as Found:** Delete tickets once an item has been returned to its owner.
- **Zero Database Setup:** Stores all tickets automatically in a local `tickets.json` file.

## Tech Stack

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Storage:** JSON (`tickets.json`)

## Project Structure

- `index.html` — Main page with project overview and live ticket board
- `style.css` — Stylesheet for `index.html`
- `create_page.css` — Stylesheet for the create-ticket form page
- `script.js` — Fetches tickets from `tickets.json`, displays them, and sends delete requests
- `backend.php` — Processes new ticket submissions and deletes resolved tickets
- `tickets.json` — Auto-generated JSON file storing ticket records

## How to Run Locally

1. Make sure **PHP** is installed on your machine.
2. Open a terminal in the project folder and start the local PHP server:
   php -S localhost:8000
3. Open your browser and go to
    http://localhost:800/index.html

## Authors
- Ahmed Shafiek
- Adham El-Tantawi
- Ahmed Taha