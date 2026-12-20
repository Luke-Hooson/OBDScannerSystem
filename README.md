# OBD-II Diagnostic System

A web app that turns cryptic OBD-II fault codes into plain English, so everyday drivers can understand what's wrong with their car and talk to mechanics with more confidence.

Built as a team project for the **5200COMP** module at Liverpool John Moores University (2025–26). Final grade: **85%**.

## Features

- **Run Scan:** simulates reading fault codes (DTCs) from a vehicle's ECU and shows each code with a plain-English description and a severity rating (Low / Medium / High).
- **Save to history:** stores scan results against a vehicle registration, using the session to carry results between the scan and save steps.
- **Manual Lookup:** enter any code (e.g. `P0300`) to see what it means and how serious it is.
- **Scan History:** look up every previous scan for a registration, grouped by date.

## Accessibility

The interface was designed to meet **WCAG 2.1** guidelines, including:

- Labels on every form input (1.3.1) and structured data tables
- Minimum 4.5:1 colour contrast on all text (1.4.3)
- Buttons at least 44×44 px (2.5.5)
- Clear, announced error messages using `role="alert"` (3.3.1)
- An accessible hamburger menu with `aria-label` and `aria-expanded` (4.1.2)

## Tech stack

- **PHP:** server-side logic, form handling and sessions
- **HTML / CSS:** responsive layout with a collapsible sidebar
- **jQuery:** navigation toggle
- **JSON:** fault-code dataset and scan-history storage

## Design notes

- **Input validation:** registrations and codes are trimmed and upper-cased so lookups are always consistent.
- **XSS protection:** all user input and stored data is escaped with `htmlspecialchars` before display.
- **Simulated hardware:** the scan generates random codes from the dataset, so the app can be demoed without an OBD-II adapter. A real adapter could replace this step without changing the rest of the app.
- **Sample data:** the fault-code dataset was generated with AI for testing.

## Running it locally

1. Install PHP 8+ (or use XAMPP).
2. From the project folder, run:
   ```
   php -S localhost:8000
   ```
3. Open `http://localhost:8000/app/index.php`.

Make sure `data/history.json` is writable so scans can be saved.

## Project structure

```
app/    PHP pages: index, scan, manual, history
css/    Stylesheet
js/     jQuery for the navigation menu
data/   dtc_codes.json (fault-code dataset), history.json (saved scans)
```

## Team

Built by a team of 4 students.

## Possible improvements

- Connect a real OBD-II Bluetooth adapter instead of simulated scans
- Move storage from JSON files to a relational database
- Add user accounts so history is private to each driver
