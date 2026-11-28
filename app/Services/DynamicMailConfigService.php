<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;

class DynamicMailConfigService
{
    public function apply(): void
    {
        $mailSettings = Setting::getGroup('mail');
        if (empty($mailSettings['mail_host'])) {
            return;
        }

        $mailer = $mailSettings['mail_mailer'] ?: 'smtp';
        $encryption = $mailSettings['mail_encryption'] ?: 'tls';
        $port = (int) ($mailSettings['mail_port'] ?: 587);

        Config::set('mail.default', $mailer);
        Config::set('mail.mailers.smtp.host', $mailSettings['mail_host']);
        Config::set('mail.mailers.smtp.port', $port);
        Config::set('mail.mailers.smtp.username', $mailSettings['mail_username'] ?? null);
        Config::set('mail.mailers.smtp.password', $mailSettings['mail_password'] ?? null);
        Config::set('mail.mailers.smtp.encryption', $encryption);

        $fromAddress = $mailSettings['mail_from_address'] ?? null;
        if (empty($fromAddress) && ! empty($mailSettings['mail_username']) && filter_var($mailSettings['mail_username'], FILTER_VALIDATE_EMAIL)) {
            $fromAddress = $mailSettings['mail_username'];
        }

        if (! empty($fromAddress)) {
            Config::set('mail.from.address', $fromAddress);
        }
        if (! empty($mailSettings['mail_from_name'])) {
            Config::set('mail.from.name', $mailSettings['mail_from_name']);
        }

        if (app()->bound('mail.manager')) {
            Mail::purge('smtp');
            Mail::purge('log');
            Mail::purge($mailer);
        }
    }
}
