-- Create database
CREATE DATABASE IF NOT EXISTS CASTILLO;

-- Use the database
USE CASTILLO;

-- Create table: site_settings
-- This table stores key/value settings (including HTML and CSS) that your PHP pages can fetch.
CREATE TABLE IF NOT EXISTS site_settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) UNIQUE,
  setting_value LONGTEXT
);

-- Insert setting: navbar_css
-- Simple horizontal navbar styling.
INSERT INTO site_settings (setting_key, setting_value)
VALUES (
  'navbar_css',
  '.navbar {
  position: sticky;
  top: 0;
  z-index: 50;
  background: rgba(5, 150, 105, 0.92);
  border-bottom: 1px solid rgba(255, 255, 255, 0.20);
  backdrop-filter: blur(10px);
}

.navbar__inner {
  max-width: 1100px;
  margin: 0 auto;
  padding: 12px 18px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
}

.navbar__brand {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial;
  font-size: 14px;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: rgba(255, 255, 255, 0.96);
  text-decoration: none;
}

.navbar__dot {
  width: 10px;
  height: 10px;
  border-radius: 999px;
  background: linear-gradient(135deg, #10b981, #14b8a6);
  box-shadow: 0 6px 14px rgba(16, 185, 129, 0.25);
}

.navbar__links {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.navbar__links a {
  color: rgba(255, 255, 255, 0.92);
  text-decoration: none;
  font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial;
  font-size: 14px;
  padding: 8px 10px;
  border-radius: 10px;
  transition: background 160ms ease, transform 160ms ease, color 160ms ease;
}

.navbar__links a:hover {
  background: rgba(255, 255, 255, 0.15);
  color: #ffffff;
}

.navbar__links a:active {
  transform: translateY(1px);
}

@media (max-width: 520px) {
  .navbar__inner {
    flex-direction: column;
    align-items: flex-start;
  }

  .navbar__links {
    width: 100%;
  }
}'
)
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Insert setting: navbar_html
INSERT INTO site_settings (setting_key, setting_value)
VALUES (
  'navbar_html',
  '<nav class="navbar">
  <div class="navbar__inner">
    <a class="navbar__brand" href="index.php"><span class="navbar__dot"></span> SIA</a>
    <div class="navbar__links">
      <a href="index.php">Home</a>
      <a href="news.php">News</a>
      <a href="contact.php">Contact</a>
      <a href="about.php">About</a>
      {{LOGIN_LOGOUT_LINK}}
    </div>
  </div>
</nav>'
)
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Insert setting: login_css
-- Login page styling with glassmorphism and text-based captcha icons
INSERT INTO site_settings (setting_key, setting_value)
VALUES (
  'login_css',
  '* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji";
  background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 50%, #f0f9ff 100%);
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

.login-container {
  width: 100%;
  max-width: 420px;
  background: rgba(255, 255, 255, 0.85);
  border: 1px solid rgba(16, 185, 129, 0.12);
  border-radius: 16px;
  box-shadow: 0 8px 32px rgba(16, 185, 129, 0.12);
  backdrop-filter: blur(12px);
  padding: 40px 32px;
}

.login-header {
  text-align: center;
  margin-bottom: 32px;
}

.login-brand {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-size: 14px;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: rgba(5, 150, 105, 0.92);
  font-weight: 600;
  margin-bottom: 16px;
}

.login-brand-dot {
  width: 10px;
  height: 10px;
  border-radius: 999px;
  background: linear-gradient(135deg, #10b981, #14b8a6);
  box-shadow: 0 6px 14px rgba(16, 185, 129, 0.25);
}

.login-title {
  font-size: 28px;
  font-weight: 700;
  color: #1e293b;
  letter-spacing: -0.02em;
  margin: 0;
}

.login-subtitle {
  color: rgba(30, 41, 59, 0.68);
  font-size: 14px;
  margin-top: 8px;
}

.login-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.form-label {
  font-size: 13px;
  font-weight: 500;
  color: rgba(30, 41, 59, 0.8);
  text-transform: uppercase;
  letter-spacing: 0.03em;
}

.form-input {
  padding: 12px 16px;
  border: 1px solid rgba(16, 185, 129, 0.2);
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.9);
  font-size: 15px;
  color: #1e293b;
  transition: all 200ms ease;
  outline: none;
}

.form-input:focus {
  border-color: rgba(5, 150, 105, 0.5);
  box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

.form-input::placeholder {
  color: rgba(30, 41, 59, 0.4);
}

/* Captcha Styles - Icon-style letters */
.captcha-container {
  background: linear-gradient(135deg, #065f46 0%, #047857 100%);
  border-radius: 12px;
  padding: 20px;
  text-align: center;
  margin-bottom: 4px;
}

.captcha-label {
  color: rgba(255, 255, 255, 0.8);
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  margin-bottom: 12px;
  display: block;
}

.captcha-box {
  display: flex;
  justify-content: center;
  gap: 8px;
  margin-bottom: 12px;
  flex-wrap: wrap;
}

.captcha-char {
  width: 40px;
  height: 48px;
  background: rgba(255, 255, 255, 0.95);
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  font-weight: 700;
  color: #065f46;
  text-shadow: 1px 1px 0 rgba(0,0,0,0.1);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15), inset 0 1px 0 rgba(255,255,255,0.8);
  border: 2px solid rgba(255, 255, 255, 0.3);
  font-family: "Courier New", monospace;
  letter-spacing: 2px;
  transform: rotate(var(--rotation, 0deg));
  transition: transform 200ms ease;
}

.captcha-char:nth-child(odd) { --rotation: -3deg; }
.captcha-char:nth-child(even) { --rotation: 3deg; }
.captcha-char:nth-child(3n) { --rotation: -2deg; }
.captcha-char:nth-child(4n) { --rotation: 2deg; }

.captcha-char:hover {
  transform: rotate(0deg) scale(1.05);
}

.captcha-refresh {
  background: rgba(255, 255, 255, 0.15);
  border: 1px solid rgba(255, 255, 255, 0.2);
  color: white;
  padding: 6px 14px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 0.03em;
  transition: all 150ms ease;
}

.captcha-refresh:hover {
  background: rgba(255, 255, 255, 0.25);
}

.captcha-input-group {
  margin-top: 12px;
}

.captcha-input {
  text-align: center;
  font-size: 18px;
  font-weight: 600;
  letter-spacing: 4px;
  text-transform: uppercase;
  font-family: "Courier New", monospace;
}

.login-btn {
  background: linear-gradient(135deg, #059669 0%, #10b981 100%);
  color: white;
  border: none;
  padding: 14px 24px;
  border-radius: 10px;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: all 200ms ease;
  text-transform: uppercase;
  letter-spacing: 0.03em;
  margin-top: 8px;
}

.login-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(16, 185, 129, 0.35);
}

.login-btn:active {
  transform: translateY(0);
}

.alert {
  padding: 12px 16px;
  border-radius: 8px;
  font-size: 14px;
  margin-bottom: 16px;
}

.alert-error {
  background: rgba(239, 68, 68, 0.1);
  border: 1px solid rgba(239, 68, 68, 0.2);
  color: #dc2626;
}

.alert-success {
  background: rgba(16, 185, 129, 0.1);
  border: 1px solid rgba(16, 185, 129, 0.2);
  color: #059669;
}

.login-footer {
  text-align: center;
  margin-top: 24px;
  padding-top: 24px;
  border-top: 1px solid rgba(16, 185, 129, 0.1);
}

.login-footer a {
  color: rgba(5, 150, 105, 0.92);
  text-decoration: none;
  font-size: 13px;
  font-weight: 500;
}

.login-footer a:hover {
  text-decoration: underline;
}

@media (max-width: 480px) {
  .login-container {
    padding: 32px 24px;
  }
  
  .login-title {
    font-size: 24px;
  }
  
  .captcha-char {
    width: 36px;
    height: 44px;
    font-size: 18px;
  }
}'
)
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Insert setting: login_html
-- Login page HTML structure with placeholders for dynamic content
INSERT INTO site_settings (setting_key, setting_value)
VALUES (
  'login_html',
  '<div class="login-container">
  <div class="login-header">
    <div class="login-brand"><span class="login-brand-dot"></span> SIA</div>
    <h1 class="login-title">Welcome Back</h1>
    <p class="login-subtitle">Sign in to your account to continue</p>
  </div>

  <form class="login-form" id="login-form" method="POST" action="">
    {{CSRF_FIELD}}
    <div class="form-group">
      <label class="form-label" for="username">Username</label>
      <input type="text" id="username" name="username" class="form-input" placeholder="Enter your username" required autocomplete="username">
    </div>

    <div class="form-group">
      <label class="form-label" for="password">Password</label>
      <input type="password" id="password" name="password" class="form-input" placeholder="Enter your password" required autocomplete="current-password">
    </div>

    <div class="form-group">
      <label class="form-label">Security Verification</label>
      {{CAPTCHA_CONTAINER_START}}
        {{CAPTCHA_CHARS}}
      {{CAPTCHA_CONTAINER_END}}
      <div class="captcha-input-group">
        <input type="text" id="captcha-input" name="captcha" class="form-input captcha-input" placeholder="TYPE CODE" maxlength="10" required autocomplete="off">
      </div>
    </div>

    <button type="submit" name="login" class="login-btn">Sign In</button>
  </form>

  <div class="login-footer">
    <a href="register.php">Create account</a>
  </div>
</div>'
)
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Insert setting: captcha_container_start
-- Opening part of captcha container (label and box)
INSERT INTO site_settings (setting_key, setting_value)
VALUES (
  'captcha_container_start',
  '<div class="captcha-container">
        <span class="captcha-label">Enter the code below</span>
        <div class="captcha-box">'
)
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Insert setting: captcha_container_end
-- Closing part with refresh button
INSERT INTO site_settings (setting_key, setting_value)
VALUES (
  'captcha_container_end',
  '</div>
        <button type="submit" name="refresh_captcha" class="captcha-refresh" title="Get new code" formnovalidate>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;">
            <polyline points="23 4 23 10 17 10"></polyline>
            <polyline points="1 20 1 14 7 14"></polyline>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
          </svg>
          Refresh
        </button>
      </div>'
)
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Create table: users
-- Stores user accounts with hashed usernames and hashed passwords
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username_hash VARCHAR(64) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  email VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  is_active BOOLEAN DEFAULT TRUE
);

-- Insert sample user: admin / 123123 (username: SAD256, password: bcrypt)
-- Password: 123123
INSERT INTO users (username_hash, password_hash, email)
VALUES (
  '8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918',
  '$2y$10$LEQTYfYGzLuvElN5EpmPIOnXQ9UQD0w0Gwe7DiQE3M8095mkhHGJu',
  'admin@example.com'
)
ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash);

-- Insert sample user: jul / jul123 (username: SAD256, password: bcrypt)
-- Password: jul123
INSERT INTO users (username_hash, password_hash, email)
VALUES (
  '5c022ffb48a537cbf1e0b4e4148f00429a13984326d5b8d59ebd0e98d3e446fd',
  '$2y$10$/F5lkgSJefVGKreWfd0kVuLFoLYqQQg9X4qRL5ceBSNY3K9mzbxGy',
  'castillo@example.com'
)
ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash);

-- Insert setting: register_css
-- Registration page styling (same as login)
INSERT INTO site_settings (setting_key, setting_value)
VALUES (
  'register_css',
  '* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji";
  background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 50%, #f0f9ff 100%);
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

.login-container {
  width: 100%;
  max-width: 420px;
  background: rgba(255, 255, 255, 0.85);
  border: 1px solid rgba(16, 185, 129, 0.12);
  border-radius: 16px;
  box-shadow: 0 8px 32px rgba(16, 185, 129, 0.12);
  backdrop-filter: blur(12px);
  padding: 40px 32px;
}

.login-header {
  text-align: center;
  margin-bottom: 32px;
}

.login-brand {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-size: 14px;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: rgba(5, 150, 105, 0.92);
  font-weight: 600;
  margin-bottom: 16px;
}

.login-brand-dot {
  width: 10px;
  height: 10px;
  border-radius: 999px;
  background: linear-gradient(135deg, #10b981, #14b8a6);
  box-shadow: 0 6px 14px rgba(16, 185, 129, 0.25);
}

.login-title {
  font-size: 28px;
  font-weight: 700;
  color: #1e293b;
  letter-spacing: -0.02em;
  margin: 0;
}

.login-subtitle {
  color: rgba(30, 41, 59, 0.68);
  font-size: 14px;
  margin-top: 8px;
}

.login-subtitle a {
  color: rgba(5, 150, 105, 0.92);
  text-decoration: none;
}

.login-subtitle a:hover {
  text-decoration: underline;
}

.login-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.form-label {
  font-size: 13px;
  font-weight: 500;
  color: rgba(30, 41, 59, 0.8);
  text-transform: uppercase;
  letter-spacing: 0.03em;
}

.form-input {
  padding: 12px 16px;
  border: 1px solid rgba(16, 185, 129, 0.2);
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.9);
  font-size: 15px;
  color: #1e293b;
  transition: all 200ms ease;
  outline: none;
}

.form-input:focus {
  border-color: rgba(5, 150, 105, 0.5);
  box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

.form-input::placeholder {
  color: rgba(30, 41, 59, 0.4);
}

.password-requirements {
  font-size: 12px;
  color: rgba(30, 41, 59, 0.6);
  margin-top: 4px;
}

.captcha-container {
  background: linear-gradient(135deg, #065f46 0%, #047857 100%);
  border-radius: 12px;
  padding: 20px;
  text-align: center;
  margin-bottom: 4px;
}

.captcha-label {
  color: rgba(255, 255, 255, 0.8);
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  margin-bottom: 12px;
  display: block;
}

.captcha-box {
  display: flex;
  justify-content: center;
  gap: 8px;
  margin-bottom: 12px;
  flex-wrap: wrap;
}

.captcha-char {
  width: 40px;
  height: 48px;
  background: rgba(255, 255, 255, 0.95);
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  font-weight: 700;
  color: #065f46;
  text-shadow: 1px 1px 0 rgba(0,0,0,0.1);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15), inset 0 1px 0 rgba(255,255,255,0.8);
  border: 2px solid rgba(255, 255, 255, 0.3);
  font-family: "Courier New", monospace;
  letter-spacing: 2px;
  transform: rotate(var(--rotation, 0deg));
  transition: transform 200ms ease;
}

.captcha-char:nth-child(odd) { --rotation: -3deg; }
.captcha-char:nth-child(even) { --rotation: 3deg; }
.captcha-char:nth-child(3n) { --rotation: -2deg; }
.captcha-char:nth-child(4n) { --rotation: 2deg; }

.captcha-char:hover {
  transform: rotate(0deg) scale(1.05);
}

.captcha-refresh {
  background: rgba(255, 255, 255, 0.15);
  border: 1px solid rgba(255, 255, 255, 0.2);
  color: white;
  padding: 6px 14px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 0.03em;
  transition: all 150ms ease;
}

.captcha-refresh:hover {
  background: rgba(255, 255, 255, 0.25);
}

.captcha-input-group {
  margin-top: 12px;
}

.captcha-input {
  text-align: center;
  font-size: 18px;
  font-weight: 600;
  letter-spacing: 4px;
  text-transform: uppercase;
  font-family: "Courier New", monospace;
}

.login-btn {
  background: linear-gradient(135deg, #059669 0%, #10b981 100%);
  color: white;
  border: none;
  padding: 14px 24px;
  border-radius: 10px;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: all 200ms ease;
  text-transform: uppercase;
  letter-spacing: 0.03em;
  margin-top: 8px;
}

.login-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(16, 185, 129, 0.35);
}

.login-btn:active {
  transform: translateY(0);
}

.alert {
  padding: 12px 16px;
  border-radius: 8px;
  font-size: 14px;
  margin-bottom: 16px;
}

.alert-error {
  background: rgba(239, 68, 68, 0.1);
  border: 1px solid rgba(239, 68, 68, 0.2);
  color: #dc2626;
}

.alert-success {
  background: rgba(16, 185, 129, 0.1);
  border: 1px solid rgba(16, 185, 129, 0.2);
  color: #059669;
}

.login-footer {
  text-align: center;
  margin-top: 24px;
  padding-top: 24px;
  border-top: 1px solid rgba(16, 185, 129, 0.1);
}

.login-footer a {
  color: rgba(5, 150, 105, 0.92);
  text-decoration: none;
  font-size: 13px;
  font-weight: 500;
}

.login-footer a:hover {
  text-decoration: underline;
}

@media (max-width: 480px) {
  .login-container {
    padding: 32px 24px;
  }
  
  .login-title {
    font-size: 24px;
  }
  
  .captcha-char {
    width: 36px;
    height: 44px;
    font-size: 18px;
  }
}'
)
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Insert setting: register_html
-- Registration page HTML structure
INSERT INTO site_settings (setting_key, setting_value)
VALUES (
  'register_html',
  '<div class="login-container">
  <div class="login-header">
    <div class="login-brand"><span class="login-brand-dot"></span> SIA</div>
    <h1 class="login-title">Create Account</h1>
    <p class="login-subtitle">Already have an account? <a href="login.php">Sign in</a></p>
  </div>

  {{ERROR_SUCCESS_SECTION}}

  <form class="login-form" id="register-form" method="POST" action="">
    {{CSRF_FIELD}}
    <div class="form-group">
      <label class="form-label" for="username">Username</label>
      <input type="text" id="username" name="username" class="form-input" placeholder="Choose a username" required minlength="3" autocomplete="username">
    </div>

    <div class="form-group">
      <label class="form-label" for="email">Email</label>
      <input type="email" id="email" name="email" class="form-input" placeholder="Enter your email" required autocomplete="email">
    </div>

    <div class="form-group">
      <label class="form-label" for="password">Password</label>
      <input type="password" id="password" name="password" class="form-input" placeholder="Create a password" required minlength="6" autocomplete="new-password">
      <p class="password-requirements">Must be at least 6 characters</p>
    </div>

    <div class="form-group">
      <label class="form-label" for="confirm_password">Confirm Password</label>
      <input type="password" id="confirm_password" name="confirm_password" class="form-input" placeholder="Confirm your password" required autocomplete="new-password">
    </div>

    <div class="form-group">
      <label class="form-label">Security Verification</label>
      {{CAPTCHA_CONTAINER_START}}
        {{CAPTCHA_CHARS}}
      {{CAPTCHA_CONTAINER_END}}
      <div class="captcha-input-group">
        <input type="text" id="captcha-input" name="captcha" class="form-input captcha-input" placeholder="TYPE CODE" maxlength="10" required autocomplete="off">
      </div>
    </div>

    <button type="submit" name="register" class="login-btn">Create Account</button>
  </form>
</div>'
)
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Insert setting: dashboard_css
-- Dashboard page styling
INSERT INTO site_settings (setting_key, setting_value)
VALUES (
  'dashboard_css',
  'body {
  margin: 0;
  font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji";
  color: #1e293b;
  background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 50%, #f0f9ff 100%);
  line-height: 1.5;
}

*, *::before, *::after {
  box-sizing: border-box;
}

:root {
  --container: 1100px;
  --radius: 12px;
  --shadow: 0 8px 24px rgba(16, 185, 129, 0.08);
  --border: rgba(16, 185, 129, 0.12);
  --muted: rgba(30, 41, 59, 0.68);
  --surface: rgba(255, 255, 255, 0.85);
  --primary: rgba(30, 41, 59, 0.68);
  --accent: #0d9488;
}

a {
  color: var(--primary);
  text-decoration: none;
}

a:hover {
  text-decoration: underline;
  text-underline-offset: 3px;
}

.container {
  max-width: var(--container);
  margin: 0 auto;
  padding: 24px 18px 48px;
}

.page-header {
  margin-top: 12px;
  padding: 20px;
  border-radius: var(--radius);
  background: var(--surface);
  border: 1px solid var(--border);
  box-shadow: var(--shadow);
  backdrop-filter: blur(8px);
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 16px;
}

.page-title {
  margin: 0;
  font-size: 28px;
  letter-spacing: -0.02em;
  color: var(--primary);
}

.welcome-text {
  color: var(--accent);
  font-weight: 600;
}

.logout-btn {
  background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 200ms ease;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.logout-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(220, 38, 38, 0.3);
  text-decoration: none;
}

.logout-btn svg {
  width: 16px;
  height: 16px;
}

.features {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
  margin-top: 20px;
}

.feature-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  padding: 20px;
  backdrop-filter: blur(8px);
}

.feature-card h3 {
  margin: 0 0 8px;
  font-size: 16px;
  color: var(--accent);
}

.feature-card p {
  margin: 0;
  color: var(--muted);
  font-size: 14px;
}

@media (max-width: 900px) {
  .features {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 620px) {
  .page-title {
    font-size: 24px;
  }

  .page-header {
    flex-direction: column;
    text-align: center;
  }

  .features {
    grid-template-columns: 1fr;
  }
}'
)
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Insert setting: dashboard_html
-- Dashboard page HTML structure
INSERT INTO site_settings (setting_key, setting_value)
VALUES (
  'dashboard_html',
  '<div class="container">
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p>Welcome back, <span class="welcome-text"><?php echo htmlspecialchars($username); ?></span>!</p>
        </div>
        <a href="?logout=1" class="logout-btn" onclick="return confirm(\'Are you sure you want to logout?\');">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16,17 21,12 16,7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
            Logout
        </a>
    </div>

    <div class="features">
        <div class="feature-card">
            <h3>Statistics</h3>
            <p>View your activity statistics and analytics.</p>
        </div>
        <div class="feature-card">
            <h3>Settings</h3>
            <p>Manage your account settings and preferences.</p>
        </div>
        <div class="feature-card">
            <h3>Notifications</h3>
            <p>Check your latest notifications and alerts.</p>
        </div>
    </div>
</div>'
)
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Insert setting: index_css
-- Index/home page styling
INSERT INTO site_settings (setting_key, setting_value)
VALUES (
  'index_css',
  'body {
  margin: 0;
  font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji";
  color: #1e293b;
  background: radial-gradient(circle at top, #f0fdf4 0%, #ecfdf5 45%, #eff6ff 100%);
  line-height: 1.5;
}

*, *::before, *::after {
  box-sizing: border-box;
}

:root {
  --container: 1100px;
  --radius: 12px;
  --shadow: 0 8px 24px rgba(16, 185, 129, 0.08);
  --border: rgba(16, 185, 129, 0.12);
  --muted: rgba(30, 41, 59, 0.68);
  --surface: rgba(255, 255, 255, 0.85);
  --primary: rgba(30, 41, 59, 0.68);
  --accent: #0d9488;
}

a {
  color: var(--primary);
  text-decoration: none;
}

a:hover {
  text-decoration: underline;
  text-underline-offset: 3px;
}

.container {
  max-width: var(--container);
  margin: 0 auto;
  padding: 24px 18px 48px;
}

.page-header {
  margin-top: 20px;
  padding: 28px 24px;
  border-radius: 16px;
  background: var(--surface);
  border: 1px solid rgba(16, 185, 129, 0.2);
  box-shadow: 0 12px 28px rgba(16, 185, 129, 0.12);
  backdrop-filter: blur(10px);
}

.page-title {
  margin: 0;
  font-size: 36px;
  letter-spacing: -0.02em;
  color: var(--primary);
}

.page-subtitle {
  margin: 10px 0 0;
  color: var(--muted);
  max-width: 60ch;
  font-size: 15px;
}

.features {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
  margin-top: 20px;
}

.feature-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  padding: 16px;
  backdrop-filter: blur(8px);
}

.feature-card h3 {
  margin: 0 0 8px;
  font-size: 16px;
  color: var(--accent);
}

.feature-card p {
  margin: 0;
  color: var(--muted);
  font-size: 14px;
}

@media (max-width: 900px) {
  .features {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 620px) {
  .page-title {
    font-size: 30px;
  }

  .features {
    grid-template-columns: 1fr;
  }
}'
)
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Insert setting: index_html
-- Index/home page HTML structure
INSERT INTO site_settings (setting_key, setting_value)
VALUES (
  'index_html',
  '<div class="container">
    <div class="page-header">
        <h1 class="page-title">Welcome</h1>
        <p class="page-subtitle">Explore the system dashboard, manage your account, and continue your tasks.</p>
    </div>
</div>'
)
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

