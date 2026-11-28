<?php

namespace App\Services;

use App\Models\Registration;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrTicketService
{
    public function generateSignedToken(Registration $registration): array
    {
        $rawRandom = Str::random(32);
        $payload = "{$registration->id}.{$registration->event_id}.{$rawRandom}";
        $signature = hash_hmac('sha256', $payload, $this->signingSecret());
        $signedToken = "{$payload}.{$signature}";

        return [
            'signed_token' => $signedToken,
            'qr_token_hash' => hash('sha256', $signedToken),
        ];
    }

    public function extractToken(string $rawInput): string
    {
        $trimmed = trim($rawInput);
        if (str_contains($trimmed, '/check-in/')) {
            $parts = explode('/check-in/', $trimmed);
            $trimmed = strtok(end($parts), '?#') ?: $trimmed;
        }

        return trim($trimmed);
    }

    public function verifySignedToken(string $rawInput): ?array
    {
        $signedToken = $this->extractToken($rawInput);
        $parts = explode('.', $signedToken);
        if (count($parts) !== 4) {
            return null;
        }

        [$registrationId, $eventId, $rawRandom, $providedSig] = $parts;
        if (! ctype_digit($registrationId) || ! ctype_digit($eventId) || $rawRandom === '' || $providedSig === '') {
            return null;
        }

        $payload = "{$registrationId}.{$eventId}.{$rawRandom}";
        $expectedSig = hash_hmac('sha256', $payload, $this->signingSecret());

        if (! hash_equals($expectedSig, $providedSig)) {
            return null;
        }

        return [
            'signed_token' => $signedToken,
            'qr_token_hash' => hash('sha256', $signedToken),
            'registration_id' => (int) $registrationId,
            'event_id' => (int) $eventId,
        ];
    }

    public function generateQrSvgContent(Registration $registration): string
    {
        $scanValue = $this->qrPayloadUrl($registration);

        return (string) QrCode::format('svg')
            ->size(280)
            ->margin(1)
            ->errorCorrection('H')
            ->generate($scanValue);
    }

    /**
     * Generate a crisp PNG QR code binary using BaconQrCode + PHP GD (zero Imagick dependency).
     * Works natively inside Gmail/Outlook/Apple Mail CID inline attachments and DomPDF.
     */
    public function generateQrPngBinary(Registration $registration, int $targetSize = 320): string
    {
        if (! $registration->signed_token) {
            $tokens = $this->generateSignedToken($registration);
            $registration->forceFill($tokens)->save();
        }

        $scanValue = $this->qrPayloadUrl($registration);
        $qrCode = Encoder::encode($scanValue, ErrorCorrectionLevel::H(), 'UTF-8');
        $matrix = $qrCode->getMatrix();
        $matrixWidth = $matrix->getWidth();
        $matrixHeight = $matrix->getHeight();

        $quietZone = 2;
        $totalModules = $matrixWidth + ($quietZone * 2);
        $scale = max(4, (int) floor($targetSize / $totalModules));
        $imgWidth = $totalModules * $scale;
        $imgHeight = ($matrixHeight + ($quietZone * 2)) * $scale;

        $image = imagecreatetruecolor($imgWidth, $imgHeight);
        $white = imagecolorallocate($image, 255, 255, 255);
        $dark = imagecolorallocate($image, 15, 23, 42);
        imagefilledrectangle($image, 0, 0, $imgWidth, $imgHeight, $white);

        for ($y = 0; $y < $matrixHeight; $y++) {
            for ($x = 0; $x < $matrixWidth; $x++) {
                if ($matrix->get($x, $y) === 1) {
                    $px = ($x + $quietZone) * $scale;
                    $py = ($y + $quietZone) * $scale;
                    imagefilledrectangle($image, $px, $py, $px + $scale - 1, $py + $scale - 1, $dark);
                }
            }
        }

        ob_start();
        imagepng($image, null, 6);
        $pngBinary = (string) ob_get_clean();
        imagedestroy($image);

        return $pngBinary;
    }

    public function qrPayloadUrl(Registration $registration): string
    {
        return route('public.checkin.token', ['token' => $registration->signed_token]);
    }

    public function ensureQrImageStored(Registration $registration): string
    {
        if (! $registration->signed_token) {
            $tokens = $this->generateSignedToken($registration);
            $registration->forceFill($tokens)->save();
        }

        $relativePath = "qrcodes/org_{$registration->organization_id}/{$registration->reference_code}.png";
        $png = $this->generateQrPngBinary($registration);

        Storage::disk('public')->put($relativePath, $png);

        if ($registration->qr_image_path !== $relativePath) {
            $registration->forceFill(['qr_image_path' => $relativePath])->save();
        }

        return $relativePath;
    }

    public function getQrDataUri(Registration $registration): string
    {
        $png = $this->generateQrPngBinary($registration);

        return 'data:image/png;base64,'.base64_encode($png);
    }

    public function buildPdfTicket(Registration $registration)
    {
        $registration->loadMissing(['event', 'organization']);
        $qrDataUri = $this->getQrDataUri($registration);

        return Pdf::loadView('emails.pdf-ticket', [
            'registration' => $registration,
            'event' => $registration->event,
            'organization' => $registration->organization,
            'qrDataUri' => $qrDataUri,
        ])->setPaper('a4', 'portrait');
    }

    private function signingSecret(): string
    {
        return (string) config('app.key');
    }
}
