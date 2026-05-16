# HTTPS/SSL Setup Guide for Albarina Portal

## ✅ Completed Steps

### 1. mkcert Installation
- mkcert has been installed at: `C:\xampp\certs\mkcert.exe`
- Local CA has been created and installed in your system trust store

### 2. SSL Certificates Generated
- **Certificate File**: `C:\xampp\certs\localhost+2.pem`
- **Private Key**: `C:\xampp\certs\localhost+2-key.pem`
- **Valid for**: 
  - localhost
  - 127.0.0.1
  - albarina.local
- **Expiration**: August 16, 2028

### 3. Apache Configuration Updated
- DocumentRoot points to: `C:\xampp\htdocs\Albarina`
- ServerName: `localhost:443`
- ServerAlias: `albarina.local`, `127.0.0.1`
- SSL certificates configured in: `C:\xampp\apache\conf\extra\httpd-ssl.conf`

---

## 🚀 Next Steps to Activate HTTPS

### Step 1: Update Windows Hosts File (Requires Admin)

Open **Command Prompt as Administrator** and run:

```cmd
notepad C:\Windows\System32\drivers\etc\hosts
```

Add the following lines at the end:

```
127.0.0.1       localhost
127.0.0.1       albarina.local
::1             localhost
```

Save and close.

**OR use PowerShell as Admin:**

```powershell
$hostsPath = "C:\Windows\System32\drivers\etc\hosts"
$entry = "127.0.0.1       albarina.local"
$content = Get-Content $hostsPath
if ($content -notlike "*albarina.local*") {
    Add-Content $hostsPath "`n$entry"
}
```

### Step 2: Restart Apache

**Via XAMPP Control Panel:**
1. Open XAMPP Control Panel
2. Click "Stop" for Apache
3. Wait 2 seconds
4. Click "Start" for Apache

**Or via Command Line (as Administrator):**

```powershell
net stop Apache2.4
net start Apache2.4
```

### Step 3: Access Your Site

Visit your site using HTTPS:

- **https://localhost** - Direct connection
- **https://127.0.0.1** - IP address
- **https://albarina.local** - Domain name (if you set up hosts file)

### Step 4: Browser Setup

You should see a **green lock icon** in your browser, indicating a secure connection.

The certificate is **locally trusted** because mkcert installed its CA in your system trust store.

---

## 📝 SSL Certificate Information

```
Subject: localhost
Valid from: May 16, 2024
Valid to: August 16, 2028
CN: localhost
SAN: localhost, 127.0.0.1, albarina.local
```

---

## 🔐 Security Notes

- These certificates are **self-signed and trusted locally only**
- They are suitable for **local development only**
- NOT suitable for public/production use
- Your application's configuration files have been updated to reference these certificates
- The mkcert CA is only trusted on **this computer**

---

## 🛠️ Troubleshooting

### Apache won't start?
- Check Apache error log: `C:\xampp\apache\logs\error.log`
- Verify certificate files exist: `C:\xampp\certs\localhost+2.pem` and `C:\xampp\certs\localhost+2-key.pem`

### Certificate warnings in browser?
- This shouldn't happen if mkcert installed correctly
- Try clearing browser cache
- Restart browser completely

### Connection refused error?
- Make sure Apache is running
- Check that you're using HTTPS (not HTTP)
- Verify firewall isn't blocking port 443

### Domain (albarina.local) not resolving?
- Make sure hosts file was updated correctly
- Flush DNS cache: `ipconfig /flushdns` (as Administrator)
- Verify entry in hosts file: `C:\Windows\System32\drivers\etc\hosts`

---

## 📦 Certificate Renewal

These certificates expire on **August 16, 2028**. To regenerate before expiration:

```powershell
cd C:\xampp\certs
.\mkcert.exe localhost 127.0.0.1 albarina.local
```

Then restart Apache.

---

## 📁 File Locations Reference

- **mkcert executable**: `C:\xampp\certs\mkcert.exe`
- **Certificate file**: `C:\xampp\certs\localhost+2.pem`
- **Private key**: `C:\xampp\certs\localhost+2-key.pem`
- **mkcert CA Root**: `%APPDATA%\mkcert\` (local CA)
- **Apache SSL config**: `C:\xampp\apache\conf\extra\httpd-ssl.conf`
- **Apache main config**: `C:\xampp\apache\conf\httpd.conf`
- **Hosts file**: `C:\Windows\System32\drivers\etc\hosts`

---

## ✨ All Set!

Your Albarina portal is now ready to run securely over HTTPS. Follow the **Next Steps** above to activate it.
