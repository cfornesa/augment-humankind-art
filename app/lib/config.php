<?php
/**
 * Platform-agnostic configuration for embedded-art
 * This file works on both Replit and Hostinger without modification.
 *
 * IMPORTANT: This file is in .gitignore and should NEVER be committed to git.
 */

return [
  // ================================
  // DATABASE
  // ================================
  // On Replit: Leave commented out (will auto-fallback to SQLite)
  // On Hostinger: Uncomment and fill in your MySQL credentials from cPanel

  'DB_DRIVER' => 'mysql',
  'DB_HOST' => '127.0.0.1',  // or 'localhost'
  'DB_NAME' => 'u276695328_artdb',  // Your database name
  'DB_USER' => 'u276695328_artuser',  // Your database user
  'DB_PASS' => '?@!ART9s1s20e18',  // Your database password

  // ================================
  // EMAIL (SMTP)
  // ================================
  // Works on both Replit and Hostinger
  // Fill in your SMTP credentials below:

  'SMTP_HOST' => 'smtp.hostinger.com',  // e.g., 'smtp.gmail.com' or your mail server
  'SMTP_PORT' => 587,  // Usually 587 for STARTTLS
  'SMTP_USER' => 'contact@augmenthumankind.com',  // Your SMTP username/email
  'SMTP_PASS' => '?@!MAIL9s1s20e18',  // Your SMTP password or app password

  // ================================
  // CORS (Cross-Origin Resource Sharing)
  // ================================
  // Allows both Replit and Hostinger domains
  'ALLOWED_ORIGINS' => 'https://5b281790-6eb1-4ce2-b6dd-4d4a6f09ed25-00-sxr1l5d0txih.worf.replit.dev,https://art.augmenthumankind.com',

  // ================================
  // DEBUG ENDPOINTS
  // ================================
  // Enable /api/debug/db endpoint for troubleshooting on both platforms
  'ENABLE_DEBUG_ENDPOINTS' => '0',
];
