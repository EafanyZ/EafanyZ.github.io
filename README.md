# Cross-Site-Scripting
## Introduction
Cross-Site Scripting (XSS) is a web security vulnerability that allows an attacker to inject malicious JavaScript into a website. When other users visit the vulnerable page, their browser executes the attacker’s script.

### XSS happens when:

A website accepts user input. The input is displayed back to users. The input is not properly sanitized or escaped.

Because the code runs in the victim’s browser, it can:

- Steal session cookies
- Modify webpage content
- Redirect users
- Impersonate other users

### Three types of XSS

#### Stored XSS (Persistent XSS)

Malicious input is saved on the server (e.g., in a database or file).\
When another user loads the page, the stored script executes.

Example:

A user posts:
```
<script>alert('Hacked')</script>
```

If stored and displayed without sanitization, every visitor triggers the alert.

## What This Lab Demonstrates
- Stored XSS (posts & comments)
- Reflected XSS
- DOM-Based XSS (search parameter)

## Tools Used
- Raspberry Pi, installed with Kali Linux
- Windows laptop

## Building

### 1️⃣ Install Required Packages

Open Terminal in Kali.

Update system:
```
sudo apt update
```
Install Apache + PHP:
```
sudo apt install apache2 php libapache2-mod-php -y
```
Check Apache status:
```
sudo systemctl status apache2
```
Start Apache:
```
sudo systemctl start apache2
```
Enable Apache on boot:
```
sudo systemctl enable apache2
```
### 2️⃣ Find Your IP Address
Run:
```
ip a
```
Look for something like: `inet 192.168.1.15/24`

Your IP is: `192.168.1.15`

Your website will be accessible at: `http://192.168.1.15`

### 3️⃣ Navigate to Web Root Directory
Apache serves files from: `/var/www/html`

Move there:
```
cd /var/www/html
```
Remove default file:
```
sudo rm index.html
```
### 4️⃣ Create Project Files
Create files:
```
sudo nano index.php
sudo nano style.css
sudo nano script.js
sudo nano users.json
sudo nano posts.json
sudo nano comments.json
```

### 5️⃣ Editing Files with Nano
When using nano:
```
Ctrl + O → Save
Press Enter → Confirm filename
Ctrl + X → Exit
Ctrl + K → Cut line
Ctrl + U → Paste line
Ctrl + W → Search
```
Nano shortcuts are also shown at the bottom of the screen.

Example workflow:
```
Paste code
Press Ctrl + O
Press Enter
Press Ctrl + X
```
### 6️⃣ Initialize Fake Database Files
Inside users.json:
```
{
  "users": []
}
```
Inside posts.json:
```
{
  "posts": []
}
```
Inside comments.json:
```
{
  "comments": []
}
```
Save each file.

### 7️⃣ Set Proper Permissions

Apache needs write permission:
```
sudo chmod 666 users.json
sudo chmod 666 posts.json
sudo chmod 666 comments.json
```
### 8️⃣ Add Code to Files
Paste your vulnerable PHP forum code into:
```
sudo nano index.php
```
Save and exit.

Add style.css: 
```
sudo nano style.css
```
Paste styling code.

Save and exit.

Add script.js: 
```
sudo nano script.js
```
Paste DOM XSS vulnerable JavaScript.

Save and exit.

### 9️⃣ Restart Apache
```
sudo systemctl restart apache2
```
### 🔟 Open Website

Open browser in Kali or another device.
Visit:
```
http://YOUR_IP_ADDRESS
```
Example:
```
http://192.168.1.15
```

## Testing

## Detecting

## Securing

## Resources
1. Cross Site Scripting (XSS)
   https://owasp.org/www-community/attacks/xss/
2. Cross Site Scripting Prevention Cheat Sheet
   https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html
3. Real-World Examples of XSS with Source Code and Exploits
   https://medium.com/@nurlanisazade/real-world-examples-of-xss-with-source-code-and-exploits-83cd264ea260
