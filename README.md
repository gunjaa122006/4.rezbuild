# Resume Keyword Analyzer

A production-ready, client-side web application that helps job seekers understand how well their resume aligns with job descriptions through transparent keyword analysis and AI-powered quality assessment.

## Problem Statement

Job applicants often submit resumes that don't align well with job descriptions, leading to rejection despite having relevant skills. Applicant Tracking Systems (ATS) frequently rely on keyword matching, yet candidates lack visibility into how well their resumes align with role requirements.

This application provides transparent keyword analysis to help users understand resume-to-job alignment, plus optional AI-powered insights into resume quality and originality.

## Features

### Core Features
- **File Upload Support**: Upload resume and job description files (.txt format)
- **Two-Panel Input Interface**: Side-by-side text areas for paste or file upload
- **Intelligent Keyword Extraction**: Normalizes text, removes stop words, and identifies significant terms
- **Transparent Scoring**: Clear match percentage based on keyword overlap
- **Detailed Analysis**:
  - ✓ Matched Keywords: Terms found in both documents
  - ⚠ Missing Keywords: Important terms from job description not in resume
  - ℹ Additional Keywords: Terms in resume not in job description

### AI-Powered Features (Optional - Requires Free Gemini API Key)
- **🤖 Resume Quality Assessment**: 
  - Structure and formatting analysis
  - Content clarity and impact evaluation
  - Professional language assessment
  - ATS-friendliness check
  - Actionable improvement suggestions
  
- **🔍 Originality Check**:
  - Generic template language detection
  - Overused buzzwords identification
  - Copy-pasted content detection
  - Authenticity assessment
  - Overall originality scoring

### Additional Features
- **Score Explanation**: Context for what the match percentage means
- **Methodology Disclosure**: Clear explanation of how analysis is performed
- **Responsive Design**: Works on desktop, tablet, and mobile devices
- **Client-Side Processing**: All data stays in your browser - nothing sent to servers (except optional Gemini API)

## Technical Implementation

### Architecture

The application follows a clean, modular architecture with five main modules:

1. **Gemini AI Integration Module** (`app.js` lines 1-100)
   - API communication with Google Gemini
   - Resume quality analysis
   - Plagiarism/originality detection

2. **File Processing Module** (`app.js` lines 102-130)
   - File upload handling
   - Text extraction from various formats

3. **Text Processing Module** (`app.js` lines 132-230)
   - Text normalization
   - Tokenization
   - Stop word filtering
   - Keyword extraction with frequency analysis

4. **Analysis Module** (`app.js` lines 232-280)
   - Keyword comparison
   - Match score calculation
   - Statistical analysis

5. **UI Module** (`app.js` lines 282-end)
   - Event handling
   - Result rendering
   - User feedback
   - File upload management

### Keyword Extraction Algorithm

1. **Normalization**: Convert to lowercase, remove punctuation and special characters
2. **Tokenization**: Split text into individual words
3. **Filtering**: Remove stop words and words shorter than 3 characters
4. **Frequency Analysis**: Count occurrences of each keyword
5. **Ranking**: Sort by frequency to identify most important terms

### Match Score Formula

```
Match Score = (Matched Keywords / Total Job Keywords) × 100%
```

This represents the percentage of important keywords from the job description that appear in the resume.

## Technology Stack

- **HTML5**: Semantic markup with file upload support
- **CSS3**: Modern, responsive styling with CSS Grid and Flexbox
- **Vanilla JavaScript (ES6+)**: No external dependencies for core functionality
- **Regular Expressions**: Text processing and normalization
- **Fetch API**: Communication with Gemini API (optional feature)
- **Google Gemini API**: AI-powered resume analysis (optional, free tier)

## Usage

### Basic Usage (No API Key Required)

1. **Open the Application**: Open `index.html` in a modern web browser
2. **Enter Your Resume**: 
   - Paste resume text into the left text area, OR
   - Click "Upload Resume File" to upload a .txt file
3. **Enter Job Description**: 
   - Paste job description into the right text area, OR
   - Click "Upload Job File" to upload a .txt file
4. **Analyze**: Click "Analyze Match" button
5. **Review Results**: 
   - Check your keyword match score
   - Review matched keywords (strengths)
   - Review missing keywords (areas to improve)
   - See additional keywords in your resume

### AI-Enhanced Usage (Requires Free Gemini API Key)

1. **Get Your Free API Key**: Visit [API_SETUP.md](API_SETUP.md) for detailed instructions
   - Go to https://makersuite.google.com/app/apikey
   - Create a free API key (takes 30 seconds)
2. **Enter API Key**: Paste your Gemini API key in the field at the top of the page
3. **Run Analysis**: Follow basic usage steps above
4. **Review AI Insights**:
   - **Resume Quality Assessment**: Detailed feedback on structure, content, and ATS-friendliness
   - **Originality Check**: Analysis of template usage, clichés, and content authenticity

### Tips for Best Results

- Include complete resume content (not just bullet points)
- Use the full job description (not just requirements)
- Minimum 50 characters required for each input
- For file uploads, use .txt format for best compatibility
- Focus on missing keywords that are actually relevant to your experience
- Don't keyword-stuff - use terms naturally and honestly
- AI analysis provides actionable insights - use them to improve your resume

## Edge Cases Handled

- ✅ Empty inputs (validation with helpful error messages)
- ✅ Very large text blocks (efficient processing, display limiting)
- ✅ Duplicate keywords (counted accurately via frequency map)
- ✅ Common filler words (comprehensive stop word list)
- ✅ Special characters and formatting (normalization)
- ✅ Case sensitivity (normalized to lowercase)
- ✅ Very short inputs (50 character minimum)
- ✅ File upload errors (clear error messages and recovery)
- ✅ Invalid API keys (graceful error handling)
- ✅ API rate limits (user-friendly error messages)
- ✅ Network failures (timeout handling and retry suggestions)

## Deployment

This application is ready to deploy on any static hosting service:

### GitHub Pages

1. Create a new GitHub repository
2. Push these files to the repository
3. Go to Settings → Pages
4. Select main branch as source
5. Your site will be live at `https://username.github.io/repository-name/`

### Netlify

1. Drag and drop the folder to Netlify
2. Or connect GitHub repository for continuous deployment
3. Site will be live immediately

### Local Testing

Simply open `index.html` in any modern browser (Chrome, Firefox, Safari, Edge).

## Browser Compatibility

- Chrome/Edge: ✅ Full support
- Firefox: ✅ Full support  
- Safari: ✅ Full support
- IE11: ❌ Not supported (requires ES6+)

## Limitations & Transparency

### Keyword Analysis
This tool provides **keyword-based analysis only**. It does not:
- Assess context or semantic meaning
- Evaluate experience quality or relevance
- Consider candidate qualifications beyond keywords
- Guarantee ATS performance (systems vary)
- Replace human review by recruiters

### AI Analysis (When Enabled)
- Uses Google's Gemini AI model for quality and originality assessment
- Provides helpful insights but is not a substitute for professional resume review
- Plagiarism detection identifies patterns (generic templates, clichés) rather than checking against specific sources
- Results are AI-generated suggestions - use your judgment

**Use this tool as a guide, not a guarantee of success.**

## Privacy

### Core Keyword Analysis
All keyword processing happens client-side in your browser. No data is transmitted to any server.

### AI Analysis (Optional)
When you provide a Gemini API key:
- Your resume text is sent to Google's Gemini API via HTTPS
- Google processes the request and returns the analysis
- Google does not use your data for model training (per Gemini API terms)
- Your API key is stored only in browser memory (not saved permanently)
- No third-party servers receive your data

**Your resume and job description content never leave your device except for optional Gemini API calls.**

## License

This is a production-ready application created for real-world use. Feel free to use, modify, and distribute as needed.

## Future Enhancements

Potential improvements for future versions:
- PDF file upload support (using PDF.js library)
- Word document support (.doc, .docx)
- Export results as PDF report
- Keyword highlighting in original text
- Multi-phrase keyword detection
- Industry-specific stop word lists
- Synonym matching
- History/comparison of multiple jobs
- Local storage of API key (optional, with encryption)
- Batch analysis of multiple resumes
- Custom keyword importance weighting

---

**Built with care for job seekers everywhere.** Good luck with your applications! 🚀
