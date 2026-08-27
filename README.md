# UniDeals Malaysia 

A full-stack web platform where Malaysian university students can discover exclusive deals and discounts from local and national brands — food, transport, tech, and more.

🔗 **Live site:** [unideals.page.gd](http://unideals.page.gd)

## Features

**For students:**
- Browse deals by category and university
- Search deals by brand or keyword
- Create an account and save favourite deals
- View saved deals in a personal dashboard

**For admins:**
- Secure admin login with session-based authentication
- Full CRUD for deals and merchants
- Assign deals to specific universities (many-to-many relationships)
- Toggle deals active/inactive without deleting them

## Tech Stack

- **Backend:** PHP, MySQL (prepared statements throughout for SQL injection protection)
- **Frontend:** HTML, CSS, Vanilla JavaScript
- **Auth:** Session-based authentication with bcrypt password hashing
- **Hosting:** InfinityFree

## Database Design

The database uses a relational structure with a many-to-many relationship between deals and universities, since a single deal can apply to multiple universities and vice versa. Key tables: `deals`, `merchants`, `categories`, `universities`, `deal_universities`, `users`, `saved_deals`, `admins`.

## What I learned

This project took me through the full stack — from designing the database schema and relationships, to building secure authentication with password hashing and prepared statements, to handling many-to-many relationships in both the database and application logic, to deploying and debugging a live production environment.

## Screenshots

<img width="1897" height="927" alt="image" src="https://github.com/user-attachments/assets/39347fd9-d7ee-418b-b8c7-45f9401cf9bb" />
*Homepage with live deals, filtering, and search*

<img width="1872" height="822" alt="image" src="https://github.com/user-attachments/assets/0ddb0541-ca74-4acc-9cb3-2aed3537638a" />
*Admin dashboard with deal management*

<img width="1886" height="907" alt="image" src="https://github.com/user-attachments/assets/b46c1023-cb93-4a64-92c3-cfca9d901dee" />
*Deal detail page*
