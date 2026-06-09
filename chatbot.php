<?php
/**
 * AIML Chatbot Engine
 * Simple PHP-based AIML processor for local XAMPP deployment
 */

class AIMLChatbot {
    private $aiml_data = array();
    private $xml_file = 'knowledge_base.xml';
    
    public function __construct() {
        $this->loadAIML();
    }
    
    /**
     * Load AIML data from XML file
     */
    private function loadAIML() {
        if (!file_exists($this->xml_file)) {
            die("Error: knowledge_base.xml not found!");
        }
        
        $xml = simplexml_load_file($this->xml_file);
        
        foreach ($xml->category as $category) {
            $pattern = (string)$category->pattern;
            $template = (string)$category->template;
            
            $this->aiml_data[$pattern] = $template;
        }
    }
    
    /**
     * Process user input and return response
     */
    public function getResponse($user_input) {
        $user_input = trim(strtoupper($user_input));
        
        if (empty($user_input)) {
            return "Please say something!";
        }
        
        // Try exact match first
        if (isset($this->aiml_data[$user_input])) {
            return $this->aiml_data[$user_input];
        }
        
        // Try pattern matching with wildcards (*)
        foreach ($this->aiml_data as $pattern => $response) {
            if (strpos($pattern, '*') !== false) {
                // Convert AIML pattern to regex
                $regex_pattern = str_replace('*', '.*', $pattern);
                $regex_pattern = '/^' . $regex_pattern . '$/';
                
                if (preg_match($regex_pattern, $user_input, $matches)) {
                    $response_text = $response;
                    
                    // Replace <star/> with captured groups
                    if (isset($matches[1])) {
                        $response_text = str_replace('<star/>', trim($matches[1]), $response_text);
                    }
                    
                    return $response_text;
                }
            }
        }
        
        // Return default response (fallback pattern *)
        if (isset($this->aiml_data['*'])) {
            return $this->aiml_data['*'];
        }
        
        return "I don't understand. Please try again.";
    }
    
    /**
     * Get all available patterns (for help/debugging)
     */
    public function getPatterns() {
        $patterns = array();
        foreach (array_keys($this->aiml_data) as $pattern) {
            if ($pattern !== '*') {
                $patterns[] = $pattern;
            }
        }
        return $patterns;
    }
}

// Handle AJAX requests
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['message'])) {
        echo json_encode(['error' => 'No message provided']);
        exit;
    }
    
    $chatbot = new AIMLChatbot();
    $user_message = $data['message'];
    $bot_response = $chatbot->getResponse($user_message);
    
    echo json_encode([
        'user_message' => $user_message,
        'bot_response' => $bot_response,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
} else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Return available patterns
    if (isset($_GET['action']) && $_GET['action'] === 'patterns') {
        $chatbot = new AIMLChatbot();
        echo json_encode([
            'patterns' => $chatbot->getPatterns()
        ]);
    } else {
        echo json_encode(['error' => 'Use POST method to send messages']);
    }
}
?>
