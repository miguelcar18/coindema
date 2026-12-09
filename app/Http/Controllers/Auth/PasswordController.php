<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

/**
 * Legacy password reset controller (Laravel 5.x).
 *
 * Password reset was not fully migrated as part of the Laravel 13 upgrade.
 * Implement using Laravel's current password reset features if needed.
 */
class PasswordController extends Controller
{
    public function getEmail()
    {
        abort(501, 'Password reset not migrated to Laravel 13.');
    }

    public function postEmail()
    {
        abort(501, 'Password reset not migrated to Laravel 13.');
    }

    public function getReset($token = null)
    {
        abort(501, 'Password reset not migrated to Laravel 13.');
    }

    public function postReset()
    {
        abort(501, 'Password reset not migrated to Laravel 13.');
    }
}
