<?php

/**
 * Comment reporting reasons configuration.
 *
 * This file defines the allowed moderation reasons
 * that users can select when reporting a comment.
 *
 * Key:
 * - Used internally (stored in database or referenced via config)
 *
 * Value:
 * - Human-readable label displayed to end users
 *
 * Usage example:
 *   config('reports.offensive');
 *
 * Notes:
 * - Keys should remain stable to avoid breaking persisted records.
 * - Labels can be localized if needed (e.g., using translation files).
 */

return [
    'offensive',      
    'hate_speech',    
    'spam',          
    'misinformation', 
    'threats',        
    'sexual_content', 
    'impersonation',  
    'privacy',        
    'copyright',      
    'other',          
];