# Smart Complaint Response System

![Smart Complaint Hero](images/smart_complaint_hero.jpg)

The **Smart Complaint Response System** is a robust web application designed to handle user complaints, track lost and found items, and manage emergency alerts effectively. It offers a comprehensive set of tools for both users and administrators to ensure issues are documented, tracked, and resolved in a timely manner.

## 🚀 Features

- **User Authentication:** Secure login, registration, password reset, and OTP verification capabilities.
- **Complaint Management:** Users can submit detailed complaints, and administrators can track, update the status, and resolve them.
- **Lost & Found Portal:** Dedicated sections for users to report lost items and declare found items.
- **Emergency Alerts:** Users can trigger emergency alerts that are immediately visible to the administration.
- **Admin Dashboard:** A centralized, feature-rich dashboard for administrators to monitor the system's status, view all complaints, manage users, and handle emergencies.

![Smart Complaint Dashboard](images/smart_complaint_dashboard.jpg)

## 🛠️ Technology Stack

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Database:** MySQL

## ⚙️ Installation & Setup

Follow these steps to set up the project on your local machine:

1. **Clone the repository:**
   ```bash
   git clone https://github.com/aniket6391/Smart-Complaint-Response-System.git
   cd Smart-Complaint-Response-System
   ```

2. **Database Configuration:**
   - Create a new MySQL database named `complaint_system`.
   - Import the provided SQL file located at `admin/complaint_system.sql` into the newly created database.

3. **Configure Database Connection:**
   - Open `config.php` in the root directory.
   - Update the database credentials (username, password) according to your local MySQL setup if necessary (default is set to `root` with no password).

4. **Run the Application:**
   - Ensure you are running a local server environment such as XAMPP, WAMP, or MAMP.
   - Move the project directory to your server's root folder (e.g., `htdocs` for XAMPP or `www` for WAMP).
   - Open your browser and navigate to `http://localhost/Smart-Complaint-Response-System` to access the application.

## 📁 Project Structure

- `index.php`: Landing page
- `admin/`: Contains all administrator-facing files, including dashboard and settings.
- `uploads/`: Directory intended for file or image uploads.
- `vendor/`: Composer dependencies (if any).
- `*.php`: Various files for user modules (login, register, complaints, lost & found, emergency).
