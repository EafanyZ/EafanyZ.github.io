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

A user posts:\
`<script>alert('Hacked')</script>`

If stored and displayed without sanitization, every visitor triggers the alert.

## What This Lab Demonstrates
- Stored XSS (posts & comments)
- Reflected XSS
- DOM-Based XSS (search parameter)

## Tools Used
- Raspberry Pi, installed with Kali Linux
- Windows laptop

## Building the XSS

## Resources
1. Cross Site Scripting (XSS)
   https://owasp.org/www-community/attacks/xss/
2. Cross Site Scripting Prevention Cheat Sheet
   https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html
3. Real-World Examples of XSS with Source Code and Exploits
   https://medium.com/@nurlanisazade/real-world-examples-of-xss-with-source-code-and-exploits-83cd264ea260
