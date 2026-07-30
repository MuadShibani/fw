<?php
// Wathba Spam Cleanup Script
// Run this via: php artisan tinker < cleanup-spam.php

echo "Starting spam cleanup...\n";

// Count spam messages
$spamCount = \App\Models\Message::where('email', 'like', '%@hotmail.com')
    ->orWhere('email', 'like', '%@gmail.com')
    ->orWhere('email', 'like', '%@seznam.cz')
    ->orWhere('name', 'like', '%HarrydefQE%')
    ->count();

echo "Found $spamCount spam messages.\n";

if ($spamCount > 0) {
    // Delete them
    \App\Models\Message::where('email', 'like', '%@hotmail.com')
        ->orWhere('email', 'like', '%@gmail.com')
        ->orWhere('email', 'like', '%@seznam.cz')
        ->orWhere('name', 'like', '%HarrydefQE%')
        ->delete();
        
    echo "Successfully deleted $spamCount spam messages.\n";
} else {
    echo "No spam messages found.\n";
}

echo "Done.\n";
