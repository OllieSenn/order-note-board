# Order Noteboard

A simple Laravel application that lets staff leave notes against order numbers. Built as a RESTful API with a lightweight single-page frontend.

---

## What It Does

- Submit a note against an order number, with your name and message
- View all notes on a live-updating noteboard
- No page reload needed when submitting — the list updates instantly

---

## Tech Stack

- **Laravel 13** — API routes, Eloquent ORM, migrations
- **SQLite** — simple file-based database, no server setup needed
- **Vanilla JS** — fetch API for talking to the backend, no frameworks

---

## Setup

**1. Clone the repo**
```bash
git clone https://github.com/yourusername/order-note-board.git
cd order-note-board
```

**2. Install dependencies**
```bash
composer install
```

**3. Set up your environment**
```bash
cp .env.example .env
php artisan key:generate
```

**4. Create the SQLite database file**
```bash
touch database/database.sqlite
```

On Windows:
```bash
ni database/database.sqlite
```

**5. Run migrations**
```bash
php artisan migrate
```

**6. Start the server**
```bash
php artisan serve
```

Visit `http://localhost:8000`

---

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/notes` | Returns all notes |
| POST | `/api/notes` | Creates a new note |

**POST body (JSON):**
```json
{
    "order_number": "ORD-1042",
    "author": "Oliver",
    "message": "Customer called to chase delivery."
}
```

---

## Decisions Made

- **SQLite** was chosen to keep setup simple — no database server required to run the project locally
- **No frontend framework** — the UI is straightforward enough that vanilla JS with fetch keeps things simple and avoids unnecessary dependencies
- **HTTP 201 on create** — the POST endpoint returns a proper 201 Created status rather than a generic 200

---

## What I Would Add With More Time

- Filter notes by order number so staff can look up a specific order
- Pagination for when the noteboard gets large
- Delete/edit notes
- Timestamps shown in the user's local timezone
- Form validation feedback per field rather than a single error message
- Notes show newest first to make it feel like a live feed
