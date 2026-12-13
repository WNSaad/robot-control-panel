# Robot Arm and Base Control Panel

Web pages for controlling a robot: six arm motor sliders and base direction buttons, stored in MySQL.

**Built with:** HTML, CSS, JavaScript, PHP, MySQL

## Pages
- `motors.html`: set, save and view motor angles
- `button.html`: forward, backward, left, right and stop commands, with an IBM Watson Assistant chat widget (needs an active Watson Assistant instance)

![Motor panel](motors-panel.png)
![Direction panel](direction-panel.png)

## Run locally
1. Start Apache and MySQL (for example with XAMPP).
2. Import `database.sql` in phpMyAdmin.
3. Copy this folder into `htdocs` and open the pages through `http://localhost`.

This project covers the web interface and database. It does not drive physical hardware.
