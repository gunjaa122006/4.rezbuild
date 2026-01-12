<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Handle form submission
$results = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['analyze'])) {
    try {
        // Get resume text
        $resumeText = '';
        if (!empty($_FILES['resume_file']['name'])) {
            $resumeText = extractTextFromFile($_FILES['resume_file']);
        } elseif (!empty($_POST['resume_text'])) {
            $resumeText = $_POST['resume_text'];
        }
        
        // Get job description text
        $jobText = '';
        if (!empty($_FILES['job_file']['name'])) {
            $jobText = extractTextFromFile($_FILES['job_file']);
        } elseif (!empty($_POST['job_text'])) {
            $jobText = $_POST['job_text'];
        }
        
        if (empty($resumeText) || empty($jobText)) {
            throw new Exception('Please provide both resume and job description.');
        }
        
        // Perform keyword analysis
        $analysis = analyzeMatch($resumeText, $jobText);
        
        // Get AI analysis if API key is configured
        $aiAnalysis = null;
        if (isApiKeyConfigured() && isset($_POST['enable_ai'])) {
            try {
                $aiAnalysis = [
                    'quality' => analyzeResumeQuality($resumeText),
                    'plagiarism' => checkPlagiarism($resumeText)
                ];
            } catch (Exception $e) {
                $aiAnalysis = [
                    'error' => $e->getMessage()
                ];
            }
        }
        
        $results = [
            'analysis' => $analysis,
            'ai' => $aiAnalysis,
            'resumeText' => $resumeText,
            'jobText' => $jobText
        ];
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <!-- 3D Animated Background -->
    <div class="animated-bg">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
        <div class="shape shape-5"></div>
        <div class="shape shape-6"></div>
    </div>
    
    <!-- Premium Theme Toggle -->
    <button id="theme-toggle" class="theme-toggle" aria-label="Toggle theme">
        <div class="toggle-track">
            <div class="toggle-thumb">
                <svg class="sun-icon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <circle cx="12" cy="12" r="4"/>
                    <path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"/>
                </svg>
                <svg class="moon-icon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                </svg>
            </div>
        </div>
    </button>
    
    <div class="container">
        <header>
            <div class="header-icon">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h1><?php echo APP_NAME; ?></h1>
            <p class="subtitle">Understand how well your resume aligns with job requirements through transparent keyword analysis + AI-powered quality assessment</p>
        </header>

        <main>
            <form method="POST" enctype="multipart/form-data" id="analyzerForm">
                <div class="input-section">
                    <div class="input-group">
                        <label for="resume-input">
                            <h2>Your Resume</h2>
                            <span class="label-hint">Paste your resume content or upload a file</span>
                        </label>
                        <div class="file-upload-section">
                            <input type="file" id="resume-file" name="resume_file" accept=".txt,.pdf,.doc,.docx,image/*" class="file-input">
                            <label for="resume-file" class="file-upload-btn">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                                Upload Resume File
                            </label>
                            <span id="resume-filename" class="filename-display"></span>
                        </div>
                        <small class="format-hint">Supports: TXT, PDF, Word (.doc/.docx), Images (PNG, JPEG, etc.)</small>
                        <textarea 
                            id="resume-input" 
                            name="resume_text"
                            placeholder="Paste your resume content here or upload a file above..."
                            rows="15"
                        ><?php echo isset($results['resumeText']) ? sanitizeOutput($results['resumeText']) : ''; ?></textarea>
                        <div class="char-count" id="resume-count">0 characters</div>
                    </div>

                    <div class="input-group">
                        <label for="job-input">
                            <h2>Job Description</h2>
                            <span class="label-hint">Paste the job description or upload a file</span>
                        </label>
                        <div class="file-upload-section">
                            <input type="file" id="job-file" name="job_file" accept=".txt,.pdf,.doc,.docx,image/*" class="file-input">
                            <label for="job-file" class="file-upload-btn">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                                Upload Job File
                            </label>
                            <span id="job-filename" class="filename-display"></span>
                        </div>
                        <small class="format-hint">Supports: TXT, PDF, Word (.doc/.docx), Images (PNG, JPEG, etc.)</small>
                        <textarea 
                            id="job-input" 
                            name="job_text"
                            placeholder="Paste the job description here or upload a file above..."
                            rows="15"
                        ><?php echo isset($results['jobText']) ? sanitizeOutput($results['jobText']) : ''; ?></textarea>
                        <div class="char-count" id="job-count">0 characters</div>
                    </div>
                </div>

                <?php if (isApiKeyConfigured()): ?>
                <div class="ai-toggle-section">
                    <label class="ai-toggle-label">
                        <input type="checkbox" name="enable_ai" id="enable-ai" <?php echo (isset($_POST['enable_ai']) ? 'checked' : ''); ?>>
                        <span>Enable AI-Powered Analysis (Quality Assessment & Originality Check)</span>
                    </label>
                </div>
                <?php endif; ?>

                <div class="action-section">
                    <button type="submit" name="analyze" class="analyze-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                        </svg>
                        Analyze Match
                    </button>
                    <button type="button" id="clear-btn" class="clear-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                        </svg>
                        Clear All
                    </button>
                </div>
            </form>

            <?php if ($error): ?>
            <div class="error-message">
                <?php echo sanitizeOutput($error); ?>
            </div>
            <?php endif; ?>

            <?php if ($results): ?>
            <div id="results-section" class="results-section">
                <div class="results-header">
                    <h2>Analysis Results</h2>
                </div>

                <?php if ($results['ai'] && !isset($results['ai']['error'])): ?>
                <div class="ai-analysis-section">
                    <h3 class="ai-section-title">🤖 AI-Powered Analysis</h3>
                    
                    <div class="ai-results-grid">
                        <div class="ai-card quality-card">
                            <h4>📊 Resume Quality Assessment</h4>
                            <div class="ai-content">
                                <?php echo nl2br(sanitizeOutput($results['ai']['quality'])); ?>
                            </div>
                        </div>
                        
                        <div class="ai-card plagiarism-card">
                            <h4>🔍 Originality Check</h4>
                            <div class="ai-content">
                                <?php echo nl2br(sanitizeOutput($results['ai']['plagiarism'])); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php elseif ($results['ai'] && isset($results['ai']['error'])): ?>
                <div class="ai-analysis-section">
                    <h3 class="ai-section-title">🤖 AI-Powered Analysis</h3>
                    <div class="error-message">
                        AI Analysis Error: <?php echo sanitizeOutput($results['ai']['error']); ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="score-card">
                    <div class="score-display">
                        <div class="score-value"><?php echo $results['analysis']['score']; ?>%</div>
                        <div class="score-label">Keyword Match</div>
                    </div>
                    <div class="score-explanation">
                        Your resume matches <strong><?php echo $results['analysis']['matchedCount']; ?> out of <?php echo $results['analysis']['totalJobKeywords']; ?></strong> key terms from the job description.
                    </div>
                </div>

                <div class="results-grid">
                    <div class="result-card matched-card">
                        <h3>✓ Matched Keywords</h3>
                        <p class="card-description">Keywords found in both your resume and the job description</p>
                        <div class="keyword-container">
                            <?php if (!empty($results['analysis']['matched'])): ?>
                                <?php foreach ($results['analysis']['matched'] as $keyword): ?>
                                    <span class="keyword-tag matched"><?php echo sanitizeOutput($keyword); ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="empty-state">No matching keywords found</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="result-card missing-card">
                        <h3>⚠ Missing Keywords</h3>
                        <p class="card-description">Important keywords from the job description not found in your resume</p>
                        <div class="keyword-container">
                            <?php if (!empty($results['analysis']['missing'])): ?>
                                <?php foreach ($results['analysis']['missing'] as $keyword): ?>
                                    <span class="keyword-tag missing"><?php echo sanitizeOutput($keyword); ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="empty-state">All keywords matched!</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="result-card resume-only-card">
                        <h3>ℹ Your Additional Keywords</h3>
                        <p class="card-description">Keywords in your resume that don't appear in this job description</p>
                        <div class="keyword-container">
                            <?php if (!empty($results['analysis']['resumeOnly'])): ?>
                                <?php foreach (array_slice($results['analysis']['resumeOnly'], 0, 20) as $keyword): ?>
                                    <span class="keyword-tag resume-only"><?php echo sanitizeOutput($keyword); ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="empty-state">No additional keywords</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="methodology">
                    <details>
                        <summary>How is the match score calculated?</summary>
                        <div class="methodology-content">
                            <p><strong>Keyword Extraction:</strong> Text is normalized (lowercase, punctuation removed) and tokenized. Common stop words (like "the", "and", "is") are filtered out. Keywords are identified by frequency and length (minimum 3 characters).</p>
                            
                            <p><strong>Match Score Formula:</strong></p>
                            <code>Match Score = (Matched Keywords / Total Job Keywords) × 100%</code>
                            
                            <p>This score represents the percentage of important keywords from the job description that appear in your resume. A higher score indicates better alignment.</p>
                            
                            <p><strong>Note:</strong> This is a keyword-based analysis tool. It does not assess context, experience quality, or other qualitative factors that human recruiters consider.</p>
                        </div>
                    </details>
                </div>
            </div>
            <?php endif; ?>
        </main>

        <footer>
            <p>© 2026 <?php echo APP_NAME; ?> | Server-side processing with PHP</p>
        </footer>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
