<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Services\FonnteService;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('landing');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            // Redirect based on user role
            $user = Auth::user();
            if ($user->role === 'ortu') {
                return redirect()->intended('/dashboard-wali');
            } else {
                return redirect()->intended('/dashboard');
            }
        }

        return back()->withErrors(['email' => 'Kredensial tidak cocok.'])->onlyInput('email');
    }

    public function dashboard()
    {
        $userCount = \App\Models\User::count();
        $permissionTotal = \App\Models\PermissionRequest::count();
        $permissionPending = \App\Models\PermissionRequest::where('status','pending')->count();
        $santriCount = \App\Models\Santri::count();
        $suratCount = \App\Models\SuratRekomendasi::count();
        $hasilCount = \App\Models\HasilPemeriksaan::count();
        $lampiranCount = \App\Models\Lampiran::count();

        return view('dashboard', compact(
            'userCount','permissionTotal','permissionPending',
            'santriCount','suratCount','hasilCount','lampiranCount'
        ));
    }

    public function dashboardWali()
    {
        // Get santris associated with this parent
        $user = Auth::user();
        $santris = \App\Models\Santri::where('orangtua_id', $user->id)->get();
        
        // Get permission requests for this parent's santris
        $izinIds = \App\Models\IzinKesehatan::whereIn('santri_id', $santris->pluck('id'))->pluck('id');
        $permissionRequests = \App\Models\PermissionRequest::whereIn('izin_id', $izinIds)->get();
        
        $permissionPending = $permissionRequests->where('status', 'pending')->count();
        $permissionApproved = $permissionRequests->where('status', 'approved')->count();
        $permissionRejected = $permissionRequests->where('status', 'rejected')->count();

        return view('dashboard-wali', compact(
            'santris', 'permissionRequests', 'permissionPending', 
            'permissionApproved', 'permissionRejected'
        ));
    }

    public function healthService()
    {
        $santriCount = \App\Models\Santri::count();
        $suratCount = \App\Models\SuratRekomendasi::count();
        $hasilCount = \App\Models\HasilPemeriksaan::count();
        $lampiranCount = \App\Models\Lampiran::count();
        
        // For parents, only show letters related to their santris
        if (Auth::user()->role === 'ortu') {
            $userSantriIds = \App\Models\Santri::where('orangtua_id', Auth::id())->pluck('id');
            $izinIds = \App\Models\IzinKesehatan::whereIn('santri_id', $userSantriIds)->pluck('id');
            $letters = \App\Models\SuratRekomendasi::with('izin.santri')
                ->whereIn('izin_id', $izinIds)
                ->get();
        } else {
            $letters = \App\Models\SuratRekomendasi::with('izin.santri')->get();
        }
        
        // Add upload limit information for each letter (only for pengurus)
        if (Auth::user()->role === 'pengurus') {
            $letters = $letters->map(function ($letter) {
                $izinId = $letter->izin_id;
                $existingLampiran = \App\Models\Lampiran::where('izin_id', $izinId)
                    ->where('jenis_lampiran', 'dokumentasi_lain')
                    ->first();
                
                if ($existingLampiran) {
                    $letter->upload_count = $existingLampiran->upload_count;
                    $letter->remaining_uploads = $existingLampiran->getRemainingUploads();
                    $letter->can_upload = !$existingLampiran->isMaxUploadsReached();
                } else {
                    $letter->upload_count = 0;
                    $letter->remaining_uploads = 3;
                    $letter->can_upload = true;
                }
                
                return $letter;
            });
        }

        return view('health-service', compact(
            'santriCount', 'suratCount', 'hasilCount', 'lampiranCount', 'letters'
        ));
    }

    public function manajemenSantri()
    {
        // Only allow pengurus (admin) to access this page
        if (Auth::user()->role !== 'pengurus') {
            return redirect('/dashboard-wali')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }
        
        $santriCount = \App\Models\Santri::count();
        $maleCount = \App\Models\Santri::where('jenis_kelamin', 'L')->count();
        $femaleCount = \App\Models\Santri::where('jenis_kelamin', 'P')->count();
        $waliCount = \App\Models\User::where('role', 'ortu')->count();
        $santris = \App\Models\Santri::with('orangtua')->get();

        return view('manajemen-santri', compact(
            'santriCount', 'maleCount', 'femaleCount', 'waliCount', 'santris'
        ));
    }

    public function storeSantri(Request $request)
    {
        // Only allow pengurus (admin) to access this functionality
        if (Auth::user()->role !== 'pengurus') {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses untuk menambah santri.'], 403);
        }
        
        $request->validate([
            'nis' => 'required|unique:santris,nis',
            'nama' => 'required',
            'kelas' => 'required',
            'asrama' => 'nullable',
            'jenis_kelamin' => 'required|in:L,P',
            'orangtua_id' => 'nullable|exists:users,id',
        ]);
        
        $santri = \App\Models\Santri::create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'asrama' => $request->asrama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'orangtua_id' => $request->orangtua_id,
        ]);
        
        return redirect()->back()->with('success', 'Santri berhasil ditambahkan');
    }

    public function getSantri($id)
    {
        $santri = \App\Models\Santri::with('orangtua')->findOrFail($id);
        
        return response()->json(['success' => true, 'santri' => $santri]);
    }

    public function updateSantri(Request $request, $id)
    {
        $request->validate([
            'nis' => 'required|unique:santris,nis,' . $id,
            'nama' => 'required',
            'kelas' => 'required',
            'asrama' => 'nullable',
            'jenis_kelamin' => 'required|in:L,P',
            'orangtua_id' => 'nullable|exists:users,id',
        ]);
        
        $santri = \App\Models\Santri::findOrFail($id);
        $santri->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'asrama' => $request->asrama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'orangtua_id' => $request->orangtua_id,
        ]);
        
        return redirect()->back()->with('success', 'Santri berhasil diperbarui');
    }

    public function deleteSantri($id)
    {
        $santri = \App\Models\Santri::findOrFail($id);
        $santri->delete();
        
        return redirect()->back()->with('success', 'Santri berhasil dihapus');
    }

    public function storeUser(Request $request)
    {
        // Only allow pengurus (admin) to access this functionality
        if (Auth::user()->role !== 'pengurus') {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses untuk menambah user.'], 403);
        }
        
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable',
            'role' => 'required|in:pengurus,ortu',
            'password' => 'required|min:6|confirmed',
        ]);
        
        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'password' => bcrypt($request->password),
        ]);
        
        // Send WhatsApp notification to the new user
        if (!empty($user->phone)) {
            try {
                $fonnteService = new FonnteService();
                $formattedPhone = $fonnteService->formatPhoneNumber($user->phone);
                
                // Generate login URL (adjust based on your actual domain)
                $loginUrl = url('/login');
                
                $message = "🎉 *SELAMAT DATANG DI SIPKS*

";
                $message .= "Assalamu'alaikum Warahmatullahi Wabarakatuh

";
                $message .= "Yth. " . $user->name . "

";
                $message .= "Akun Anda telah berhasil dibuat di Sistem Informasi Pelayanan Kesehatan Santri (SIPKS).

";
                $message .= "📄 *Rincian Akun*:
";
                $message .= "📧 Email: " . $user->email . "
";
                $message .= "🔑 Password: " . $request->password . "
";
                $message .= "👤 Role: " . ($user->role === 'pengurus' ? 'Pengurus' : 'Orang Tua Wali') . "

";
                $message .= "🔗 *Link Login*: " . $loginUrl . "

";
                $message .= "Silakan login menggunakan email dan password di atas untuk mengakses sistem.

";
                $message .= "Terima kasih.
";
                $message .= "Pondok Pesantren As-Salaffiyah As-Syafiiyah";
                
                $notificationResult = $fonnteService->sendNotification($formattedPhone, $message);
                
                if ($notificationResult['success']) {
                    Log::info('WhatsApp notification sent for new user', [
                        'user_id' => $user->id,
                        'user_name' => $user->name,
                        'user_phone' => $formattedPhone
                    ]);
                } else {
                    Log::warning('Failed to send WhatsApp notification for new user', [
                        'user_id' => $user->id,
                        'user_name' => $user->name,
                        'user_phone' => $formattedPhone,
                        'error' => $notificationResult['error'] ?? 'Unknown error'
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Error sending WhatsApp notification for new user', [
                    'error' => $e->getMessage(),
                    'user_id' => $user->id,
                    'user_name' => $user->name
                ]);
                // Don't stop the process if notification fails
            }
        }
        
        return response()->json(['success' => true, 'message' => 'User berhasil ditambahkan']);
    }

    public function getUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        
        return response()->json(['success' => true, 'user' => $user]);
    }

    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable',
            'role' => 'required|in:pengurus,ortu',
            'password' => 'nullable|min:6|confirmed',
        ]);
        
        $user = \App\Models\User::findOrFail($id);
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
        ];
        
        if ($request->password) {
            $data['password'] = bcrypt($request->password);
        }
        
        $user->update($data);
        
        return response()->json(['success' => true, 'message' => 'User berhasil diperbarui']);
    }

    public function deleteUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->delete();
        
        return response()->json(['success' => true, 'message' => 'User berhasil dihapus']);
    }

    public function deleteAttachment($id)
    {
        // Only allow pengurus (admin) to delete attachments
        if (Auth::user()->role !== 'pengurus') {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses untuk menghapus dokumen.'], 403);
        }
        
        $lampiran = \App\Models\Lampiran::findOrFail($id);
        
        // Delete the file from storage
        if ($lampiran->file_lampiran && Storage::disk('public')->exists($lampiran->file_lampiran)) {
            Storage::disk('public')->delete($lampiran->file_lampiran);
        }
        
        // Delete the database record
        $lampiran->delete();
        
        return response()->json(['success' => true, 'message' => 'Dokumen berhasil dihapus']);
    }

    public function userManagement()
    {
        // Only allow pengurus (admin) to access this page
        if (Auth::user()->role !== 'pengurus') {
            return redirect('/dashboard-wali')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }
        
        $adminCount = \App\Models\User::where('role', 'pengurus')->count();
        $waliCount = \App\Models\User::where('role', 'ortu')->count();
        $totalCount = \App\Models\User::count();
        $users = \App\Models\User::all();

        return view('user-management', compact(
            'adminCount', 'waliCount', 'totalCount', 'users'
        ));
    }

    public function medicalExaminations()
    {
        $examinations = \App\Models\HasilPemeriksaan::count();
        $examinedStudents = \App\Models\Santri::count();

        return view('medical-examinations', compact(
            'examinations', 'examinedStudents'
        ));
    }

    public function recommendationLetters()
    {
        $letters = \App\Models\SuratRekomendasi::count();

        return view('recommendation-letters', compact(
            'letters'
        ));
    }

    public function healthAttachments(Request $request)
    {
        // For parents, only show attachments related to their santris
        if (Auth::user()->role === 'ortu') {
            $userSantriIds = \App\Models\Santri::where('orangtua_id', Auth::id())->pluck('id');
            $izinIds = \App\Models\IzinKesehatan::whereIn('santri_id', $userSantriIds)->pluck('id');
            
            // Filter by specific letter if requested
            if ($request->has('letter_id')) {
                $specificIzinId = \App\Models\SuratRekomendasi::find($request->letter_id)?->izin_id;
                if ($specificIzinId && in_array($specificIzinId, $izinIds->toArray())) {
                    $izinIds = [$specificIzinId];
                }
            }
            
            $attachments = \App\Models\Lampiran::whereIn('izin_id', $izinIds)->count();
            $documentedStudents = $userSantriIds->count();
            
            // Get the actual attachments for display
            $lampirans = \App\Models\Lampiran::with('izin.santri')
                ->whereIn('izin_id', $izinIds)
                ->get();
        } else {
            // For admins, filter by letter if requested
            if ($request->has('letter_id')) {
                $izinId = \App\Models\SuratRekomendasi::find($request->letter_id)?->izin_id;
                if ($izinId) {
                    $lampirans = \App\Models\Lampiran::with('izin.santri')
                        ->where('izin_id', $izinId)
                        ->get();
                    $attachments = $lampirans->count();
                } else {
                    $lampirans = collect();
                    $attachments = 0;
                }
            } else {
                $attachments = \App\Models\Lampiran::count();
                $lampirans = \App\Models\Lampiran::with('izin.santri')->get();
            }
            $documentedStudents = \App\Models\Santri::count();
        }

        return view('health-attachments', compact(
            'attachments', 'documentedStudents', 'lampirans'
        ));
    }

    public function healthCertificates()
    {
        $certificates = \App\Models\SuratRekomendasi::count();
        $santriCount = \App\Models\Santri::count();

        return redirect('/recommendation-letters');
    }

    public function storeRecommendationLetter(Request $request)
    {
        // Only allow pengurus (admin) to create recommendation letters
        if (Auth::user()->role !== 'pengurus') {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses untuk membuat surat rekomendasi.'], 403);
        }
        
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'nama_faskes' => 'required|string|max:100',
            'catatan' => 'nullable|string',
            'tanggal_surat' => 'nullable|date',
            'nomor_surat' => 'nullable|string|max:50',
        ]);
        
        // Create a new health permission request
        $izinKesehatan = \App\Models\IzinKesehatan::create([
            'santri_id' => $request->santri_id,
            'tanggal_izin' => $request->tanggal_surat ?: now(),
            'keluhan' => $request->catatan,
            'pengurus_id' => Auth::check() ? Auth::id() : null,
        ]);
        
        // Create the recommendation letter
        $letter = \App\Models\SuratRekomendasi::create([
            'izin_id' => $izinKesehatan->id,
            'nomor_surat' => $request->nomor_surat,
            'nama_faskes' => $request->nama_faskes,
            'tanggal_surat' => $request->tanggal_surat ?: now(),
            'catatan' => $request->catatan,
        ]);
        
        // Send WhatsApp notification to parent
        try {
            $santri = \App\Models\Santri::with('orangtua')->findOrFail($request->santri_id);
            $parent = $santri->orangtua;
            
            if ($parent && !empty($parent->phone)) {
                $fonnteService = new FonnteService();
                $formattedPhone = $fonnteService->formatPhoneNumber($parent->phone);
                $letterNumber = $request->nomor_surat ?: 'SK-' . date('Y') . '/' . str_pad($letter->id, 3, '0', STR_PAD_LEFT);
                
                $notificationResult = $fonnteService->sendRecommendationNotification(
                    $formattedPhone,
                    $santri->nama,
                    $request->nama_faskes,
                    $letterNumber
                );
                
                if ($notificationResult['success']) {
                    // Log successful notification
                    Log::info('WhatsApp notification sent for recommendation letter', [
                        'santri_id' => $santri->id,
                        'parent_phone' => $formattedPhone,
                        'letter_id' => $letter->id
                    ]);
                } else {
                    // Log failed notification but don't stop the process
                    Log::warning('Failed to send WhatsApp notification for recommendation letter', [
                        'santri_id' => $santri->id,
                        'parent_phone' => $formattedPhone,
                        'letter_id' => $letter->id,
                        'error' => $notificationResult['error'] ?? 'Unknown error'
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Log error but don't stop the main process
            Log::error('Error sending WhatsApp notification for recommendation letter', [
                'error' => $e->getMessage(),
                'santri_id' => $request->santri_id,
                'letter_id' => $letter->id
            ]);
        }
        
        return response()->json(['success' => true, 'message' => 'Surat rekomendasi berhasil dibuat']);
    }

    public function checkUploadLimit($letterId)
    {
        try {
            $letter = \App\Models\SuratRekomendasi::with('izin')->findOrFail($letterId);
            $izinId = $letter->izin_id;
            
            $existingLampiran = \App\Models\Lampiran::where('izin_id', $izinId)
                ->where('jenis_lampiran', 'dokumentasi_lain')
                ->first();
            
            if ($existingLampiran) {
                $currentUploads = $existingLampiran->upload_count;
                $remainingUploads = $existingLampiran->getRemainingUploads();
            } else {
                $currentUploads = 0;
                $remainingUploads = 3;
            }
            
            return response()->json([
                'success' => true,
                'current_uploads' => $currentUploads,
                'remaining_uploads' => $remainingUploads,
                'max_uploads' => 3
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error checking upload limit'
            ], 500);
        }
    }
    
    public function uploadResults(Request $request)
    {
        // Only allow pengurus (admin) to upload results
        if (Auth::user()->role !== 'pengurus') {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses untuk mengupload hasil pemeriksaan.'], 403);
        }
        
        $request->validate([
            'letter_id' => 'required|exists:surat_rekomendasis,id',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240', // 10MB max
            'keterangan' => 'nullable|string',
        ]);
        
        // Handle file upload - send directly via Fonnte API first
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $tempFilePath = $file->getRealPath(); // Get temporary file path
            
            // Send file via Fonnte API first (direct from temp file)
            // Check if this is an existing lampiran or new one
            $izinId = \App\Models\SuratRekomendasi::find($request->letter_id)->izin_id;
            $existingLampiran = \App\Models\Lampiran::where('izin_id', $izinId)
                ->where('jenis_lampiran', 'dokumentasi_lain')
                ->first();
            
            if ($existingLampiran) {
                // Check upload limit
                if ($existingLampiran->isMaxUploadsReached()) {
                    return response()->json(['success' => false, 'message' => 'Maksimal 3 kali upload dokumen untuk pemeriksaan ini.'], 400);
                }
                
                // Update existing lampiran with new file
                $existingLampiran->file_lampiran = 'hasil_pemeriksaan/' . $filename;
                $existingLampiran->keterangan = $request->keterangan;
                $existingLampiran->incrementUploadCount();
                $existingLampiran->save();
                
                $lampiran = $existingLampiran;
            } else {
                // Create new lampiran record
                $lampiran = \App\Models\Lampiran::create([
                    'izin_id' => $izinId,
                    'jenis_lampiran' => 'dokumentasi_lain',
                    'file_lampiran' => 'hasil_pemeriksaan/' . $filename,
                    'keterangan' => $request->keterangan,
                    'upload_count' => 1,
                    'last_uploaded_at' => now(),
                ]);
            }
            
            // Now store the file to our server after successful notification
            $path = $file->storeAs('hasil_pemeriksaan', $filename, 'public');
            
            // Send WhatsApp notification to parent with file attachment
            try {
                $letter = \App\Models\SuratRekomendasi::with('izin.santri.orangtua')->findOrFail($request->letter_id);
                $parent = $letter->izin->santri->orangtua;
                
                if ($parent && !empty($parent->phone)) {
                    $fonnteService = new FonnteService();
                    $formattedPhone = $fonnteService->formatPhoneNumber($parent->phone);
                    $examinationType = $request->keterangan ?: 'Hasil Pemeriksaan Kesehatan';
                    
                    // Use temporary file path for direct upload (as per Fonnte documentation)
                    $tempFilePath = $request->file('file')->getRealPath();
                    $originalFileName = $request->file('file')->getClientOriginalName();
                    
                    Log::info('Using temporary file for direct upload', [
                        'temp_file_path' => $tempFilePath,
                        'temp_file_exists' => file_exists($tempFilePath),
                        'original_filename' => $originalFileName,
                        'file_size' => filesize($tempFilePath)
                    ]);
                    
                    $notificationResult = $fonnteService->sendExaminationResultWithFile(
                        $formattedPhone,
                        $letter->izin->santri->nama,
                        $examinationType,
                        $originalFileName, // Use original filename
                        $tempFilePath // Use temporary file path
                    );
                    
                    if ($notificationResult['success']) {
                        // Log successful notification
                        Log::info('WhatsApp notification sent for examination result', [
                            'santri_id' => $letter->izin->santri->id,
                            'parent_phone' => $formattedPhone,
                            'file_name' => $filename
                        ]);
                    } else {
                        // Log failed notification but don't stop the process
                        Log::warning('Failed to send WhatsApp notification for examination result', [
                            'santri_id' => $letter->izin->santri->id,
                            'parent_phone' => $formattedPhone,
                            'file_name' => $filename,
                            'error' => $notificationResult['error'] ?? 'Unknown error'
                        ]);
                    }
                }
            } catch (\Exception $e) {
                // Log error but don't stop the main process
                Log::error('Error sending WhatsApp notification for examination result', [
                    'error' => $e->getMessage(),
                    'letter_id' => $request->letter_id,
                    'file_name' => $filename
                ]);
            }
            
            return response()->json(['success' => true, 'message' => 'Hasil pemeriksaan berhasil diupload']);
        }
        
        return response()->json(['success' => false, 'message' => 'File tidak ditemukan'], 400);
    }

    public function getLetter($id)
    {
        $letter = \App\Models\SuratRekomendasi::with('izin.santri', 'izin.pengurus')->findOrFail($id);
        
        // For parents, check if they have access to this letter (related to their santri)
        if (Auth::user()->role === 'ortu') {
            $userSantriIds = \App\Models\Santri::where('orangtua_id', Auth::id())->pluck('id');
            if (!in_array($letter->izin->santri_id, $userSantriIds->toArray())) {
                return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses ke surat ini.'], 403);
            }
        }
        
        $data = [
            'id' => $letter->id,
            'nomor_surat' => $letter->nomor_surat ?: 'SK-' . date('Y') . '/' . str_pad($letter->id, 3, '0', STR_PAD_LEFT),
            'nama_santri' => $letter->izin->santri->nama ?? '-',
            'faskes_tujuan' => $letter->nama_faskes ?? 'Faskes Tujuan',
            'tanggal' => $letter->tanggal_surat ? \Carbon\Carbon::parse($letter->tanggal_surat)->isoFormat('D MMMM Y') : now()->isoFormat('D MMMM Y'),
            'keluhan' => $letter->izin->keluhan ?? 'Perlu pemeriksaan kesehatan',
            'nama_pengurus' => $letter->izin->pengurus->name ?? Auth::user()->name ?? 'Pondok Pesantren As-Salaffiyah As-Syafiiyah',
            'alamat_faskes' => '', // Could be added to database
            'created_at' => $letter->created_at->format('d M Y')
        ];
        
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function downloadLetterPdf($id)
    {
        $letter = \App\Models\SuratRekomendasi::with('izin.santri', 'izin.pengurus')->findOrFail($id);
        
        // For parents, check if they have access to this letter (related to their santri)
        if (Auth::user()->role === 'ortu') {
            $userSantriIds = \App\Models\Santri::where('orangtua_id', Auth::id())->pluck('id');
            if (!in_array($letter->izin->santri_id, $userSantriIds->toArray())) {
                return redirect('/health-service')->with('error', 'Anda tidak memiliki akses ke surat ini.');
            }
        }
        
        // Generate filename
        $filename = 'Surat_Rekomendasi_' . str_replace('/', '_', $letter->nomor_surat ?: 'SK_' . $letter->id) . '.pdf';
        
        // Generate PDF using TCPDF
        $pdf = new \TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        // Set document information
        $pdf->SetCreator('Pondok Pesantren As-Salaffiyah As-Syafiiyah');
        $pdf->SetAuthor('Pondok Pesantren As-Salaffiyah As-Syafiiyah');
        $pdf->SetTitle('Surat Rekomendasi - ' . $letter->nomor_surat);
        $pdf->SetSubject('Surat Rekomendasi Kesehatan');
        
        // Set margins to allow more space for content
        $pdf->SetMargins(15, 20, 15); // Reduced margins
        $pdf->SetHeaderMargin(5);
        $pdf->SetFooterMargin(10);
        
        // Set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, 15); // Reduced footer margin
        
        // Set font with smallest line height
        $pdf->SetFont('times', '', 11); // Smaller font size
        $pdf->setCellHeightRatio(1.1); // Tightest line spacing
        
        // Add a page
        $pdf->AddPage();
        
        // Generate HTML content
        $html = view('letters.recommendation-pdf', compact('letter'))->render();
        
        // Write HTML content with single page optimization
        $pdf->writeHTML($html, true, false, true, false, '');
        
        // Close and output PDF document
        return $pdf->Output($filename, 'D');
    }

    public function downloadSchoolPermissionPdf($id)
    {
        $letter = \App\Models\SuratRekomendasi::with('izin.santri', 'izin.pengurus')->findOrFail($id);
        
        // For parents, check if they have access to this letter (related to their santri)
        if (Auth::user()->role === 'ortu') {
            $userSantriIds = \App\Models\Santri::where('orangtua_id', Auth::id())->pluck('id');
            if (!in_array($letter->izin->santri_id, $userSantriIds->toArray())) {
                return redirect('/health-service')->with('error', 'Anda tidak memiliki akses ke surat ini.');
            }
        }
        
        // Generate filename
        $filename = 'Surat_Izin_Sekolah_' . str_replace('/', '_', $letter->nomor_surat ?: 'IZIN_' . $letter->id) . '.pdf';
        
        // Generate PDF using TCPDF
        $pdf = new \TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        // Set document information
        $pdf->SetCreator('Pondok Pesantren As-Salaffiyah As-Syafiiyah');
        $pdf->SetAuthor('Pondok Pesantren As-Salaffiyah As-Syafiiyah');
        $pdf->SetTitle('Surat Izin Sekolah - ' . $letter->izin->santri->nama ?? 'Santri');
        $pdf->SetSubject('Surat Izin Tidak Masuk Sekolah');
        
        // Set margins to allow more space for content
        $pdf->SetMargins(15, 20, 15); // Reduced margins
        $pdf->SetHeaderMargin(5);
        $pdf->SetFooterMargin(10);
        
        // Set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, 15); // Reduced footer margin
        
        // Set font with smallest line height
        $pdf->SetFont('times', '', 11); // Smaller font size
        $pdf->setCellHeightRatio(1.1); // Tightest line spacing
        
        // Add a page
        $pdf->AddPage();
        
        // Generate HTML content
        $html = view('letters.school-permission-pdf', compact('letter'))->render();
        
        // Write HTML content with single page optimization
        $pdf->writeHTML($html, true, false, true, false, '');
        
        // Close and output PDF document
        return $pdf->Output($filename, 'D');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}