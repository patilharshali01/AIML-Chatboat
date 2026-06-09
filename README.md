# AIML Chatbot - XAMPP Local Server Deployment

This project is a complete AIML (Artificial Intelligence Markup Language) chatbot that runs on a local XAMPP server.

## Project Structure

```
AIML-Chatbot/
├── index.html           # Web interface (frontend)
├── chatbot.php          # PHP backend (AIML processor)
├── knowledge_base.xml   # AIML knowledge base (patterns & responses)
└── README.md           # This file
```

## Prerequisites

- **XAMPP** installed on your system (Apache + PHP)
- PHP 5.4+ (comes with XAMPP)
- A modern web browser

## Setup Instructions

### Step 1: Copy Project to XAMPP
1. Locate your XAMPP installation directory
   - Windows: Usually `C:\xampp` or `C:\Program Files\XAMPP`
   
2. Copy the entire `AIML-Chatbot` folder to the XAMPP `htdocs` directory:
   ```
   C:\xampp\htdocs\AIML-Chatbot
   ```

### Step 2: Start XAMPP Services
1. Open XAMPP Control Panel
2. Click **Start** next to Apache
3. Wait for Apache to start (port 80)

### Step 3: Access the Chatbot
Open your browser and navigate to:
```
http://localhost/AIML-Chatbot/index.html
```

You should see the chatbot interface and can start chatting immediately!

## How It Works

### Frontend (index.html)
- Modern, responsive web interface
- Real-time chat display with animations
- Sends user messages to the PHP backend via AJAX
- Displays bot responses with typing indicator

### Backend (chatbot.php)
- Loads AIML patterns from `knowledge_base.xml`
- Processes user input and finds matching patterns
- Handles wildcard patterns with `*` character
- Returns JSON responses to the frontend

### Knowledge Base (knowledge_base.xml)
- AIML 2.0 format XML file
- Contains `<category>` blocks with:
  - `<pattern>`: User input pattern to match
  - `<template>`: Bot response
- Supports wildcards (*) for flexible matching

## Example Patterns

The default knowledge base includes patterns for:
- Greetings: "hello", "hi", "how are you"
- Identity: "what is your name", "what is AIML", "what is XAMPP"
- Help: "help", "what can you do"
- Goodbyes: "goodbye", "bye"
- Wildcard fallback for unknown inputs

## Adding New Patterns

Edit `knowledge_base.xml` to add new conversation patterns:

```xml
<category>
    <pattern>YOUR PATTERN HERE</pattern>
    <template>Your response here.</template>
</category>
```

### Example with Wildcard:
```xml
<category>
    <pattern>HELLO MY NAME IS *</pattern>
    <template>Nice to meet you, <star/>!</template>
</category>
```

## Troubleshooting

### Apache Won't Start
- Check if port 80 is already in use
- Try changing Apache port in `httpd.conf` (config in XAMPP)

### chatbot.php Not Found
- Verify files are in `C:\xampp\htdocs\AIML-Chatbot`
- Restart Apache service
- Check browser console (F12) for errors

### Knowledge Base Won't Load
- Ensure `knowledge_base.xml` is in the same directory as `chatbot.php`
- Verify XML syntax is valid
- Check file permissions (should be readable)

### AJAX Errors in Console
- Open browser Developer Tools (F12)
- Check Console tab for error messages
- Verify Apache is running on port 80

## Customization

### Change Bot Name
Edit the header in `index.html`:
```html
<h1>🤖 Your Bot Name</h1>
```

### Modify Colors/Styling
Edit the CSS in `index.html` `<style>` section to change:
- Background colors
- Message bubble colors
- Fonts and sizes

### Expand Knowledge Base
Add more categories to `knowledge_base.xml` to teach the bot new responses.

## Advanced Features

### Logging Conversations (Optional)
To add conversation logging, modify `chatbot.php` to save interactions to a database or file.

### Database Integration (Optional)
Extend the chatbot to use MySQL for dynamic pattern storage and user conversations.

### REST API (Optional)
The PHP backend already supports JSON responses - use it with external applications.

## File Permissions

Make sure XAMPP has read access to:
- `knowledge_base.xml`
- `chatbot.php`

On Linux/Mac, you may need to run:
```bash
chmod 644 knowledge_base.xml chatbot.php
```

## Performance Tips

- Keep `knowledge_base.xml` reasonably sized for faster parsing
- For large knowledge bases, consider using a database instead
- Compress CSS/JavaScript for production use

## Future Enhancements

- [ ] Integration with machine learning models
- [ ] Database storage for persistent conversations
- [ ] Multi-language support
- [ ] User authentication system
- [ ] Admin panel for pattern management
- [ ] Natural Language Processing (NLP)

## License

This project is free to use and modify for personal and commercial projects.

## Support

For issues or questions:
1. Check the troubleshooting section
2. Verify XAMPP is running correctly
3. Check browser console for error messages
4. Ensure all files are in the correct locations

---

**Happy Chatbotting!** 🚀
