# Resume Keyword Analyzer - PHP Version
# Quick Start Guide

## 🚀 Quick Start (5 minutes)

### Step 1: Get API Key
1. Visit: https://aistudio.google.com/app/apikey
2. Click "Create API Key"
3. Copy the generated key

### Step 2: Configure
Open `config.php` and replace:
```php
define('GEMINI_API_KEY', 'YOUR_API_KEY_HERE');
```

### Step 3: Run
```bash
cd php-version
php -S localhost:8000
```

### Step 4: Use
Open browser: `http://localhost:8000`

## 💡 Usage Tips

### Basic Analysis (No API Key Needed)
1. Paste resume text
2. Paste job description
3. Click "Analyze Match"
4. View keyword match results

### With AI Analysis (API Key Required)
1. Check "Enable AI-Powered Analysis"
2. Submit form
3. Get quality assessment + originality check

### File Upload
- Supported: TXT, PDF, Word, Images
- Max size: 10MB
- Drag-drop or click to upload

## 🔧 Common Issues

### Port 8000 in use?
```bash
php -S localhost:8080
```

### Missing curl extension?
**Windows**: Uncomment in php.ini:
```ini
extension=curl
```

**Linux/Mac**:
```bash
sudo apt-get install php-curl
# or
sudo yum install php-curl
```

### File upload not working?
Check permissions:
```bash
chmod 755 uploads/
```

## 📱 Access from Mobile
1. Find your IP: `ipconfig` (Windows) or `ifconfig` (Mac/Linux)
2. Run: `php -S 0.0.0.0:8000`
3. Access from mobile: `http://YOUR_IP:8000`

## 🎨 Customization

### Change Theme Colors
Edit `assets/css/styles.css`:
```css
:root {
    --primary-color: #667eea;  /* Your color */
    --secondary-color: #764ba2; /* Your color */
}
```

### Adjust Max File Size
Edit `config.php`:
```php
define('MAX_FILE_SIZE', 20 * 1024 * 1024); // 20MB
```

## 📖 Next Steps

- Read full `README.md` for detailed documentation
- Check `includes/functions.php` for customization
- Review `config.php` for all settings

## 🆘 Need Help?

1. Check error messages in browser
2. Look at PHP error log
3. Verify API key at: https://aistudio.google.com/
4. Ensure all files uploaded correctly

---

**Ready to analyze!** 🎉
