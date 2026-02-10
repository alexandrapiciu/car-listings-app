# CarLink: Advanced Car Listing Platform

CarLink is a dedicated web application designed to facilitate the buying and selling of vehicles. It focuses on user efficiency, specialized filtering, and accessibility, providing a streamlined alternative to general marketplace platforms.

## Core Features

* **Tailored Search Functionality:** Optimized specifically for automotive queries to deliver relevant results faster than general-purpose classified sites.
* **Multi-Field Filtering:** Allows users to select multiple criteria within the same field simultaneously for high-speed, customized searches.
* **Beginner Driver Compliance:** A dedicated section that automatically filters for vehicles with less than 100 horsepower (HP) to comply with specific road safety regulations for new drivers.
* **Decision-Support Quiz:** An interactive personality and needs-based quiz that suggests the most suitable vehicle types for undecided buyers.
* **Seller Appointment System:** Enables sellers to submit vehicle information to schedule professional evaluations with company representatives.
* **News and Multimedia:** Features a specialized section for automotive innovations, competition news, and quick-preview access to industry trends.
* **Free Accessibility:** Provides a platform where users can list and browse vehicles without the listing fees commonly found on competing sites.

## Application Architecture

### Frontend
* **Home Page:** Includes a company description, a modal-based authentication system, and a comprehensive navigation panel.
* **Listing Pages:** Dynamic forms that process multi-select filters and display database results in real-time.
* **Responsive UI:** Developed using HTML, CSS, and JavaScript to ensure compatibility across desktop and mobile devices.

### Backend and Database
* **PHP Logic:** Handles form submissions, server-side filtering, and database communication.
* **SQL Database:** Stores persistent data for vehicle listings, user accounts, and appointment requests.
* **Data Integrity:** Implements mandatory fields for technical car data while allowing optional fields (such as photos) to be stored as null.

## Technical Specifications

* **Languages:** HTML, CSS, JavaScript, PHP, SQL
* **Frameworks:** Bootstrap (for responsive grid and components)
* **Server Requirement:** Apache/PHP environment (e.g., XAMPP or MAMP)
* **Database Engine:** MySQL

## Installation and Setup

1.  Clone the repository to your local machine.
2.  Move the project folder into your server's root directory (e.g., htdocs or www).
3.  Access phpMyAdmin and create a new database.
4.  Import the provided .sql file to initialize the tables and sample data.
5.  Update the database connection credentials in the mysql.php file.
6.  Navigate to the home.html file via your local server address (e.g., http://localhost/project-name/home.html).