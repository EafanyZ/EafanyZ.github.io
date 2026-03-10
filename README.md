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

#### Reflected XSS
Reflected XSS occurs when user input from a request (such as a URL parameter or search query) is immediately displayed on the page without proper validation or sanitization.\
The malicious script is not stored on the server but is reflected directly in the response.

Example scenario:
1. A website search page displays the search query.
2. An attacker sends a malicious link to a victim.
3. When the victim clicks the link, the script executes.

#### Stored XSS (Persistent XSS)
Stored XSS occurs when malicious scripts are permanently stored on the server, such as in posts, comments, and user profiles. \
Every user who visits the page will execute the script.

Example scenarios:
1. An attacker posts a comment containing a malicious script.
2. The script is stored in the database.
3. Every visitor viewing the page executes the script.

A user posts:
```
<script>alert('Hacked')</script>
```

If stored and displayed without sanitization, every visitor triggers the alert.

#### DOM-Based XSS
DOM-based XSS occurs when the vulnerability exists entirely in client-side JavaScript.

The server may be secure, but the JavaScript code dynamically inserts unsafe data into the page DOM.

## What This Lab Demonstrates
This project demonstrates how Stored Cross-Site Scripting (XSS) work in a simple web application that resembles a forum, and guide through how the vunerabilities can be tested, detected, and secured.

The system is built using:
- PHP
- JavaScript
- Kali Linux Apache server

The project intentionally starts with a vulnerable version of index.php, then gradually adds testing for XSS, detection system, and security fixes.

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

### 5️⃣ Keys to Edit Files with Nano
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
Copy and paste the code from the file `index.php` into:
```
sudo nano index.php
```
Save and exit.

Copy and paste the code from the file `style.txt` into: 
```
sudo nano style.css
```
Save and exit.

Copy and paste the code from the file `script.txt`: 
```
sudo nano script.js
```
Save and exit.

### 9️⃣ Restart Apache
```
sudo systemctl restart apache2
```
### 🔟 Open Website

Open browser on another device.
Visit:
```
http://YOUR_IP_ADDRESS
```
Example:
```
http://192.168.1.15
```

## Testing
### Testing Reflected XSS

Use the search bar or URL parameter.

Example URL:
```
http://localhost/BIGZZIT/index.php?search=<script>alert('Reflected XSS')</script>
```
If the website reflects the input without filtering, the browser executes the script.

Expected result:
```
Alert popup appears
```
### Testing Stored XSS

Enter the following payload via creating post or comment.
```
<script>alert('Stored XSS')</script>
```

Expected result:
- The script is stored in the system.
- Every time the page loads, the alert appears.

## Detecting
To detect potential XSS attacks, additional input inspection code was added at the beginning of `index.php`.

Copy and paste the code from the file `add_detection.txt` into the beginning of `index.php`:
```
sudo nano index.php
```

The detection system checks whether user input contains common malicious patterns, such as:
```
<script>
javascript:
onerror
onload
eval(
```
When suspicious input is detected, the request is blocked, a warning message appears, and the attempt is logged for monitoring.

## Securing
After detecting the vulnerabilities, the system was secured by modifying the original index.php code.
The goal was to keep all features working and prevent malicious script execution.

```
sudo nano index.php
```
First delete all the current code, then copy and paste the code from the file `secured_index.php`.
Save and exit.
When you try to search, comment, or post the malicious script, no alert is popping up. Instead, the script is simply printed as text in the post or comment section.

Main security improvements made in the secured code include the following:

### Escaping User Output
All user-generated content is escaped using `htmlspecialchars()`.
For example, the original vulnerable code is
```
<?php echo $p["content"]; ?>
```
Secure version:
```
<?php echo htmlspecialchars($p["content"], ENT_QUOTES, 'UTF-8'); ?>
```
This converts special characters such as `< > " '` into harmless HTML entities.\

### Securing User Input
The original JavaScript used `innerHTML` which allows HTML injection.
It was replaced with `textContent`
Example:
```
div.textContent = "Search results for: " + search;
```
This ensures that user input is treated as plain text rather than executable code.

### Content Security Policy (CSP)
A Content Security Policy was added to restrict where scripts can execute.
Example:
```
Content-Security-Policy: default-src 'self'; script-src 'self';
```
This prevents execution of inline scripts and scripts from external malicious sources.

## Resources
1. Cross Site Scripting (XSS)
   https://owasp.org/www-community/attacks/xss/
2. Cross Site Scripting Prevention Cheat Sheet
   https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html
3. Real-World Examples of XSS with Source Code and Exploits
   https://medium.com/@nurlanisazade/real-world-examples-of-xss-with-source-code-and-exploits-83cd264ea260
