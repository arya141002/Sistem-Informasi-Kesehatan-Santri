<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    protected $token;
    protected $deviceId;
    protected $sender;

    public function __construct()
    {
        $this->token = config('services.fonnte.token');
        $this->deviceId = config('services.fonnte.device_id');
        $this->sender = config('services.fonnte.sender');
    }

    /**
     * Send WhatsApp notification
     * 
     * @param string $target Phone number (with country code, e.g., 6281234567890)
     * @param string $message Message content
     * @param array $optionalData Optional data like files, buttons, etc.
     * @return array Response from Fonnte API
     */
    public function sendNotification($target, $message, $optionalData = [])
    {
        try {
            // Validate required configuration
            if (empty($this->token)) {
                throw new \Exception('Fonnte token is not configured');
            }

            if (empty($this->deviceId)) {
                throw new \Exception('Fonnte device ID is not configured');
            }

            // Prepare the request data
            $data = [
                'target' => $target,
                'message' => $message,
                'sender' => $this->sender,
                'device_id' => $this->deviceId,
            ];
            
            // Handle file attachments if provided
            if (!empty($optionalData)) {
                Log::info('Processing file attachment data', [
                    'has_file' => isset($optionalData['file']),
                    'has_filename' => isset($optionalData['filename']),
                    'has_url' => isset($optionalData['url']),
                    'has_base64' => isset($optionalData['base64'])
                ]);
                
                // Method 1: CURLFile attachment (Fonnte API recommended method)
                if (isset($optionalData['file']) && $optionalData['file'] instanceof \CURLFile) {
                    $data['file'] = $optionalData['file'];
                    if (isset($optionalData['filename'])) {
                        $data['filename'] = $optionalData['filename'];
                    }
                    
                    Log::info('Using CURLFile method for file attachment', [
                        'filename' => $optionalData['filename'] ?? 'N/A',
                        'file_path' => $optionalData['file']->getFilename(),
                        'mime_type' => $optionalData['file']->getMimeType()
                    ]);
                }
                
                // Method 2: Send file via URL (alternative method)
                elseif (isset($optionalData['url'])) {
                    $data['url'] = $optionalData['url'];
                    Log::info('Using URL method for file attachment', ['url' => $optionalData['url']]);
                }
                
                // Method 3: Fallback to base64 file attachment
                elseif (isset($optionalData['base64'])) {
                    $data['file'] = $optionalData['base64'];
                    if (isset($optionalData['filename'])) {
                        $data['filename'] = $optionalData['filename'];
                    }
                    if (isset($optionalData['mimetype'])) {
                        $data['mimetype'] = $optionalData['mimetype'];
                    }
                    Log::info('Using base64 file method for file attachment', [
                        'filename' => $optionalData['filename'] ?? 'N/A',
                        'mimetype' => $optionalData['mimetype'] ?? 'N/A',
                        'base64_length' => strlen($optionalData['base64'])
                    ]);
                }
            }

            // Make the API request
            // For file attachments, we need to use multipart form data
            if (isset($data['file']) && $data['file'] instanceof \CURLFile) {
                // Use raw cURL for proper file upload handling
                $curl = curl_init();
                
                curl_setopt_array($curl, [
                    CURLOPT_URL => 'https://api.fonnte.com/send',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 30,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => $data,
                    CURLOPT_HTTPHEADER => [
                        'Authorization: ' . $this->token
                    ],
                ]);
                
                $responseBody = curl_exec($curl);
                $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                $curlError = curl_error($curl);
                curl_close($curl);
                
                if ($curlError) {
                    throw new \Exception('cURL Error: ' . $curlError);
                }
                
                $response = json_decode($responseBody, true);
                $result = [
                    'success' => $httpCode === 200 && isset($response['status']) && $response['status'] === true,
                    'data' => $response,
                    'message' => $response['detail'] ?? $response['message'] ?? 'Notification sent successfully'
                ];
                
                Log::info('CURLFile API Response', [
                    'target' => $target,
                    'message' => $message,
                    'http_code' => $httpCode,
                    'response_body' => $responseBody,
                    'parsed_response' => $response
                ]);
                
            } else {
                // Regular form submission for non-file messages
                $response = Http::withHeaders([
                    'Authorization' => $this->token,
                ])->asForm()->post('https://api.fonnte.com/send', $data);
                
                $result = [
                    'success' => $response->successful() && isset($response->json()['status']) && $response->json()['status'],
                    'data' => $response->json(),
                    'message' => $response->json()['message'] ?? 'Notification sent successfully'
                ];
            }

            // Log the response for debugging
            Log::info('Fonnte API Response', [
                'target' => $target,
                'message' => $message,
                'data_sent' => $data,
                'response' => $result,
                'is_curl_response' => isset($httpCode) // Indicates if this was a CURL file upload
            ]);

            return $result;

        } catch (\Exception $e) {
            Log::error('Fonnte Notification Error', [
                'target' => $target,
                'message' => $message,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to send notification'
            ];
        }
    }

    /**
     * Send recommendation letter notification to parent
     * 
     * @param string $parentPhone Parent's phone number
     * @param string $santriName Santri's name
     * @param string $faskesName Healthcare facility name
     * @param string $letterNumber Letter number
     * @return array
     */
    public function sendRecommendationNotification($parentPhone, $santriName, $faskesName, $letterNumber)
    {
        $message = "📢 *SURAT REKOMENDASI KESEHATAN*\n\n";
        $message .= "Assalamu'alaikum Warahmatullahi Wabarakatuh\n\n";
        $message .= "Yth. Bapak/Ibu Wali Santri\n";
        $message .= "Ananda: *{$santriName}*\n\n";
        $message .= "📍 Kami informasikan bahwa surat rekomendasi kesehatan untuk ananda telah berhasil dibuat.\n\n";
        $message .= "📄 *Nomor Surat*: {$letterNumber}\n";
        $message .= "🏥 *Faskes Tujuan*: {$faskesName}\n\n";
        $message .= "Silakan cek detail surat melalui sistem SIPKS atau hubungi admin pondok untuk informasi lebih lanjut.\n\n";
        $message .= "Terima kasih.\n";
        $message .= "Pondok Pesantren Al-Munawwarah";

        return $this->sendNotification($parentPhone, $message);
    }

    /**
     * Send examination result notification to parent
     * 
     * @param string $parentPhone Parent's phone number
     * @param string $santriName Santri's name
     * @param string $examinationType Type of examination
     * @param string $fileName Uploaded file name
     * @return array
     */
    public function sendExaminationResultNotification($parentPhone, $santriName, $examinationType, $fileName)
    {
        $message = "📋 *HASIL PEMERIKSAAN KESEHATAN*\n\n";
        $message .= "Assalamu'alaikum Warahmatullahi Wabarakatuh\n\n";
        $message .= "Yth. Bapak/Ibu Wali Santri\n";
        $message .= "Ananda: *{$santriName}*\n\n";
        $message .= "📍 Kami informasikan bahwa hasil pemeriksaan kesehatan untuk ananda telah tersedia.\n\n";
        $message .= "🔍 *Jenis Pemeriksaan*: {$examinationType}\n";
        $message .= "📄 *Dokumen*: {$fileName}\n\n";
        $message .= "Silakan cek dan unduh hasil pemeriksaan melalui sistem SIPKS atau hubungi admin pondok untuk informasi lebih lanjut.\n\n";
        $message .= "Terima kasih.\n";
        $message .= "Pondok Pesantren Al-Munawwarah";

        return $this->sendNotification($parentPhone, $message);
    }

    /**
     * Send examination result notification with file attachment to parent
     * 
     * @param string $parentPhone Parent's phone number
     * @param string $santriName Santri's name
     * @param string $examinationType Type of examination
     * @param string $fileName Uploaded file name
     * @param string $filePath Full path to the file
     * @return array
     */
    public function sendExaminationResultWithFile($parentPhone, $santriName, $examinationType, $fileName, $filePath)
    {
        $message = "📋 *HASIL PEMERIKSAAN KESEHATAN*\n\n";
        $message .= "Assalamu'alaikum Warahmatullahi Wabarakatuh\n\n";
        $message .= "Yth. Bapak/Ibu Wali Santri\n";
        $message .= "Ananda: *{$santriName}*\n\n";
        $message .= "📍 Kami informasikan bahwa hasil pemeriksaan kesehatan untuk ananda telah tersedia.\n\n";
        $message .= "🔍 *Jenis Pemeriksaan*: {$examinationType}\n";
        $message .= "📄 *Dokumen*: {$fileName}\n\n";
        $message .= "Dokumen hasil pemeriksaan telah dilampirkan dalam pesan ini.\n\n";
        $message .= "Terima kasih.\n";
        $message .= "Pondok Pesantren Al-Munawwarah";

        // Prepare file attachment data using CURLFile (Fonnte API requirement)
        $fileData = [];
        
        // Log file path for debugging
        Log::info('File attachment attempt', [
            'file_path' => $filePath,
            'file_exists' => file_exists($filePath),
            'file_size' => file_exists($filePath) ? filesize($filePath) : 'N/A',
            'parent_phone' => $parentPhone
        ]);
        
        if (file_exists($filePath)) {
            try {
                // Use CURLFile for proper file attachment (as per Fonnte documentation)
                // For temporary files, we need to be careful about file existence
                if (!file_exists($filePath)) {
                    Log::error('Temporary file does not exist', ['file_path' => $filePath]);
                    throw new \Exception('Temporary file not found: ' . $filePath);
                }
                
                $mimeType = mime_content_type($filePath);
                $fileData['file'] = new \CURLFile($filePath, $mimeType, $fileName);
                $fileData['filename'] = $fileName;
                
                Log::info('File processed successfully for CURLFile', [
                    'file_name' => $fileName,
                    'file_path' => $filePath,
                    'file_size' => filesize($filePath),
                    'mimetype' => $mimeType,
                    'is_temporary' => true,
                    'curlfile_info' => [
                        'filename' => $fileData['file']->getFilename(),
                        'mimetype' => $fileData['file']->getMimeType(),
                        'postname' => $fileData['file']->getPostFilename()
                    ]
                ]);
                
            } catch (\Exception $e) {
                Log::error('Error processing file attachment with CURLFile', [
                    'error' => $e->getMessage(),
                    'file_path' => $filePath
                ]);
                throw $e; // Re-throw to handle in calling function
            }
        } else {
            Log::warning('File does not exist', ['file_path' => $filePath]);
        }

        return $this->sendNotification($parentPhone, $message, $fileData);
    }

    /**
     * Validate phone number format
     * 
     * @param string $phone Phone number
     * @return string Formatted phone number
     */
    public function formatPhoneNumber($phone)
    {
        // Remove any non-digit characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // If it starts with 0, replace with 62 (Indonesian country code)
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }
        
        // If it doesn't start with 62, add it
        if (substr($phone, 0, 2) !== '62') {
            $phone = '62' . $phone;
        }
        
        return $phone;
    }
}