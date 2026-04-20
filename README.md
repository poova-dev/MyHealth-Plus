<h1 align="center">🩺 MyHealth+ (MediMind Pro)</h1>
<h3 align="center">AI-Powered Health Analyzer Web Application</h3>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.0-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-5.7+-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/Google%20Gemini-AI-4285F4?style=for-the-badge&logo=google&logoColor=white" />
  <img src="https://img.shields.io/badge/Apache-XAMPP-FB7A24?style=for-the-badge&logo=apache&logoColor=white" />
  <img src="https://img.shields.io/badge/Status-Academic%20Project-green?style=for-the-badge" />
</p>

---

## 📌 Synopsis

**MyHealth+** (MediMind Pro) is a cutting-edge **Health Analyzer Web Application** that leverages **Artificial Intelligence** for preliminary medical assessment. In an era where immediate access to healthcare information is vital, this platform provides users with a reliable, AI-driven first point of contact. The application analyzes symptoms, manages medication data, and helps locate nearby healthcare facilities — all through a user-friendly digital interface.

> ⚠️ **Disclaimer:** This application is intended for **informational and educational purposes only**. It is **not a substitute** for professional medical advice, diagnosis, or treatment.

---

## ✨ Key Features

| Feature | Description |
|---|---|
| 🔐 **User Authentication** | Secure Login & Registration with session management |
| 🧬 **AI Symptom Analyzer** | NLP-based symptom analysis using Google Gemini AI |
| 💬 **AI Health Assistant** | Context-aware chatbot for general health queries |
| 💊 **Medicine Database** | Searchable inventory with price & stock tracking |
| 🗺️ **Facility Locator** | Map-based search for nearby pharmacies & hospitals |
| 🚨 **Emergency Aid** | One-touch emergency dialing & first-aid instructions |

---

## 🛠️ Tech Stack

### Frontend
- **HTML5** — Semantic page structure
- **CSS3** — Glassmorphism design system, responsive grids
- **JavaScript (ES6)** — Async (AJAX) communication without page reloads
- **FontAwesome** — Icon library

### Backend
- **PHP 7.4 / 8.0** — Server-side logic, sessions, DB queries
- **Google Gemini API** — Core AI intelligence for symptom analysis
- **PDO (PHP Data Objects)** — Secure, SQL-injection-proof DB access

### Database
- **MySQL 5.7+** — Relational data management

---

## 🗄️ Database Schema

```sql
-- Users Table
users (id, name, email, password_hash, created_at)

-- Medicines Table
medicines (id, name, brand, price, stock, description)

-- AI Chat History
ai_chat (id, user_id, role, content, timestamp)
```

---

## 🚀 Getting Started (Local Setup)

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + PHP + MySQL)
- A web browser
- Google Gemini API Key → [Get one here](https://ai.google.dev)

### Installation Steps

**1. Clone the repository**
```bash
git clone https://github.com/YOUR_USERNAME/MyHealth-Plus.git
```

**2. Move to XAMPP's htdocs folder**
```bash
mv MyHealth-Plus /Applications/XAMPP/xamppfiles/htdocs/
```

**3. Configure the database**
- Open **phpMyAdmin** → Create a database named `myhealth`
- Import `database.sql` from the project root

**4. Set up config files** *(these are NOT included in the repo for security)*

Create `config/db.php`:
```php
<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'myhealth');
define('DB_USER', 'root');
define('DB_PASS', '');
```

Create `config/genai.php`:
```php
<?php
define('GEMINI_API_KEY', 'YOUR_API_KEY_HERE');
```

**5. Start XAMPP** → Enable Apache & MySQL

**6. Open in browser**
```
http://localhost/MyHealth-Plus/
```

---

## 📁 Project Structure

```
MyHealth-Plus/
├── config/
│   ├── db.php          # ← NOT in repo (gitignored)
│   └── genai.php       # ← NOT in repo (gitignored)
├── assets/             # CSS, JS, Images
├── auth/               # Login / Register logic
├── backend/            # PHP API handlers
│   ├── ai_symptom.php  # Symptom analysis logic
│   ├── ai_chat.php     # AI chat session logic
│   └── medicine_search.php
├── dashboard/          # Post-login dashboard UI
├── index.html          # Landing page
├── login.html
├── register.html
└── database.sql        # DB schema & seed data
```

---

## 📊 System Design

### Architecture (MVC Pattern)
```
User Browser  ──►  HTML/CSS/JS (View)
                        │
                        ▼
              PHP Backend (Controller)
             /           \
      MySQL DB        Gemini AI API
      (Model)         (External Service)
```

### Data Flow Diagram (Level 1)
1. **User → Auth → Session ID**
2. **User → Symptom Input → AI Backend → Result Display**
3. **User → Search Query → DB Controller → Medicine List**
4. **User → Coordinates → Maps API → Nearby Facilities**

---

## ⚙️ Hardware & Software Requirements

| Category | Requirement |
|---|---|
| **Processor** | Intel Core i3 (2.0 GHz) or equivalent |
| **RAM** | 4 GB minimum (8 GB recommended) |
| **Storage** | 500 MB free space |
| **Internet** | Required (for Gemini API & Maps) |
| **OS** | Windows 10/11 or macOS |
| **Web Server** | Apache via XAMPP |
| **PHP** | 7.4 or 8.0+ |
| **MySQL** | 5.7 or higher |

---

## 🧪 Testing

- ✅ **Unit Testing** — Individual PHP functions tested for expected output
- ✅ **Integration Testing** — API connectivity between PHP & Gemini validated
- ✅ **Security Testing** — All queries use prepared statements (PDO)
- ✅ **UI Testing** — Verified responsiveness on mobile & tablet screens

---

## 🔮 Future Enhancements

- [ ] Integration with **wearable devices** for real-time vitals tracking
- [ ] **Multi-language support** for regional accessibility
- [ ] **Admin dashboard** for medicine inventory management
- [ ] **PDF health report** generation after symptom analysis
- [ ] **Push notifications** for medication reminders

---

## 📚 References

1. *PHP and MySQL Web Development* — Luke Welling & Laura Thomson
2. [Official PHP Documentation](https://www.php.net)
3. [Google Generative AI Documentation](https://ai.google.dev)
4. [MDN Web Docs](https://developer.mozilla.org)
5. [FontAwesome Icons Library](https://fontawesome.com)

---

## 👨‍💻 Developed By

**KGASC — Advanced Web Technologies Project**
*Integrating Modern AI in Healthcare Accessibility*

---

<p align="center">
  Made with ❤️ for better healthcare access · 2026
</p>
