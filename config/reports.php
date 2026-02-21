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
    'offensive'      => 'Offensive or abusive language',
    'hate_speech'    => 'Hate speech or harassment',
    'spam'           => 'Spam or advertising',
    'misinformation' => 'False or misleading information',
    'threats'        => 'Threats or violence',
    'sexual_content' => 'Sexual or inappropriate content',
    'impersonation'  => 'Impersonation or fake identity',
    'privacy'        => 'Sharing personal or private information',
    'copyright'      => 'Copyright infringement',
    'other'          => 'Other (not listed)',
];