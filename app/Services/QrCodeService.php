<?php

namespace App\Services;

use App\Models\Subscriber;
use App\Models\Staff;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class QrCodeService
{
    /**
     * Generate QR code for subscriber.
     */
    public function generateSubscriberQrCode(Subscriber $subscriber): string
    {
        $qrData = [
            'type' => 'member',
            'id' => $subscriber->member_id,
            'name' => $subscriber->name,
            'email' => $subscriber->email,
            'phone' => $subscriber->phone,
            'membership_status' => $subscriber->account_status,
            'generated_at' => now()->toISOString(),
            'expires_at' => $subscriber->membership_expires_at?->toISOString(),
        ];

        return $this->generateQrCode($qrData, 'subscriber');
    }

    /**
     * Generate QR code for staff.
     */
    public function generateStaffQrCode(Staff $staff): string
    {
        $qrData = [
            'type' => 'staff',
            'id' => $staff->employee_id,
            'name' => $staff->name,
            'email' => $staff->email,
            'phone' => $staff->phone,
            'employment_status' => $staff->employment_status,
            'generated_at' => now()->toISOString(),
        ];

        return $this->generateQrCode($qrData, 'staff');
    }

    /**
     * Generate QR code image and save to storage.
     */
    private function generateQrCode(array $data, string $type): string
    {
        $qrData = json_encode($data);
        $filename = "{$type}-qr-" . Str::random(10) . '.png';
        
        // Generate QR code
        $qrCode = QrCode::format('png')
            ->size(300)
            ->margin(2)
            ->generate($qrData);

        // Save to storage
        $path = "qr-codes/{$filename}";
        Storage::disk('public')->put($path, $qrCode);

        return $path;
    }

    /**
     * Generate barcode for subscriber.
     */
    public function generateSubscriberBarcode(Subscriber $subscriber): string
    {
        $barcodeData = $subscriber->member_id;
        $filename = "subscriber-barcode-" . Str::random(10) . '.png';
        
        // Generate barcode (using simple approach for now)
        $barcode = $this->generateBarcodeImage($barcodeData);
        
        // Save to storage
        $path = "barcodes/{$filename}";
        Storage::disk('public')->put($path, $barcode);

        return $path;
    }

    /**
     * Generate barcode image (simplified).
     */
    private function generateBarcodeImage(string $data): string
    {
        // This is a simplified barcode generator
        // In production, use a proper barcode library like picqer/php-barcode-generator
        
        $width = 300;
        $height = 100;
        $image = imagecreatetruecolor($width, $height);
        
        // White background
        $white = imagecolorallocate($image, 255, 255, 255);
        imagefill($image, 0, 0, $white);
        
        // Black bars (simplified representation)
        $black = imagecolorallocate($image, 0, 0, 0);
        
        // Generate simple barcode pattern
        $barWidth = 3;
        $barHeight = 80;
        $x = 10;
        
        for ($i = 0; $i < strlen($data); $i++) {
            $char = ord($data[$i]);
            for ($j = 0; $j < 8; $j++) {
                if (($char >> $j) & 1) {
                    imagefilledrectangle($image, $x, 10, $x + $barWidth, 10 + $barHeight, $black);
                }
                $x += $barWidth;
            }
        }
        
        // Add text below barcode
        $textColor = imagecolorallocate($image, 0, 0, 0);
        $font = 5; // Built-in font
        $textWidth = imagefontwidth($font, $data);
        $textX = ($width - $textWidth) / 2;
        imagestring($image, $font, $textX, 90, $data, $textColor);
        
        // Capture output
        ob_start();
        imagepng($image);
        $barcode = ob_get_contents();
        ob_end_clean();
        
        imagedestroy($image);
        
        return $barcode;
    }

    /**
     * Generate ID card for subscriber.
     */
    public function generateSubscriberIdCard(Subscriber $subscriber): string
    {
        $filename = "id-card-" . $subscriber->member_id . ".pdf";
        $path = "id-cards/{$filename}";
        
        // Generate PDF ID card
        $pdf = $this->createIdCardPdf($subscriber);
        
        // Save to storage
        Storage::disk('public')->put($path, $pdf->output());
        
        return $path;
    }

    /**
     * Create ID card PDF.
     */
    private function createIdCardPdf(Subscriber $subscriber)
    {
        $pdf = new \TCPDF();
        $pdf->AddPage();
        
        // Card dimensions (credit card size)
        $cardWidth = 85.6; // mm
        $cardHeight = 53.98; // mm
        
        // Set background
        $pdf->SetFillColor(240, 240, 240);
        $pdf->Rect(10, 10, $cardWidth, $cardHeight, 'F');
        
        // Add gym logo (if exists)
        $logoPath = public_path('images/logo.png');
        if (file_exists($logoPath)) {
            $pdf->Image($logoPath, 15, 15, 20, 20, 'PNG');
        }
        
        // Add member information
        $pdf->SetFont('helvetica', '', 10);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(40, 20);
        $pdf->Cell(50, 5, 'ZEUS GYM', 0, 1);
        
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->SetXY(40, 25);
        $pdf->Cell(50, 5, 'MEMBER ID: ' . $subscriber->member_id, 0, 1);
        
        $pdf->SetFont('helvetica', '', 8);
        $pdf->SetXY(40, 30);
        $pdf->Cell(50, 5, 'Name: ' . $subscriber->name, 0, 1);
        
        $pdf->SetXY(40, 35);
        $pdf->Cell(50, 5, 'Email: ' . $subscriber->email, 0, 1);
        
        $pdf->SetXY(40, 40);
        $pdf->Cell(50, 5, 'Phone: ' . $subscriber->phone, 0, 1);
        
        // Add QR code
        $qrPath = $this->generateSubscriberQrCode($subscriber);
        $qrFullPath = Storage::disk('public')->path($qrPath);
        if (file_exists($qrFullPath)) {
            $pdf->Image($qrFullPath, 15, 45, 20, 20, 'PNG');
        }
        
        // Add expiry date
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->SetTextColor(255, 0, 0);
        if ($subscriber->membership_expires_at) {
            $pdf->SetXY(40, 50);
            $pdf->Cell(50, 5, 'Expires: ' . $subscriber->membership_expires_at->format('Y-m-d'), 0, 1);
        }
        
        return $pdf;
    }

    /**
     * Validate QR code data.
     */
    public function validateQrCode(string $qrData): array
    {
        try {
            $data = json_decode($qrData, true);
            
            if (!$data || !isset($data['type'])) {
                return ['valid' => false, 'message' => 'Invalid QR code format'];
            }
            
            if ($data['type'] === 'member') {
                return $this->validateSubscriberQrCode($data);
            } elseif ($data['type'] === 'staff') {
                return $this->validateStaffQrCode($data);
            }
            
            return ['valid' => false, 'message' => 'Unknown QR code type'];
            
        } catch (\Exception $e) {
            return ['valid' => false, 'message' => 'QR code parsing failed'];
        }
    }

    /**
     * Validate subscriber QR code.
     */
    private function validateSubscriberQrCode(array $data): array
    {
        $subscriber = Subscriber::where('member_id', $data['id'])->first();
        
        if (!$subscriber) {
            return ['valid' => false, 'message' => 'Member not found'];
        }
        
        if ($subscriber->account_status !== 'active') {
            return ['valid' => false, 'message' => 'Member account is not active'];
        }
        
        if ($subscriber->isMembershipExpired()) {
            return ['valid' => false, 'message' => 'Membership has expired'];
        }
        
        if (!$subscriber->canAttend()) {
            return ['valid' => false, 'message' => 'No remaining sessions or inactive subscription'];
        }
        
        return [
            'valid' => true,
            'type' => 'subscriber',
            'data' => $subscriber,
            'message' => 'Valid member QR code'
        ];
    }

    /**
     * Validate staff QR code.
     */
    private function validateStaffQrCode(array $data): array
    {
        $staff = Staff::where('employee_id', $data['id'])->first();
        
        if (!$staff) {
            return ['valid' => false, 'message' => 'Staff member not found'];
        }
        
        if ($staff->employment_status !== 'active') {
            return ['valid' => false, 'message' => 'Staff member is not active'];
        }
        
        return [
            'valid' => true,
            'type' => 'staff',
            'data' => $staff,
            'message' => 'Valid staff QR code'
        ];
    }

    /**
     * Regenerate QR code for user.
     */
    public function regenerateQrCode($user): string
    {
        if ($user->isSubscriber()) {
            $subscriber = $user->getSubscriberProfile();
            return $this->generateSubscriberQrCode($subscriber);
        } elseif ($user->isStaff()) {
            $staff = $user->getStaffProfile();
            return $this->generateStaffQrCode($staff);
        }
        
        throw new \InvalidArgumentException('User must be subscriber or staff to generate QR code');
    }

    /**
     * Get QR code statistics.
     */
    public function getQrCodeStats(): array
    {
        return [
            'total_subscribers_with_qr' => Subscriber::whereNotNull('qr_code')->count(),
            'total_staff_with_qr' => Staff::whereNotNull('qr_code')->count(),
            'qr_codes_generated_today' => Subscriber::whereDate('updated_at', today())
                ->orWhereHas('staff', function ($q) {
                    $q->whereDate('updated_at', today());
                })
                ->count(),
        ];
    }

    /**
     * Clean up old QR codes.
     */
    public function cleanupOldQrCodes(int $daysOld = 30): int
    {
        $cutoffDate = now()->subDays($daysOld);
        $deletedCount = 0;
        
        // Clean up old QR codes from storage
        $qrFiles = Storage::disk('public')->files('qr-codes');
        foreach ($qrFiles as $file) {
            $filePath = Storage::disk('public')->path($file);
            if (filemtime($filePath) < $cutoffDate->timestamp) {
                Storage::disk('public')->delete($file);
                $deletedCount++;
            }
        }
        
        return $deletedCount;
    }
}
