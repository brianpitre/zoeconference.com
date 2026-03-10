# Zoe Conference 2026 — WordPress Theme

**"She Smiles"** — A ministry of The Life Church

---

## Theme Structure

```
zoe-conference/
├── style.css              ← WordPress theme header (required)
├── functions.php          ← Theme setup, CPTs, admin settings
├── index.php              ← Fallback template
├── header.php             ← Site header + navigation
├── footer.php             ← Site footer
├── front-page.php         ← Homepage (all sections)
├── page.php               ← Generic page template
├── page-speakers.php      ← Speakers page (auto-loads CPT)
├── page-details.php       ← Conference details + rates
├── page-register.php      ← Registration CTA page
├── page-faq.php           ← FAQ accordion
├── assets/
│   ├── css/main.css       ← All styles
│   └── js/main.js         ← Mobile menu, FAQ, scroll fx
└── .gitignore
```

---

## Server Setup (Ubuntu/Debian)

### 1. Install LAMP stack
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install apache2 mysql-server php php-mysql php-curl php-gd php-mbstring php-xml php-zip libapache2-mod-php -y
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### 2. Set up MySQL
```bash
sudo mysql
CREATE DATABASE zoeconference CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'zoeuser'@'localhost' IDENTIFIED BY 'CHANGE_THIS_PASSWORD';
GRANT ALL PRIVILEGES ON zoeconference.* TO 'zoeuser'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 3. Download & install WordPress
```bash
cd /var/www/html
sudo wget https://wordpress.org/latest.tar.gz
sudo tar -xvzf latest.tar.gz
sudo mv wordpress zoeconference
sudo chown -R www-data:www-data /var/www/html/zoeconference
sudo chmod -R 755 /var/www/html/zoeconference
```

### 4. Apache Virtual Host
Create `/etc/apache2/sites-available/zoeconference.conf`:
```apache
<VirtualHost *:80>
    ServerName zoeconference.com
    ServerAlias www.zoeconference.com
    DocumentRoot /var/www/html/zoeconference

    <Directory /var/www/html/zoeconference>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/zoeconference_error.log
    CustomLog ${APACHE_LOG_DIR}/zoeconference_access.log combined
</VirtualHost>
```
```bash
sudo a2ensite zoeconference.conf
sudo systemctl reload apache2
```

### 5. Complete WordPress setup
- Visit `http://your-server-ip` and follow the WordPress installer
- DB name: `zoeconference` / user: `zoeuser` / password: your password

---

## Deploying This Theme via Git

### First-time setup on server
```bash
cd /var/www/html/zoeconference/wp-content/themes
git clone https://github.com/brianpitre/zoeconference.com.git zoe-conference
```

### Updating the theme (pull latest changes)
```bash
cd /var/www/html/zoeconference/wp-content/themes/zoe-conference
git pull origin main
```

### On your local machine
```bash
git clone https://github.com/brianpitre/zoeconference.com.git
cd zoeconference.com
# make changes...
git add .
git commit -m "Update theme"
git push origin main
# then on server: git pull
```

---

## WordPress Admin Setup

After installing WordPress:

1. **Activate the theme**: Appearance → Themes → Activate "Zoe Conference 2026"
2. **Configure settings**: Go to **Zoe Conference** menu in the sidebar and fill in:
   - Conference year, dates, location, address
   - Schedule times and events
   - Registration rates and deadlines
   - Registration URL (link to your external registration system)
   - Foundation text
3. **Create Pages** (Settings → Reading → set Homepage to a static page):
   - Home (set as front page)
   - About
   - Speakers
   - Details
   - Register
   - FAQ
4. **Set page slugs** to match: `about`, `speakers`, `details`, `register`, `faq`
5. **Add Speakers**: Go to Speakers → Add New, fill in bio, add photo, set ministry field
6. **Add FAQs**: Go to FAQs → Add New with question as title, answer as content
7. **Set Menus**: Appearance → Menus — create a Primary Menu and assign pages

---

## Recommended Plugins

- **Yoast SEO** — Basic SEO
- **WPForms Lite** — Contact form on About page (if needed)
- **Smush** or **ShortPixel** — Image compression
- **Wordfence** — Basic security

---

## Content Needed from You

To finish the site with real 2026 content:
- [ ] Conference dates
- [ ] Registration URL (external system like Eventbrite, Planning Center, etc.)
- [ ] Speaker names, bios, and headshot photos
- [ ] About/history text for 2026
- [ ] Registration deadline dates for each rate tier
- [ ] Life Women's Foundation blurb
- [ ] Any photos for hero or foundation section
