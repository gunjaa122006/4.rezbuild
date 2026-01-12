/**
 * Resume Keyword Analyzer - Client-side JavaScript
 * Handles UI interactions and theme management
 */

// ============================================================================
// THEME MANAGEMENT
// ============================================================================

class ThemeManager {
    constructor() {
        this.themeToggle = document.getElementById('theme-toggle');
        this.currentTheme = this.getSavedTheme();
        this.init();
    }

    init() {
        // Apply saved theme
        this.applyTheme(this.currentTheme);
        
        // Setup toggle button
        if (this.themeToggle) {
            this.themeToggle.addEventListener('click', () => this.toggleTheme());
        }
        
        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('theme')) {
                this.applyTheme(e.matches ? 'dark' : 'light');
            }
        });
    }

    getSavedTheme() {
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme) {
            return savedTheme;
        }
        // Default to system preference
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        this.currentTheme = theme;
        localStorage.setItem('theme', theme);
    }

    toggleTheme() {
        const newTheme = this.currentTheme === 'light' ? 'dark' : 'light';
        this.applyTheme(newTheme);
        
        // Add animation to toggle button
        if (this.themeToggle) {
            this.themeToggle.style.transform = 'rotate(360deg)';
            setTimeout(() => {
                this.themeToggle.style.transform = '';
            }, 300);
        }
    }
}

// ============================================================================
// FILE UPLOAD HANDLING
// ============================================================================

class FileUploadHandler {
    constructor() {
        this.resumeFileInput = document.getElementById('resume-file');
        this.jobFileInput = document.getElementById('job-file');
        this.resumeFilename = document.getElementById('resume-filename');
        this.jobFilename = document.getElementById('job-filename');
        this.resumeTextarea = document.getElementById('resume-input');
        this.jobTextarea = document.getElementById('job-input');
        
        this.init();
    }

    init() {
        if (this.resumeFileInput) {
            this.resumeFileInput.addEventListener('change', (e) => {
                this.handleFileSelect(e, this.resumeFilename, this.resumeTextarea);
            });
        }
        
        if (this.jobFileInput) {
            this.jobFileInput.addEventListener('change', (e) => {
                this.handleFileSelect(e, this.jobFilename, this.jobTextarea);
            });
        }
    }

    handleFileSelect(event, displayElement, textareaElement) {
        const file = event.target.files[0];
        if (file) {
            displayElement.textContent = `${file.name} (${this.formatFileSize(file.size)})`;
            
            // If it's a text file, read and display content
            if (file.type === 'text/plain') {
                const reader = new FileReader();
                reader.onload = (e) => {
                    textareaElement.value = e.target.result;
                    this.updateCharCount(textareaElement);
                };
                reader.readAsText(file);
            } else {
                textareaElement.placeholder = `File "${file.name}" will be processed on submission...`;
            }
        } else {
            displayElement.textContent = '';
        }
    }

    formatFileSize(bytes) {
        if (bytes >= 1073741824) {
            return (bytes / 1073741824).toFixed(2) + ' GB';
        } else if (bytes >= 1048576) {
            return (bytes / 1048576).toFixed(2) + ' MB';
        } else if (bytes >= 1024) {
            return (bytes / 1024).toFixed(2) + ' KB';
        } else {
            return bytes + ' bytes';
        }
    }

    updateCharCount(textarea) {
        const countElement = textarea.nextElementSibling;
        if (countElement && countElement.classList.contains('char-count')) {
            countElement.textContent = `${textarea.value.length} characters`;
        }
    }
}

// ============================================================================
// CHARACTER COUNTER
// ============================================================================

class CharacterCounter {
    constructor() {
        this.resumeInput = document.getElementById('resume-input');
        this.jobInput = document.getElementById('job-input');
        this.resumeCount = document.getElementById('resume-count');
        this.jobCount = document.getElementById('job-count');
        
        this.init();
    }

    init() {
        if (this.resumeInput && this.resumeCount) {
            this.updateCount(this.resumeInput, this.resumeCount);
            this.resumeInput.addEventListener('input', () => {
                this.updateCount(this.resumeInput, this.resumeCount);
            });
        }
        
        if (this.jobInput && this.jobCount) {
            this.updateCount(this.jobInput, this.jobCount);
            this.jobInput.addEventListener('input', () => {
                this.updateCount(this.jobInput, this.jobCount);
            });
        }
    }

    updateCount(input, countElement) {
        countElement.textContent = `${input.value.length} characters`;
    }
}

// ============================================================================
// FORM HANDLING
// ============================================================================

class FormHandler {
    constructor() {
        this.form = document.getElementById('analyzerForm');
        this.clearBtn = document.getElementById('clear-btn');
        
        this.init();
    }

    init() {
        if (this.clearBtn) {
            this.clearBtn.addEventListener('click', () => this.clearForm());
        }
        
        // Smooth scroll to results if they exist
        const resultsSection = document.getElementById('results-section');
        if (resultsSection) {
            setTimeout(() => {
                resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 300);
        }
    }

    clearForm() {
        if (confirm('Are you sure you want to clear all inputs and results?')) {
            // Clear textareas
            const resumeInput = document.getElementById('resume-input');
            const jobInput = document.getElementById('job-input');
            
            if (resumeInput) {
                resumeInput.value = '';
                resumeInput.placeholder = 'Paste your resume content here or upload a file above...';
            }
            
            if (jobInput) {
                jobInput.value = '';
                jobInput.placeholder = 'Paste the job description here or upload a file above...';
            }
            
            // Clear file inputs
            const resumeFile = document.getElementById('resume-file');
            const jobFile = document.getElementById('job-file');
            
            if (resumeFile) resumeFile.value = '';
            if (jobFile) jobFile.value = '';
            
            // Clear file name displays
            const resumeFilename = document.getElementById('resume-filename');
            const jobFilename = document.getElementById('job-filename');
            
            if (resumeFilename) resumeFilename.textContent = '';
            if (jobFilename) jobFilename.textContent = '';
            
            // Update char counts
            const resumeCount = document.getElementById('resume-count');
            const jobCount = document.getElementById('job-count');
            
            if (resumeCount) resumeCount.textContent = '0 characters';
            if (jobCount) jobCount.textContent = '0 characters';
            
            // Hide results
            const resultsSection = document.getElementById('results-section');
            if (resultsSection) {
                resultsSection.style.display = 'none';
            }
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }
}

// ============================================================================
// INITIALIZATION
// ============================================================================

document.addEventListener('DOMContentLoaded', () => {
    // Initialize all components
    const themeManager = new ThemeManager();
    const fileUploadHandler = new FileUploadHandler();
    const characterCounter = new CharacterCounter();
    const formHandler = new FormHandler();
    
    console.log('Resume Keyword Analyzer - PHP Version initialized');
});
