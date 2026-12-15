COMMUNITY SERVICE EVENT REGISTRATION SYSTEM
===========================================
"Give a Little. Change a Lot."


1. FILES AND THEIR PURPOSE
--------------------------
index.php      Registration page (HTML form). PHP fills in the event list and date limits.
style.css      Colours, layout, responsive design and print layout.
script.js      Client-side validation and form submission handling.
submit.php     Receives the POST data, validates and sanitizes it, shows the result page.
jquery.min.js  Offline copy of jQuery 3.6.1, used only if the internet link fails.
               (A library file, not something you wrote.)
README.txt     This guide.

The form is NOT saved anywhere. There is no database; details are shown once.


2. ROLE OF EACH TECHNOLOGY
--------------------------
HTML        Structure: labels, inputs, dropdown, textarea, checkbox, table.
CSS         Look: green/cream/white theme, grid layout, hover effects,
            media queries for mobile, @media print for printing.
JavaScript  The validation rules (the "rules" object in script.js).
jQuery      Listens for submit/blur/input events, reads values, shows error
            messages and stops submission when something is wrong.
PHP         Runs on the server: reads $_POST, validates again, escapes output
            with htmlspecialchars(), builds the success or error page.


3. INSTALL AND CONFIGURE XAMPP (WINDOWS)
----------------------------------------
1. Download XAMPP for Windows from https://www.apachefriends.org
2. Run the installer. Only "Apache" and "PHP" are needed (MySQL is not).
3. Install to the default folder C:\xampp
   (avoid C:\Program Files, which can cause permission problems).
4. If Windows Firewall asks about Apache, choose "Allow access".
No further configuration is needed.


4. PLACE THE PROJECT IN HTDOCS
------------------------------
1. Extract the ZIP file.
2. Copy the folder Community_Service_Registration into C:\xampp\htdocs
3. The result must be:  C:\xampp\htdocs\Community_Service_Registration\index.php
   (check that you do not have the folder nested twice).
4. In VS Code: File > Open Folder > select that folder.


5. START APACHE
---------------
1. Open "XAMPP Control Panel" from the Start menu.
2. Click "Start" next to Apache. Its name turns green.

If Apache does not start, another program is probably using port 80:
  a. In the control panel: Apache > Config > httpd.conf
  b. Change "Listen 80" to "Listen 8080"
  c. Change "ServerName localhost:80" to "ServerName localhost:8080"
  d. Save and start Apache again. Use localhost:8080 in the address below.


6. OPEN THE APPLICATION
-----------------------
Type this in your browser:
    http://localhost/Community_Service_Registration/

Do NOT double-click index.php, and do not use VS Code "Live Server".
Neither of them runs PHP.


7. TEST THE FORM
----------------
a) Click "Submit Registration" with everything empty: 11 errors appear.
b) Email "abc@x"                 -> invalid email
c) Phone "98765"                 -> must be exactly 10 digits
d) Age "10"                      -> must be 15 to 80
e) Type a past date              -> date cannot be in the past
f) Leave the Terms box unticked  -> must accept the terms
g) Enter a correct sample below  -> "Registration Successful!"
h) Click Print, then "Register Another Volunteer".

Rules used: all fields required; name 3-60 letters; age 15-80; date from today
up to one year ahead; reason 10-500 characters.


8. VERIFY THAT PHP IS PROCESSING THE DATA
-----------------------------------------
Method 1: Read the small line at the bottom of the success page:
          "Processed by PHP x.x.x using POST on <date and time>"
Method 2: Press F12 > Network tab, submit the form, click submit.php.
          The method is POST and the "Payload" tab shows your values.
Method 3: Right-click the success page > View page source.
          You see only HTML: the PHP code ran on the server.
Method 4 (shows server-side validation): in Chrome press F12, then Ctrl+Shift+P,
          run "Disable JavaScript", and submit an empty form with DevTools open.
          PHP itself now lists the errors. Run "Enable JavaScript" afterwards.
Method 5: In the VS Code terminal (PowerShell) run this one line:
          curl.exe -d "phone=123" http://localhost/Community_Service_Registration/submit.php
          The reply contains PHP's error messages. No JavaScript is involved.
Security demo: enter <script>alert(1)</script> in "Skills and Interests".
          It is printed as plain text and does not run.


9. SAMPLE TEST ENTRIES
----------------------
(Dates are valid when tested around December 2026. If a date has passed,
 pick any date in the coming weeks.)

Entry 1
  Full Name : Ananya Sharma
  Email     : ananya.sharma@example.com
  Phone     : 9876543210
  Age       : 20
  Gender    : Female
  College   : St. Xavier's College
  Event     : Tree Plantation Drive
  Date      : 20 December 2026
  Skills    : Gardening, photography
  Reason    : I want to help make our city greener.

Entry 2
  Full Name : Rahul Verma
  Email     : rahul.verma@example.com
  Phone     : 9123456780
  Age       : 22
  Gender    : Male
  College   : Government Engineering College
  Event     : Teaching Underprivileged Children
  Date      : 10 January 2027
  Skills    : Mathematics, storytelling
  Reason    : Education changed my life and I want to pass that on.

Entry 3
  Full Name : Sam D'Souza
  Email     : sam.dsouza@example.org
  Phone     : 9988776655
  Age       : 19
  Gender    : Prefer not to say
  College   : City College of Commerce
  Event     : Food Donation Campaign
  Date      : 26 December 2026
  Skills    : Organising, driving
  Reason    : No good food should go to waste while people are hungry.


10. LIKELY VIVA QUESTIONS
-------------------------
Q: Why validate twice?
A: JavaScript gives instant feedback, but a user can disable or bypass it.
   PHP validation is the one that actually protects the server.

Q: Why POST and not GET?
A: GET puts the values in the address bar and history. POST sends them in the
   body of the request. (POST is not encryption; HTTPS provides that.)

Q: What does e.preventDefault() do?
A: It stops the browser from sending the form when validation fails.

Q: How is script injection prevented?
A: htmlspecialchars() turns characters such as < and > into text entities.

Q: What does $_SERVER['REQUEST_METHOD'] check?
A: That submit.php was reached by a form POST; otherwise it redirects.
