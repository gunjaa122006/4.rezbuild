<?php
/**
 * Helper Functions
 * Text Processing and Keyword Analysis
 */

// Stop words list
$STOP_WORDS = [
    'a', 'about', 'above', 'after', 'again', 'against', 'all', 'am', 'an', 'and', 'any', 'are', 'as', 'at',
    'be', 'because', 'been', 'before', 'being', 'below', 'between', 'both', 'but', 'by',
    'can', 'cannot', 'could', 'did', 'do', 'does', 'doing', 'don', 'down', 'during',
    'each', 'few', 'for', 'from', 'further', 'had', 'has', 'have', 'having', 'he', 'her', 'here', 'hers', 'herself', 'him', 'himself', 'his', 'how',
    'i', 'if', 'in', 'into', 'is', 'it', 'its', 'itself',
    'just', 'll', 'm', 'me', 'more', 'most', 'my', 'myself',
    'no', 'nor', 'not', 'now', 'o', 'of', 'off', 'on', 'once', 'only', 'or', 'other', 'our', 'ours', 'ourselves', 'out', 'over', 'own',
    're', 's', 'same', 'she', 'should', 'so', 'some', 'such',
    't', 'than', 'that', 'the', 'their', 'theirs', 'them', 'themselves', 'then', 'there', 'these', 'they', 'this', 'those', 'through', 'to', 'too',
    'under', 'until', 'up', 'very', 've', 'was', 'we', 'were', 'what', 'when', 'where', 'which', 'while', 'who', 'whom', 'why', 'will', 'with',
    'you', 'your', 'yours', 'yourself', 'yourselves'
];

/**
 * Normalize text (lowercase, remove punctuation)
 */
function normalizeText($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^\w\s-]/', ' ', $text);
    $text = preg_replace('/\s+/', ' ', $text);
    return trim($text);
}

/**
 * Tokenize text into words
 */
function tokenize($text) {
    $normalized = normalizeText($text);
    return array_filter(explode(' ', $normalized), function($word) {
        return strlen($word) >= 3;
    });
}

/**
 * Filter out stop words
 */
function filterStopWords($tokens) {
    global $STOP_WORDS;
    return array_filter($tokens, function($token) use ($STOP_WORDS) {
        return !in_array($token, $STOP_WORDS);
    });
}

/**
 * Extract keywords with frequency
 */
function extractKeywords($text, $minLength = 3) {
    $tokens = tokenize($text);
    $filtered = filterStopWords($tokens);
    
    $frequency = [];
    foreach ($filtered as $token) {
        if (strlen($token) >= $minLength) {
            if (!isset($frequency[$token])) {
                $frequency[$token] = 0;
            }
            $frequency[$token]++;
        }
    }
    
    arsort($frequency);
    return $frequency;
}

/**
 * Get top N keywords
 */
function getTopKeywords($keywords, $n = 30) {
    return array_slice($keywords, 0, $n, true);
}

/**
 * Analyze keyword match between resume and job description
 */
function analyzeMatch($resumeText, $jobText) {
    $resumeKeywords = extractKeywords($resumeText);
    $jobKeywords = extractKeywords($jobText);
    
    $resumeTop = array_keys(getTopKeywords($resumeKeywords, 30));
    $jobTop = array_keys(getTopKeywords($jobKeywords, 30));
    
    $matched = array_values(array_intersect($jobTop, $resumeTop));
    $missing = array_values(array_diff($jobTop, $resumeTop));
    $resumeOnly = array_values(array_diff($resumeTop, $jobTop));
    
    $matchScore = count($jobTop) > 0 
        ? round((count($matched) / count($jobTop)) * 100, 1)
        : 0;
    
    return [
        'score' => $matchScore,
        'matched' => $matched,
        'missing' => $missing,
        'resumeOnly' => $resumeOnly,
        'totalJobKeywords' => count($jobTop),
        'totalResumeKeywords' => count($resumeTop),
        'matchedCount' => count($matched)
    ];
}

/**
 * Call Gemini API with fallback models
 */
function callGeminiAPI($prompt, $maxTokens = 4096) {
    $models = GEMINI_MODELS;
    
    foreach ($models as $model) {
        $url = GEMINI_API_BASE_URL . $model . ':generateContent?key=' . GEMINI_API_KEY;
        
        $data = [
            'contents' => [[
                'parts' => [['text' => $prompt]]
            ]],
            'generationConfig' => [
                'temperature' => 0.7,
                'maxOutputTokens' => $maxTokens
            ]
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            $result = json_decode($response, true);
            if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                return $result['candidates'][0]['content']['parts'][0]['text'];
            }
        }
    }
    
    throw new Exception('AI analysis not available. Please check your API key configuration.');
}

/**
 * Analyze resume quality
 */
function analyzeResumeQuality($resumeText) {
    $prompt = "Analyze this resume and provide detailed feedback on:\n\n"
        . "1. Structure and Formatting\n"
        . "2. Content Quality and Relevance\n"
        . "3. Achievement Quantification\n"
        . "4. ATS-Friendliness\n"
        . "5. Key Strengths\n"
        . "6. Areas for Improvement\n\n"
        . "Resume:\n{$resumeText}\n\n"
        . "Provide specific, actionable feedback in a professional tone.";
    
    return callGeminiAPI($prompt);
}

/**
 * Check plagiarism/originality
 */
function checkPlagiarism($resumeText) {
    $prompt = "Analyze this resume for originality and provide insights on:\n\n"
        . "1. Generic Template Language vs. Personalized Content\n"
        . "2. Overused Buzzwords or Clichés\n"
        . "3. Authenticity Indicators\n"
        . "4. Recommendations for Improvement\n\n"
        . "Resume:\n{$resumeText}\n\n"
        . "Be honest but constructive in your assessment.";
    
    return callGeminiAPI($prompt);
}

/**
 * Extract text from uploaded file
 */
function extractTextFromFile($file) {
    $fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filePath = $file['tmp_name'];
    
    // Handle text files
    if ($fileType === 'txt') {
        return file_get_contents($filePath);
    }
    
    // Handle images and PDFs (requires Gemini Vision API)
    if (in_array($fileType, ['png', 'jpg', 'jpeg', 'gif', 'webp', 'pdf'])) {
        return extractTextWithGemini($filePath, $file['type']);
    }
    
    // For DOC/DOCX, suggest conversion
    throw new Exception("Please convert {$fileType} files to TXT, PDF, or image format.");
}

/**
 * Extract text using Gemini Vision API
 */
function extractTextWithGemini($filePath, $mimeType) {
    $models = ['gemini-2.5-flash', 'gemini-flash-latest', 'gemini-2.5-pro'];
    $base64Data = base64_encode(file_get_contents($filePath));
    
    foreach ($models as $model) {
        $url = GEMINI_API_BASE_URL . $model . ':generateContent?key=' . GEMINI_API_KEY;
        
        $data = [
            'contents' => [[
                'parts' => [
                    ['text' => 'Extract all text from this document. Return ONLY the extracted text, maintaining structure.'],
                    [
                        'inline_data' => [
                            'mime_type' => $mimeType,
                            'data' => $base64Data
                        ]
                    ]
                ]
            ]],
            'generationConfig' => [
                'temperature' => 0.1,
                'maxOutputTokens' => 4096
            ]
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            $result = json_decode($response, true);
            if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                return $result['candidates'][0]['content']['parts'][0]['text'];
            }
        }
    }
    
    throw new Exception('Unable to extract text from file. Try converting to TXT format.');
}

/**
 * Sanitize output for HTML display
 */
function sanitizeOutput($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Format file size
 */
function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}
