# Postman Setup Guide for ALBARINA API

## 📥 Step 1: Import Postman Collection

### Option A: Import from File (Recommended)
1. Open **Postman**
2. Click **"Import"** (top-left)
3. Select **"Upload Files"** tab
4. Choose: `C:\xampp\htdocs\Albarina\ALBARINA.postman_collection.json`
5. Click **"Import"**

### Option B: Create Manually
Follow the examples below to set up requests manually.

---

## 🔧 Environment Setup

### Base URL
```
https://localhost/ALBARINA
```

### Environment Variables (Set in Postman)
```json
{
  "baseUrl": "https://localhost/ALBARINA",
  "login_identifier": "admin@example.com",
  "login_password": "123123"
}
```

**To set variables in Postman:**
1. Click **"Environments"** (left sidebar)
2. Click **"Create"** or select existing environment
3. Add variables above
4. Select the environment from dropdown (top-right)

---

## 🔐 API Endpoints & Examples

### 1. **GET - Initialize Login (Get CSRF Token)**

**URL:**
```
https://localhost/ALBARINA/api/login.php
```

**Method:** `GET`

**Response (Example):**
```json
{
  "success": true,
  "csrf_token": "a1b2c3d4e5f6g7h8",
  "captcha": "captcha_token_here"
}
```

**What to do:**
- Save the `csrf_token` for the next request
- Save the `captcha` value

---

### 2. **POST - Login (JSON Format)**

**URL:**
```
https://localhost/ALBARINA/api/login.php
```

**Method:** `POST`

**Headers:**
```
Content-Type: application/json
```

**Body (raw JSON):**
```json
{
  "csrf_token": "a1b2c3d4e5f6g7h8",
  "login_identifier": "admin@example.com",
  "password": "123123",
  "captcha": "captcha_token_here"
}
```

**Example with Postman Variables:**
```json
{
  "csrf_token": "{{login_csrf_token}}",
  "login_identifier": "{{login_identifier}}",
  "password": "{{login_password}}",
  "captcha": "{{login_captcha}}"
}
```

**Success Response:**
```json
{
  "success": true,
  "message": "Login successful.",
  "redirect": "/ALBARINA/dashboard.php",
  "user": {
    "id": 1,
    "email": "admin@example.com"
  }
}
```

---

### 3. **GET - Login Page (Form-based)**

**URL:**
```
https://localhost/ALBARINA/login.php
```

**Method:** `GET`

**Response:** HTML page with CSRF token and captcha embedded

---

### 4. **POST - Login (Form-based)**

**URL:**
```
https://localhost/ALBARINA/login.php
```

**Method:** `POST`

**Headers:**
```
Content-Type: application/x-www-form-urlencoded
```

**Body (form-urlencoded):**
```
csrf_token=a1b2c3d4e5f6g7h8
&username=admin@example.com
&password=123123
&captcha=captcha_token_here
&login=1
```

**Or using Postman form builder:**
| Key | Value |
|-----|-------|
| csrf_token | `{{login_csrf_token}}` |
| username | `{{login_identifier}}` |
| password | `{{login_password}}` |
| captcha | `{{login_captcha}}` |
| login | 1 |

---

### 5. **GET - Register Page**

**URL:**
```
https://localhost/ALBARINA/register.php
```

**Method:** `GET`

**Response:** HTML page with registration form, CSRF token, and captcha

---

### 6. **POST - Register (Form-based)**

**URL:**
```
https://localhost/ALBARINA/register.php
```

**Method:** `POST`

**Headers:**
```
Content-Type: application/x-www-form-urlencoded
```

**Body (form-urlencoded):**
```
csrf_token=a1b2c3d4e5f6g7h8
&email=newuser@example.com
&password=password123
&confirm_password=password123
&captcha=captcha_token_here
&register=1
```

**Or using Postman form builder:**
| Key | Value |
|-----|-------|
| csrf_token | `{{register_csrf_token}}` |
| email | newuser@example.com |
| password | password123 |
| confirm_password | password123 |
| captcha | `{{register_captcha}}` |
| register | 1 |

---

## 🧪 Complete Workflow in Postman

### Step-by-Step API Testing:

1. **Initialize Login**
   - Request: `GET https://localhost/ALBARINA/api/login.php`
   - Save `csrf_token` and `captcha` from response

2. **Perform API Login**
   - Request: `POST https://localhost/ALBARINA/api/login.php`
   - Body: JSON with credentials (see example above)
   - Check response for success message

3. **Access Protected Endpoint**
   - Request: `GET https://localhost/ALBARINA/dashboard.php`
   - You should be authenticated now

---

## 📝 Test Credentials

**Default Admin Account:**
```
Email: admin@example.com
Password: 123123
```

**Test User Account:**
```
Email: testuser@example.com
Password: 123123
```

---

## 🛡️ Security Notes

- All endpoints require HTTPS (self-signed certificate)
- CSRF tokens are required for all state-changing operations
- Captcha validation is enforced
- SQL injection protection is active on all inputs
- Session-based authentication for form submissions

---

## 🔗 Quick URLs Reference

| Endpoint | Method | URL |
|----------|--------|-----|
| API Login Init | GET | https://localhost/ALBARINA/api/login.php |
| API Login | POST | https://localhost/ALBARINA/api/login.php |
| Login Page | GET | https://localhost/ALBARINA/login.php |
| Login Submit | POST | https://localhost/ALBARINA/login.php |
| Register Page | GET | https://localhost/ALBARINA/register.php |
| Register Submit | POST | https://localhost/ALBARINA/register.php |
| Dashboard | GET | https://localhost/ALBARINA/dashboard.php |

---

## ✅ Postman Setup Complete!

You now have everything needed to test the ALBARINA API in Postman. Start with the login endpoints and explore from there! 🚀
