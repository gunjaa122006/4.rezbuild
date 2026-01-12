# Resume Keyword Analyzer - PHP Version

A production-ready, server-side Resume Keyword Analyzer built with PHP. This tool helps job seekers optimize their resumes by analyzing keyword matches with job descriptions, providing AI-powered quality assessments, and delivering actionable insights.

## ✨ Features

### Core Functionality
- **Keyword Analysis**: Extracts and compares keywords between resumes and job descriptions
- **Match Score**: Calculates percentage match based on keyword alignment
- **Visual Results**: Color-coded keyword categories (Matched, Missing, Additional)
- **AI-Powered Analysis**: Optional Gemini API integration for quality assessment and originality checking

### Technical Features
- **Server-Side Processing**: Secure PHP backend with proper sanitization
- **File Upload Support**: TXT, PDF, Word documents, and all image formats
- **Dark/Light Theme**: User preference with localStorage persistence
- **Responsive Design**: Works on desktop, tablet, and mobile devices
- **Premium UI/UX**: Modern design with smooth animations and SVG icons

## 📋 Requirements

- **PHP**: 7.4 or higher
- **Web Server**: Apache, Nginx, or PHP built-in server
- **PHP Extensions**:
  - `curl` (for Gemini API calls)
  - `json` (usually included by default)
  - `fileinfo` (for file type detection)

## 🚀 Installation

### 1. Clone or Download
```bash
git clone <repository-url>
cd php-version
```

### 2. Configure API Key
Edit `config.php` and add your Gemini API key:
```php
define('GEMINI_API_KEY', 'YOUR_GEMINI_API_KEY_HERE');
```

Get your free API key at: https://aistudio.google.com/app/apikey

### 3. Set Permissions
```bash
chmod 755 uploads/
chmod 644 config.php
```

### 4. Start Server

**Option A: PHP Built-in Server (Development)**
```bash
php -S localhost:8000
```

**Option B: Apache/Nginx**
Point your virtual host to the `php-version` directory.

### 5. Access Application
Open your browser and navigate to:
```
http://localhost:8000/index.php
```

## 📁 Project Structure

```
php-version/
├── index.php                 # Main application page
├── config.php               # Configuration (API keys, settings)
├── includes/
│   └── functions.php        # Helper functions for text processing
├── assets/
│   ├── css/
│   │   └── styles.css      # Stylesheet
│   └── js/
│       └── script.js       # Client-side JavaScript
├── uploads/                # Temporary file uploads (create this)
└── README.md              # This file
```

## 🎯 Usage

### Basic Workflow
1. **Enter Content**:
   - Paste resume text OR upload resume file
   - Paste job description OR upload job description file

2. **Optional AI Analysis**:
   - Check "Enable AI-Powered Analysis" for quality assessment
   - Requires valid Gemini API key

3. **Analyze**:
   - Click "Analyze Match" button
   - View results with match score and keyword breakdown

4. **Review Results**:
   - **Match Score**: Percentage of job keywords found in resume
   - **Matched Keywords**: Terms appearing in both documents
   - **Missing Keywords**: Job terms not in resume (add these!)
   - **Additional Keywords**: Resume terms not in job description

### Supported File Formats
- **Text**: `.txt`
- **PDFs**: `.pdf` (via Gemini Vision API)
- **Word**: `.doc`, `.docx` (via Gemini Vision API)
- **Images**: `.png`, `.jpg`, `.jpeg`, `.gif`, `.webp` (via OCR)

## ⚙️ Configuration

### API Settings
Edit `config.php`:
```php
// Gemini API Key
define('GEMINI_API_KEY', 'your-key-here');

// Model preferences (tries in order)
define('GEMINI_MODELS', [
    'gemini-2.5-flash',
    'gemini-flash-latest',
    'gemini-2.5-pro'
]);
```

### File Upload Settings
```php
// Maximum file size (10MB default)
define('MAX_FILE_SIZE', 10 * 1024 * 1024);

// Allowed file extensions
define('ALLOWED_EXTENSIONS', ['txt', 'pdf', 'doc', 'docx', 'png', 'jpg']);
```

## 🔒 Security Features

- Input sanitization with `htmlspecialchars()`
- File type validation
- File size limits
- SQL injection prevention (N/A - no database)
- CSRF protection ready (add tokens if needed)
- Secure file upload handling

## 🎨 Customization

### Theme Colors
Edit CSS variables in `assets/css/styles.css`:
```css
:root {
    --primary-color: #667eea;
    --secondary-color: #764ba2;
    --success-color: #16a34a;
    /* ... more colors */
}
```

### Stop Words
Edit the `$STOP_WORDS` array in `includes/functions.php` to customize which words are filtered out during keyword extraction.

## 🐛 Troubleshooting

### Issue: "AI analysis not available"
**Solution**: Check that:
1. Gemini API key is correctly set in `config.php`
2. `curl` extension is enabled in PHP
3. Your API key has proper permissions

### Issue: File upload fails
**Solution**: 
1. Check `uploads/` directory exists and is writable
2. Verify PHP `upload_max_filesize` and `post_max_size` in php.ini
3. Ensure file size is under `MAX_FILE_SIZE` limit

### Issue: PDF/Image text extraction fails
**Solution**:
1. Gemini API key must be valid
2. Try converting PDF to TXT or taking screenshots
3. Check error messages in browser console

## 📊 How It Works

### Keyword Extraction Algorithm
1. **Normalize**: Convert to lowercase, remove punctuation
2. **Tokenize**: Split into individual words
3. **Filter**: Remove stop words and short words (< 3 chars)
4. **Count**: Calculate word frequency
5. **Rank**: Select top N keywords by frequency

### Match Score Calculation
```
Match Score = (Matched Keywords / Total Job Keywords) × 100%
```

### AI Analysis
- Uses Gemini 2.5/2.0 models for natural language understanding
- Analyzes resume structure, content quality, and ATS-friendliness
- Checks for originality and provides constructive feedback

## 🚀 Performance

- **Keyword Analysis**: < 1 second for typical documents
- **AI Analysis**: 2-5 seconds per analysis (depends on API)
- **File Upload**: Supports files up to 10MB
- **Concurrent Users**: Limited by PHP server configuration

## 📝 License

MIT License - feel free to use for personal or commercial projects.

## 🤝 Contributing

Contributions welcome! Please:
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## 📧 Support

For issues or questions:
- Check the Troubleshooting section above
- Review `includes/functions.php` for implementation details
- Open an issue on GitHub

## 🎓 Credits

Built with:
- **PHP** (server-side processing)
- **Gemini AI** (Google's generative AI)
- **Vanilla JavaScript** (client-side interactions)
- **CSS3** (modern styling with CSS variables)

---

**Version**: 2.0-PHP  
**Last Updated**: January 2026
