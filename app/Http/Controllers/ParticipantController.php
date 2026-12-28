<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Participant;
use App\Models\StudyProgram;
use App\Models\Faculty;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RyanChandler\LaravelCloudflareTurnstile\Rules\Turnstile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ParticipantController extends Controller
{
    public function showRegistrationForm(Request $request)
    {
        // Remember schedule choice if participant clicked a schedule on the landing page
        if ($request->filled('schedule_id')) {
            session(['intended_schedule_id' => $request->query('schedule_id')]);
        }

        // Get all faculties and study programs for dropdowns
        $faculties = \App\Models\Faculty::all();
        $studyPrograms = \App\Models\StudyProgram::with('faculty')->get();

        return view('participant.register', compact('faculties', 'studyPrograms'));
    }

    public function register(Request $request)
    {
        $participantType = $request->input('participant_type', Participant::TYPE_STUDENT);
        $isGeneral = $participantType === Participant::TYPE_GENERAL;

        $rules = [
            'participant_type' => 'required|in:mahasiswa,umum',
            'cf-turnstile-response' => ['required', 'turnstile'],
            'nim' => [
                'required',
                'string',
                'min:5',
                'max:30',
                function ($attribute, $value, $fail) use ($isGeneral) {
                    $clean = strtoupper(preg_replace('/\s+/', '', (string) $value));

                    if ($isGeneral) {
                        if (!preg_match('/^[A-Z0-9]{5,30}$/', $clean)) {
                            $fail('NIK / No. Identitas hanya boleh berisi huruf dan angka (5–30 karakter).');
                        }
                        return;
                    }

                    // Strict smart validation for Mahasiswa UHO NIM
                    if (!preg_match('/^[A-Z0-9]+$/', $clean)) {
                        $fail('NIM Mahasiswa UHO hanya boleh berisi huruf dan angka tanpa spasi atau simbol.');
                        return;
                    }

                    if (ctype_digit($clean)) {
                        $fail('NIM Mahasiswa UHO harus diawali huruf kode fakultas (contoh: B1B122001), bukan NIK atau nomor HP.');
                        return;
                    }

                    $len = strlen($clean);
                    if ($len < 9 || $len > 10) {
                        $fail('Panjang NIM Mahasiswa UHO umumnya 9 karakter (atau 10 karakter untuk program khusus/S3). Mohon periksa kembali NIM Anda.');
                        return;
                    }

                    if (!str_starts_with($clean, 'HA1A1') && !ctype_digit($clean[1])) {
                        $fail('Karakter kedua NIM harus berupa angka jenjang (misalnya 1, 2, atau 3), bukan huruf I atau O.');
                        return;
                    }

                    $lastFive = substr($clean, -5);
                    if (!ctype_digit($lastFive)) {
                        $fail('5 karakter terakhir NIM harus berupa angka (0–9), bukan huruf O atau I.');
                        return;
                    }

                    if (!preg_match('/^(?:[A-Z][0-9][A-Z0-9][0-9A-Z]\d{5}|[A-Z][0-9][A-Z0-9]{3}\d{5}|HA1A1\d{5})$/', $clean)) {
                        $fail('Format NIM Mahasiswa UHO tidak sesuai. Contoh yang benar: B1B122001, F1A222032, atau G2M124016.');
                    }
                },
            ],
            'name' => 'required|string|max:255|regex:/^[A-Za-z\s\.\,\'\-]+$/',
            'gender' => 'required|in:male,female',
            'birth_place' => 'required|string|max:255|regex:/^[A-Za-z\s\.\-]+$/',
            'birth_date' => 'required|date',
            'email' => 'required|email|max:255|regex:/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/',
            'phone' => 'required|string|max:255|regex:/^08\d{8,}$/',
            'photo' => [
                'required_without:photo_front_data',
                'nullable',
                'file',
                'max:1024',
                function ($attribute, $value, $fail) {
                    $this->validateImageUpload($value, 'Pas foto tampak depan', $fail);
                },
            ],
            'photo_front_data' => [
                'required_without:photo',
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    $this->validateBase64Selfie($value, 'Pas foto tampak depan', $fail);
                },
            ],
            'photo_left' => [
                'required_without:photo_left_data',
                'nullable',
                'file',
                'max:1024',
                function ($attribute, $value, $fail) {
                    $this->validateImageUpload($value, 'Pas foto tampak samping kiri', $fail);
                },
            ],
            'photo_left_data' => [
                'required_without:photo_left',
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    $this->validateBase64Selfie($value, 'Pas foto tampak samping kiri', $fail);
                },
            ],
            'photo_right' => [
                'required_without:photo_right_data',
                'nullable',
                'file',
                'max:1024',
                function ($attribute, $value, $fail) {
                    $this->validateImageUpload($value, 'Pas foto tampak samping kanan', $fail);
                },
            ],
            'photo_right_data' => [
                'required_without:photo_right',
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    $this->validateBase64Selfie($value, 'Pas foto tampak samping kanan', $fail);
                },
            ],
            'ktp' => [
                'required',
                'file',
                'max:1024', // 1MB max
                function ($attribute, $value, $fail) {
                    $fileSizeKB = $value->getSize() / 1024;
                    if ($fileSizeKB > 1024) {
                        $fail('Ukuran file KTP melebihi kapasitas maksimal (1MB).');
                        return;
                    }

                    $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png'];
                    $mimeType = $value->getMimeType();
                    $extension = strtolower($value->getClientOriginalExtension());

                    if (!in_array($mimeType, $allowedMimes) && !in_array($extension, ['jpg', 'jpeg', 'png'])) {
                        $fail('Kesalahan jenis file yang di-upload. KTP hanya boleh JPG atau PNG.');
                        return;
                    }

                    $imageInfo = @getimagesize($value->getRealPath());
                    if (!$imageInfo) {
                        $fail('Kesalahan jenis file yang di-upload. File KTP harus berupa gambar yang valid (JPG atau PNG).');
                    }
                },
            ],
            'password' => [
                'required',
                'string',
                'min:12',  // SECURITY: Increased from 8 to 12
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/',
            ],
        ];

        if ($isGeneral) {
            $rules['institution'] = 'nullable|string|max:255';
            $rules['test_purpose'] = 'required|string|max:255';
            $rules['test_purpose_other'] = 'required_if:test_purpose,Lainnya|nullable|string|max:255';
        } else {
            $rules['nim_confirmation'] = [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($request) {
                    $nimClean = strtoupper(preg_replace('/\s+/', '', (string) $request->input('nim', '')));
                    $confClean = strtoupper(preg_replace('/\s+/', '', (string) $value));
                    if ($nimClean !== $confClean) {
                        $fail('Konfirmasi NIM tidak sama dengan NIM yang Anda masukkan. Mohon periksa kembali.');
                    }
                },
            ];
            $rules['faculty_id'] = 'required|exists:faculties,id';
            $rules['study_program_id'] = 'required|exists:study_programs,id';
        }

        $idLabel = $isGeneral ? 'NIK / No. Identitas' : 'NIM';

        $validator = Validator::make($request->all(), $rules, [
            'participant_type.required' => 'Jenis peserta wajib dipilih.',
            'participant_type.in' => 'Jenis peserta tidak valid.',
            'nim.required' => $idLabel . ' wajib diisi.',
            'nim.min' => $idLabel . ' minimal 5 karakter.',
            'nim_confirmation.required' => 'Konfirmasi NIM wajib diisi untuk memastikan tidak ada salah ketik.',
            'faculty_id.required' => 'Fakultas wajib dipilih untuk peserta mahasiswa.',
            'study_program_id.required' => 'Program studi wajib dipilih untuk peserta mahasiswa.',
            'test_purpose.required' => 'Keperluan tes wajib dipilih untuk peserta umum.',
            'test_purpose_other.required_if' => 'Silakan tuliskan keperluan tes Anda jika memilih Lainnya.',
            'email.regex' => 'Format email tidak valid.',
            'phone.regex' => 'Format nomor WhatsApp tidak valid. Gunakan format: 081234567890',
            'username.regex' => 'Username hanya boleh berisi huruf kecil, angka, dan underscore (tanpa spasi atau titik).',
            'username.required' => 'Username tidak boleh kosong.',
            'username.unique' => 'Username sudah digunakan oleh pendaftar lain. Silakan pilih username yang lain.',
            'password.required' => 'Password tidak boleh kosong.',
            'password.min' => 'Password minimal harus 12 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan karakter khusus (@$!%*?&).',
            'name.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, koma, tanda petik tunggal, dan tanda hubung.',
            'birth_place.regex' => 'Tempat lahir hanya boleh berisi huruf, spasi, titik, dan tanda hubung.',
            'photo.required_without' => 'Foto selfie tampak muka depan wajib diambil melalui kamera.',
            'photo_front_data.required_without' => 'Foto selfie tampak muka depan wajib diambil melalui kamera.',
            'photo.max' => 'Ukuran file foto tampak depan maksimal 1MB.',
            'photo.file' => 'Foto tampak depan harus berupa file gambar.',
            'photo_left.required_without' => 'Foto selfie tampak samping kiri wajib diambil melalui kamera.',
            'photo_left_data.required_without' => 'Foto selfie tampak samping kiri wajib diambil melalui kamera.',
            'photo_left.max' => 'Ukuran file foto tampak samping kiri maksimal 1MB.',
            'photo_right.required_without' => 'Foto selfie tampak samping kanan wajib diambil melalui kamera.',
            'photo_right_data.required_without' => 'Foto selfie tampak samping kanan wajib diambil melalui kamera.',
            'photo_right.max' => 'Ukuran file foto tampak samping kanan maksimal 1MB.',
            'ktp.required' => 'KTP wajib diunggah.',
            'ktp.max' => 'Ukuran file KTP maksimal 1MB.',
            'ktp.file' => 'KTP harus berupa file.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Harap lengkapi semua data yang diperlukan dengan benar.');
        }

        // Standardize NIM / Identity ID for comparison
        $standardizedNim = strtoupper(preg_replace('/\s+/', '', (string) $request->nim));

        // Check if this NIM / Identity ID already has an existing account or completed registration
        $existingParticipant = Participant::whereRaw('UPPER(nim) = ?', [$standardizedNim])
            ->where(function ($query) {
                $query->whereIn('status', ['registered', 'pending', 'confirmed'])
                    ->orWhere('passed', true);
            })
            ->first();

        if ($existingParticipant) {
            if ($existingParticipant->passed) {
                $message = $idLabel . ' ini sudah memiliki skor tes TOEFL yang memenuhi ambang batas ketentuan sehingga tidak dapat mendaftar kembali.';
            } elseif ($existingParticipant->status === 'registered') {
                $message = $idLabel . ' ini sudah memiliki akun terdaftar. Silakan masuk melalui Portal Peserta untuk melanjutkan pendaftaran tes.';
            } else {
                $message = $idLabel . ' ini sudah memiliki pendaftaran aktif (Menunggu atau Terkonfirmasi). Silakan masuk ke Portal Peserta untuk melihat status Anda.';
            }

            return redirect()->back()
                ->withErrors(['nim' => $message])
                ->withInput()
                ->with('error', $idLabel . ' sudah terdaftar.');
        }

        // Username automatically uses NIM (for Mahasiswa D3/S1/S2/S3) or NIK (for Peserta Umum)
        $existingUsername = Participant::whereRaw('LOWER(username) = ?', [strtolower($standardizedNim)])->exists();
        if ($existingUsername) {
            $msg = 'Akun dengan ' . $idLabel . ' tersebut sudah terdaftar. Silakan masuk melalui Portal Peserta.';
            return redirect()->back()
                ->withErrors(['nim' => $msg])
                ->withInput()
                ->with('error', $msg);
        }

        $studyProgram = null;
        if (!$isGeneral) {
            $studyProgram = StudyProgram::with('faculty')->findOrFail($request->study_program_id);
            if ($studyProgram->faculty_id != $request->faculty_id) {
                return redirect()->back()
                    ->withErrors(['study_program_id' => 'Program studi tidak sesuai dengan fakultas yang dipilih.'])
                    ->withInput()
                    ->with('error', 'Program studi tidak sesuai dengan fakultas yang dipilih.');
            }

            // Enforce strict NIM prefix match against selected Fakultas / Program Studi
            $expectedPrefixes = $studyProgram->nim_prefix_list;
            if (!empty($expectedPrefixes)) {
                $prefixMatched = false;
                foreach ($expectedPrefixes as $prefix) {
                    if (str_starts_with($standardizedNim, $prefix)) {
                        $prefixMatched = true;
                        break;
                    }
                }

                if (!$prefixMatched) {
                    $actualPrefix = substr($standardizedNim, 0, 4);
                    $expectedStr = implode(' / ', $expectedPrefixes);
                    $msg = "Format NIM ({$actualPrefix}) tidak sesuai dengan Program Studi {$studyProgram->name} (kode NIM: {$expectedStr}). Mohon periksa kembali NIM atau pilihan Fakultas/Program Studi Anda.";

                    return redirect()->back()
                        ->withErrors(['study_program_id' => $msg])
                        ->withInput()
                        ->with('error', $msg);
                }
            } elseif (!str_contains(strtoupper((string) $studyProgram->name), 'UMUM')) {
                // If selected prodi has no nim_prefix, check whether another prodi explicitly owns this NIM prefix
                $otherMatches = StudyProgram::whereNotNull('nim_prefix')
                    ->where('id', '!=', $studyProgram->id)
                    ->get()
                    ->filter(function (StudyProgram $sp) use ($standardizedNim) {
                        foreach ($sp->nim_prefix_list as $prefix) {
                            if (str_starts_with($standardizedNim, $prefix)) {
                                return true;
                            }
                        }
                        return false;
                    });

                if ($otherMatches->isNotEmpty()) {
                    $ownerNames = $otherMatches->map(fn ($sp) => "{$sp->name} ({$sp->level})")->implode(' / ');
                    $actualPrefix = substr($standardizedNim, 0, 4);
                    $msg = "Format NIM ({$actualPrefix}) terdaftar untuk {$ownerNames}, bukan {$studyProgram->name}. Mohon periksa kembali NIM atau pilihan Fakultas/Program Studi Anda.";

                    return redirect()->back()
                        ->withErrors(['study_program_id' => $msg])
                        ->withInput()
                        ->with('error', $msg);
                }
            }
        }

        $photoPath = null;
        $photoLeftPath = null;
        $photoRightPath = null;
        $ktpPath = null;

        DB::beginTransaction();
        try {
            $photoPath = $this->storeSelfiePhoto($request, 'photo', 'photo_front_data', 'front');
            $photoLeftPath = $this->storeSelfiePhoto($request, 'photo_left', 'photo_left_data', 'left');
            $photoRightPath = $this->storeSelfiePhoto($request, 'photo_right', 'photo_right_data', 'right');

            if (!$photoPath || !$photoLeftPath || !$photoRightPath) {
                DB::rollBack();
                $this->cleanupPrivateFiles([$photoPath, $photoLeftPath, $photoRightPath]);
                return redirect()->back()
                    ->withErrors(['photo' => 'Ketiga foto selfie (tampak depan, samping kiri, dan samping kanan) wajib diambil melalui kamera.'])
                    ->withInput()
                    ->with('error', 'Ketiga foto selfie wajib diambil melalui kamera.');
            }

            if ($request->hasFile('ktp')) {
                $ktpPath = $request->file('ktp')->store('ktps', 'private');
            } else {
                DB::rollBack();
                $this->cleanupPrivateFiles([$photoPath, $photoLeftPath, $photoRightPath]);
                return redirect()->back()
                    ->withErrors(['ktp' => 'KTP wajib diunggah.'])
                    ->withInput()
                    ->with('error', 'KTP wajib diunggah.');
            }

            // Sanitize and transform input data
            $nim = strtoupper(preg_replace('/\s+/', '', strip_tags((string) $request->nim)));
            $name = strtoupper(trim(strip_tags($request->name)));
            $birthPlace = strtoupper(trim(strip_tags($request->birth_place)));
            // Username automatically uses NIM (Mahasiswa D3/S1/S2/S3) or NIK (Peserta Umum)
            $username = $nim;
            $email = strtolower(trim(strip_tags($request->email)));
            $phone = trim(strip_tags($request->phone));
            $institution = $isGeneral ? trim(strip_tags((string) $request->input('institution', ''))) : null;
            $testPurpose = null;
            if ($isGeneral) {
                $rawPurpose = trim(strip_tags((string) $request->input('test_purpose', '')));
                $otherPurpose = trim(strip_tags((string) $request->input('test_purpose_other', '')));
                $testPurpose = ($rawPurpose === 'Lainnya' && $otherPurpose !== '') ? $otherPurpose : $rawPurpose;
            }

            // Create participant account first (without test schedule/payment yet)
            $participant = Participant::create([
                'schedule_id' => null,
                'seat_number' => null,
                'temp_seat_number' => null,
                'seat_status' => 'none',
                'status' => 'registered',
                'participant_type' => $participantType,
                'nim' => $nim,
                'name' => $name,
                'gender' => $request->gender,
                'birth_place' => $birthPlace,
                'birth_date' => $request->birth_date,
                'email' => $email,
                'major' => $isGeneral ? ($institution ?: 'Umum') : $studyProgram->name,
                'faculty' => $isGeneral ? 'Peserta Umum' : $studyProgram->faculty->name,
                'institution' => $isGeneral ? ($institution ?: 'Umum') : null,
                'test_purpose' => $testPurpose,
                'academic_level' => $isGeneral ? 'general' : null,
                'phone' => $phone,
                'payment_date' => null,
                'test_category' => null,
                'payment_proof_path' => null,
                'photo_path' => $photoPath,
                'photo_left_path' => $photoLeftPath,
                'photo_right_path' => $photoRightPath,
                'ktp_path' => $ktpPath,
                'study_program_id' => $isGeneral ? null : $request->study_program_id,
                'faculty_id' => $isGeneral ? null : $request->faculty_id,
                'username' => $username,
                'password' => Hash::make($request->password),
                'verification_token' => (string) Str::uuid(),
            ]);

            DB::commit();

            // Log the participant in automatically so they can proceed to test registration
            session(['participant_id' => $participant->id]);

            $typeLabel = $isGeneral ? 'Peserta Umum' : 'Mahasiswa';
            ActivityLogger::log('Buat Akun Peserta', 'Peserta baru (' . $typeLabel . ') ' . $participant->name . ' (' . $idLabel . ': ' . $participant->nim . ') berhasil membuat akun.', 'participant', $participant->id);

            return redirect()->route('participant.dashboard', ['id' => $participant->id])
                ->with([
                    'success' => 'Akun Anda berhasil dibuat! Silakan simpan username dan kata sandi Anda, lalu lanjutkan ke tahap Daftar Tes untuk memilih jadwal dan mengunggah bukti pembayaran.',
                    'account_details' => [
                        'username' => $username,
                        'password' => $request->password,
                        'message' => 'Simpan username dan kata sandi Anda untuk login kembali nanti. Klik tombol "Lanjut Daftar Tes" untuk memilih jadwal ujian.'
                    ]
                ]);
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            $this->cleanupPrivateFiles([$photoPath, $photoLeftPath, $photoRightPath, $ktpPath]);

            return redirect()->back()
                ->withErrors(['general' => 'Terjadi kesalahan saat menyimpan data akun. Pastikan semua data valid dan tidak ada duplikasi.'])
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data akun.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->cleanupPrivateFiles([$photoPath, $photoLeftPath, $photoRightPath, $ktpPath]);

            return redirect()->back()
                ->withErrors(['general' => 'Terjadi kesalahan sistem saat membuat akun. Silakan coba kembali nanti.'])
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem saat membuat akun.');
        }
    }

    /**
     * Phase 2: Show Test Registration form for an authenticated participant account.
     */
    public function showTestRegistrationForm(Request $request, $id)
    {
        $this->authorizeParticipant($id);
        $participant = Participant::with(['studyProgram', 'faculty', 'schedule'])->findOrFail($id);

        if ($participant->passed) {
            return redirect()->route('participant.dashboard', $participant->id)
                ->with('error', 'Skor tes TOEFL Anda sudah memenuhi ambang batas ketentuan dan sertifikat telah tersedia sehingga tidak perlu mendaftar tes kembali.');
        }

        if ($participant->hasTestRegistration()) {
            if ($participant->status === 'rejected') {
                return redirect()->route('participant.resubmit.payment.form', $participant->id);
            }
            if ($participant->attendance === 'absent' || ($participant->test_score !== null && !$participant->passed && $participant->is_score_validated)) {
                return redirect()->route('participant.retake.form', $participant->id);
            }

            return redirect()->route('participant.dashboard', $participant->id)
                ->with('error', 'Anda sudah memiliki pendaftaran tes yang sedang aktif.');
        }

        $schedules = Schedule::available()
            ->orderBy('date', 'asc')
            ->orderBy('time', 'asc')
            ->get();

        if ($participant->isGeneral()) {
            $categories = collect(['TOEFL Equivalent']);
        } else {
            $categories = Schedule::available()
                ->select('category')
                ->distinct()
                ->pluck('category');
        }

        $selectedScheduleId = old('schedule_id', $request->query('schedule_id', session('intended_schedule_id')));

        return view('participant.test-register', compact('participant', 'schedules', 'categories', 'selectedScheduleId'));
    }

    /**
     * Phase 2: Process Test Registration (select schedule + upload payment slip).
     */
    public function processTestRegistration(Request $request, $id)
    {
        $this->authorizeParticipant($id);
        $participant = Participant::findOrFail($id);

        if ($participant->passed) {
            return redirect()->route('participant.dashboard', $participant->id)
                ->with('error', 'Skor tes TOEFL Anda sudah memenuhi ambang batas ketentuan sehingga tidak dapat mendaftar tes lagi.');
        }

        if ($participant->hasTestRegistration()) {
            return redirect()->route('participant.dashboard', $participant->id)
                ->with('error', 'Akun Anda sudah terdaftar pada jadwal tes aktif.');
        }

        $validator = Validator::make($request->all(), [
            'schedule_id' => 'required|exists:schedules,id',
            'test_category' => 'required|string|max:255',
            'payment_date' => 'required|date',
            'payment_hour' => 'required|string|max:2',
            'payment_minute' => 'required|string|max:2',
            'payment_second' => 'required|string|max:2',
            'has_taken_course' => 'nullable|boolean',
            'course_notes' => 'nullable|string|max:1000',
            'payment_proof' => [
                'required',
                'file',
                'max:1024',
                function ($attribute, $value, $fail) {
                    $fileSizeKB = $value->getSize() / 1024;
                    if ($fileSizeKB > 1024) {
                        $fail('Ukuran file bukti pembayaran melebihi kapasitas maksimal (1MB).');
                        return;
                    }

                    $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png'];
                    $mimeType = $value->getMimeType();
                    $extension = strtolower($value->getClientOriginalExtension());

                    if (!in_array($mimeType, $allowedMimes) && !in_array($extension, ['jpg', 'jpeg', 'png'])) {
                        $fail('Kesalahan jenis file yang di-upload. Bukti pembayaran hanya boleh JPG atau PNG.');
                        return;
                    }

                    $imageInfo = @getimagesize($value->getRealPath());
                    if (!$imageInfo) {
                        $fail('Kesalahan jenis file yang di-upload. File bukti pembayaran harus berupa gambar yang valid (JPG atau PNG).');
                    }
                },
            ],
        ], [
            'schedule_id.required' => 'Jadwal tes wajib dipilih.',
            'test_category.required' => 'Kategori tes wajib dipilih.',
            'payment_date.required' => 'Tanggal pembayaran wajib diisi.',
            'payment_hour.required' => 'Jam pembayaran wajib diisi.',
            'payment_minute.required' => 'Menit pembayaran wajib diisi.',
            'payment_second.required' => 'Detik pembayaran wajib diisi.',
            'payment_proof.required' => 'Bukti pembayaran wajib diunggah.',
            'payment_proof.max' => 'Ukuran file bukti pembayaran maksimal 1MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Harap lengkapi jadwal tes dan bukti pembayaran dengan benar.');
        }

        $hour = str_pad(preg_replace('/\D/', '', $request->payment_hour), 2, '0', STR_PAD_LEFT);
        $minute = str_pad(preg_replace('/\D/', '', $request->payment_minute), 2, '0', STR_PAD_LEFT);
        $second = str_pad(preg_replace('/\D/', '', $request->payment_second), 2, '0', STR_PAD_LEFT);
        $paymentDateTime = $request->payment_date . ' ' . $hour . ':' . $minute . ':' . $second;

        // Detect duplicate payment timestamp for the same NIM
        $duplicatePayment = Participant::whereRaw('UPPER(nim) = ?', [strtoupper(trim($participant->nim))])
            ->where('payment_date', $paymentDateTime)
            ->first();

        if ($duplicatePayment) {
            return redirect()->back()
                ->withInput()
                ->with('payment_error', 'Slip pembayaran dengan waktu transaksi tersebut sudah pernah dipakai. Silakan masukkan data pembayaran yang valid.');
        }

        $paymentProofPath = null;

        DB::beginTransaction();
        try {
            $schedule = Schedule::where('id', $request->schedule_id)->lockForUpdate()->firstOrFail();

            if ($schedule->isFull()) {
                DB::rollBack();
                return redirect()->back()
                    ->withErrors(['schedule_id' => 'Jadwal yang dipilih sudah penuh. Silakan pilih jadwal lain.'])
                    ->withInput()
                    ->with('error', 'Jadwal yang dipilih sudah penuh.');
            }

            $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'private');

            $existingProof = Participant::where('payment_proof_path', $paymentProofPath)
                ->where('id', '!=', $participant->id)
                ->first();

            if ($existingProof) {
                if (\Storage::disk('private')->exists($paymentProofPath)) {
                    \Storage::disk('private')->delete($paymentProofPath);
                }
                DB::rollBack();
                return redirect()->back()
                    ->withErrors(['payment_proof' => 'Bukti pembayaran sudah pernah digunakan. Silakan unggah bukti pembayaran yang baru.'])
                    ->withInput()
                    ->with('error', 'Bukti pembayaran sudah pernah digunakan.');
            }

            $tempSeatNumber = $this->generateSeatNumber($schedule->room, 'TBA');

            $testCategory = $participant->isGeneral()
                ? 'TOEFL Equivalent'
                : trim(strip_tags($request->test_category));

            $updatePayload = [
                'schedule_id' => $schedule->id,
                'seat_number' => 'TBA',
                'temp_seat_number' => $tempSeatNumber,
                'seat_status' => 'reserved',
                'status' => 'pending',
                'payment_date' => $paymentDateTime,
                'test_category' => $testCategory,
                'payment_proof_path' => $paymentProofPath,
            ];

            if ($request->has('has_taken_course') || $request->has('course_notes')) {
                $newHasCourse = $request->boolean('has_taken_course', (bool) $participant->has_taken_course);
                $newNotes = trim(strip_tags((string) $request->input('course_notes', '')));
                $newNotes = $newNotes !== '' ? $newNotes : null;
                $changed = ($newHasCourse !== (bool) $participant->has_taken_course) || ($newNotes !== $participant->course_notes);

                $updatePayload['has_taken_course'] = $newHasCourse;
                $updatePayload['course_notes'] = $newNotes;

                if ($changed) {
                    $updatePayload['course_verification_status'] = ($newHasCourse || $newNotes !== null) ? 'pending' : null;
                    $updatePayload['course_verified_by'] = null;
                    $updatePayload['course_verified_at'] = null;
                    $updatePayload['course_admin_notes'] = null;
                }
            }

            $participant->update($updatePayload);

            $schedule->increment('used_capacity');
            if ($schedule->used_capacity >= $schedule->capacity) {
                $schedule->update(['status' => 'full']);
            }

            DB::commit();

            session()->forget('intended_schedule_id');

            ActivityLogger::log('Pendaftaran Tes TOEFL', 'Peserta ' . $participant->name . ' (NIM: ' . $participant->nim . ') mendaftar tes pada jadwal ' . $schedule->room . ' (' . $schedule->date->format('d M Y') . ').', 'participant', $participant->id);

            return redirect()->route('participant.dashboard', ['id' => $participant->id])
                ->with('success', 'Pendaftaran tes berhasil! Bukti pembayaran Anda sedang menunggu verifikasi dari admin. Nomor kursi akan terbit otomatis setelah diverifikasi.');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($paymentProofPath && \Storage::disk('private')->exists($paymentProofPath)) {
                \Storage::disk('private')->delete($paymentProofPath);
            }

            return redirect()->back()
                ->withErrors(['general' => 'Terjadi kesalahan sistem saat mendaftar tes. Silakan coba kembali.'])
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem saat mendaftar tes.');
        }
    }

    public function checkUsername(\Illuminate\Http\Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'username' => 'required|string|max:255|regex:/^[A-Za-z0-9_]+$/',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'available' => false,
                'message' => 'Format NIM/NIK tidak valid. Hanya boleh berisi huruf dan angka.'
            ]);
        }

        $username = strtoupper(preg_replace('/\s+/', '', (string) $request->username));
        $exists = \App\Models\Participant::whereRaw('LOWER(username) = ?', [strtolower($username)])->exists();

        if ($exists) {
            return response()->json([
                'available' => false,
                'message' => 'Akun dengan NIM/NIK ini sudah terdaftar. Silakan masuk melalui Portal Peserta.'
            ]);
        }

        return response()->json([
            'available' => true,
            'message' => 'NIM/NIK tersedia dan siap digunakan sebagai Nama Pengguna.'
        ]);
    }

    private function generateSeatNumber($room, $position)
    {
        // Extract room letter (assuming format like A, B, C, etc.)
        preg_match('/^([A-Za-z])/', $room, $matches);
        $roomLetter = isset($matches[1]) ? strtoupper($matches[1]) : 'A';

        // Format position as 2 digits
        $seatNumber = $roomLetter . '-' . str_pad($position, 2, '0', STR_PAD_LEFT);

        return $seatNumber;
    }

    public function showDashboard($id)
    {
        $this->authorizeParticipant($id);
        $participant = Participant::with('schedule')->findOrFail($id);

        // Get all actual test history for this participant (exclude account-only records without a schedule)
        $normalizedNim = strtoupper(trim($participant->nim));
        $testHistory = Participant::whereRaw('UPPER(nim) = ?', [$normalizedNim])
            ->whereNotNull('schedule_id')
            ->with('schedule')
            ->orderBy('id', 'desc')
            ->get();

        $availableSchedulesCount = Schedule::available()->count();

        return view('participant.dashboard', compact('participant', 'testHistory', 'availableSchedulesCount'));
    }

    public function downloadCard($id)
    {
        $participant = Participant::with('schedule')->findOrFail($id);

        // For now, return a view that can be converted to PDF later
        // In a real implementation, we would use a PDF generator like dompdf
        return view('participant.card', compact('participant'));
    }

    public function applyForRetake($id)
    {
        $this->authorizeParticipant($id);
        $participant = Participant::findOrFail($id);
        $schedules = Schedule::available()->get();

        if ($participant->isGeneral()) {
            $categories = collect(['TOEFL Equivalent']);
        } else {
            $categories = Schedule::available()
                ->select('category')
                ->distinct()
                ->pluck('category');
        }

        // Get all faculties and study programs for dropdowns
        $faculties = \App\Models\Faculty::all();
        $studyPrograms = \App\Models\StudyProgram::with('faculty')->get();

        return view('participant.retake', compact('participant', 'schedules', 'categories', 'faculties', 'studyPrograms'));
    }

    public function processRetake(Request $request, $id)
    {
        $this->authorizeParticipant($id);
        $participant = Participant::findOrFail($id);

        // Check if the participant already met the passing threshold
        if ($participant->passed == 1 || $participant->passed === true) {
            return redirect()->back()->withErrors(['general' => 'Skor tes TOEFL Anda sudah memenuhi ambang batas ketentuan sehingga tidak dapat melakukan pendaftaran ulang.'])->withInput();
        }

        $validator = Validator::make($request->all(), [
            'schedule_id' => 'required|exists:schedules,id',
            'payment_date' => 'required|date',
            'payment_hour' => 'required|string|max:2',
            'payment_minute' => 'required|string|max:2',
            'payment_second' => 'required|string|max:2',
            'test_category' => 'required|string|max:255',
            'has_taken_course' => 'nullable|boolean',
            'course_notes' => 'nullable|string|max:1000',
            'payment_proof' => [
                'required',
                'file',
                'max:1024',
                function ($attribute, $value, $fail) {
                    $fileSizeKB = $value->getSize() / 1024;
                    if ($fileSizeKB > 1024) {
                        $fail('Ukuran file bukti pembayaran melebihi kapasitas maksimal (1MB).');
                        return;
                    }

                    $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png'];
                    $mimeType = $value->getMimeType();
                    $extension = strtolower($value->getClientOriginalExtension());

                    if (!in_array($mimeType, $allowedMimes) && !in_array($extension, ['jpg', 'jpeg', 'png'])) {
                        $fail('Kesalahan jenis file yang di-upload. Bukti pembayaran hanya boleh JPG atau PNG.');
                        return;
                    }

                    $imageInfo = @getimagesize($value->getRealPath());
                    if (!$imageInfo) {
                        $fail('Kesalahan jenis file yang di-upload. File bukti pembayaran harus berupa gambar yang valid (JPG atau PNG).');
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Combine payment date and time
        $paymentDateTime = $request->payment_date . ' ' . $request->payment_hour . ':' . $request->payment_minute . ':' . $request->payment_second;

        // Detect Duplicate Payment: Check BOTH NIM AND payment timestamp
        $duplicatePayment = Participant::where('nim', $participant->nim)
            ->where('payment_date', $paymentDateTime)
            ->first();

        if ($duplicatePayment) {
            return redirect()->back()
                ->withInput()
                ->with('payment_error', 'Slip pembayaran sudah pernah dipakai. Silakan masukkan data pembayaran yang valid.');
        }

        DB::beginTransaction();
        try {
            $schedule = Schedule::where('id', $request->schedule_id)->lockForUpdate()->firstOrFail();

            // Check if schedule is full
            if ($schedule->isFull()) {
                DB::rollBack();
                return redirect()->back()->withErrors(['schedule_id' => 'Selected schedule is full.'])->withInput();
            }

            // Handle file uploads
            // SECURITY: Store in private storage
            $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'private');

            // Check if payment proof has been used by any other participant
            $existingProof = Participant::where('payment_proof_path', $paymentProofPath)->first();
            if ($existingProof && $existingProof->id != $participant->id) {
                if ($paymentProofPath && \Storage::disk('private')->exists($paymentProofPath)) {
                    \Storage::disk('private')->delete($paymentProofPath); // Delete the uploaded file
                }
                DB::rollBack();
                return redirect()->back()->withErrors(['payment_proof' => 'Payment proof has already been used.'])->withInput();
            }

            // Create a new participant record for the retake to preserve history
            $newParticipant = $participant->replicate();

            $retakeHasCourse = $request->has('has_taken_course')
                ? $request->boolean('has_taken_course', (bool) $participant->has_taken_course)
                : (bool) $participant->has_taken_course;
            $retakeNotes = $request->has('course_notes')
                ? trim(strip_tags((string) $request->input('course_notes', '')))
                : (string) ($participant->course_notes ?? '');
            $retakeNotes = $retakeNotes !== '' ? $retakeNotes : null;
            $courseChanged = ($retakeHasCourse !== (bool) $participant->has_taken_course)
                || ($retakeNotes !== $participant->course_notes);

            $newParticipant->fill([
                'schedule_id' => $request->schedule_id,
                'temp_seat_number' => $this->generateSeatNumber($schedule->room, 'TBA'),
                'status' => 'pending', // Reset to pending for new payment verification
                'payment_date' => $paymentDateTime,
                'test_category' => $participant->isGeneral() ? 'TOEFL Equivalent' : $request->test_category,
                'has_taken_course' => $retakeHasCourse,
                'course_notes' => $retakeNotes,
                'course_verification_status' => $courseChanged
                    ? (($retakeHasCourse || $retakeNotes !== null) ? 'pending' : null)
                    : ($participant->course_verification_status ?: (($retakeHasCourse || $retakeNotes !== null) ? 'pending' : null)),
                'course_verified_by' => $courseChanged ? null : $participant->course_verified_by,
                'course_verified_at' => $courseChanged ? null : $participant->course_verified_at,
                'course_admin_notes' => $courseChanged ? null : $participant->course_admin_notes,
                'payment_proof_path' => $paymentProofPath,
                'previous_payment_proof_path' => $participant->payment_proof_path, // Explicitly archive OLD proof from PREVIOUS record
                'seat_status' => 'reserved', // Reserved until admin verifies payment
                'seat_number' => 'TBA', // Set to 'TBA' for new registration
                'test_score' => null, // Clear results for new attempt
                'passed' => false,
                'test_date' => null,
                'reading_score' => null,
                'listening_score' => null,
                'speaking_score' => null,
                'writing_score' => null,
                'listening_score_pbt' => null,
                'structure_score_pbt' => null,
                'reading_score_pbt' => null,
                'total_score_pbt' => null,
                'attendance' => null,
                'attendance_marked_at' => null,
                'rejection_message' => null,
                'verification_token' => (string) Str::uuid(), // New token
            ]);

            $newParticipant->save();

            // Update schedule used capacity - increment for NEW registration
            $schedule->increment('used_capacity');

            // Check if new schedule is now full
            if ($schedule->used_capacity >= $schedule->capacity) {
                $schedule->update(['status' => 'full']);
            }

            DB::commit();

            // Log the participant in by setting the session to the NEW record
            session(['participant_id' => $newParticipant->id]);

            // Log activity
            ActivityLogger::log('Pendaftaran Ulang', 'Peserta ' . $newParticipant->name . ' (NIM: ' . $newParticipant->nim . ') melakukan pendaftaran ulang tes TOEFL.');

            return redirect()->route('participant.dashboard', ['id' => $newParticipant->id])
                ->with([
                    'success' => 'Pendaftaran Ulang Berhasil! Anda telah dialihkan ke dashboard peserta. Bukti pembayaran Anda sedang diverifikasi. Nomor kursi akan ditentukan setelah pembayaran dikonfirmasi oleh admin.',
                    'account_details' => [
                        'username' => $newParticipant->username,
                        'password' => 'Sama dengan akun sebelumnya',
                        'message' => 'Akun Anda tetap sama. Silakan simpan username dan password Anda. Tunggu konfirmasi dari petugas UPA Bahasa Universitas Halu Oleo.'
                    ]
                ]);
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            // Hapus file yang sudah diupload jika terjadi kesalahan
            if (isset($paymentProofPath) && $paymentProofPath && \Storage::disk('private')->exists($paymentProofPath)) {
                \Storage::disk('private')->delete($paymentProofPath);
            }

            \Log::error('Retake registration error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem. Silakan coba lagi nanti.')->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            if (isset($paymentProofPath) && $paymentProofPath && \Storage::disk('private')->exists($paymentProofPath)) {
                \Storage::disk('private')->delete($paymentProofPath);
            }
            \Log::error('Retake registration error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data. Silakan coba kembali nanti.')->withInput();
        }
    }

    public function showResubmitPaymentForm($id)
    {
        $this->authorizeParticipant($id);
        $participant = Participant::findOrFail($id);

        // Only allow resubmit payment if the participant's status is rejected
        if ($participant->status !== 'rejected') {
            return redirect()->route('participant.dashboard', $participant->id)
                ->with('error', 'Anda tidak dapat mengunggah ulang bukti pembayaran karena status pendaftaran Anda bukan ditolak.');
        }

        // Return the same registration form view but with indication that it's for resubmission
        $schedules = Schedule::available()->get();

        // Get unique categories from available schedules
        $categories = Schedule::available()
            ->select('category')
            ->distinct()
            ->pluck('category');

        // Get all faculties and study programs for dropdowns
        $faculties = \App\Models\Faculty::all();
        $studyPrograms = \App\Models\StudyProgram::with('faculty')->get();

        return view('participant.resubmit-payment', compact('participant', 'schedules', 'categories', 'faculties', 'studyPrograms'));
    }

    public function processResubmitPayment(Request $request, $id)
    {
        $this->authorizeParticipant($id);
        $participant = Participant::findOrFail($id);

        // Only allow resubmit payment if the participant's status is rejected
        if ($participant->status !== 'rejected') {
            return redirect()->route('participant.dashboard', $participant->id)
                ->with('error', 'Anda tidak dapat mengunggah ulang bukti pembayaran karena status pendaftaran Anda bukan ditolak.');
        }

        $validator = Validator::make($request->all(), [
            'schedule_id' => 'required|exists:schedules,id',
            'payment_date' => 'required|date',
            'payment_hour' => 'required|string|max:2',
            'payment_minute' => 'required|string|max:2',
            'payment_second' => 'required|string|max:2',
            'has_taken_course' => 'nullable|boolean',
            'course_notes' => 'nullable|string|max:1000',
            'payment_proof' => [
                'required',
                'file',
                'max:1024', // 1MB max
                function ($attribute, $value, $fail) {
                    // Check file size first (in KB)
                    $fileSizeKB = $value->getSize() / 1024;
                    if ($fileSizeKB > 1024) {
                        $fail('Ukuran file bukti pembayaran melebihi kapasitas maksimal (1MB).');
                        return;
                    }

                    $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png'];
                    $mimeType = $value->getMimeType();
                    $extension = strtolower($value->getClientOriginalExtension());

                    if (!in_array($mimeType, $allowedMimes) && !in_array($extension, ['jpg', 'jpeg', 'png'])) {
                        $fail('Kesalahan jenis file yang di-upload. Bukti pembayaran hanya boleh JPG atau PNG.');
                        return;
                    }

                    // Additional check: verify that the file is actually an image
                    $imageInfo = @getimagesize($value->getRealPath());
                    if (!$imageInfo) {
                        $fail('Kesalahan jenis file yang di-upload. File bukti pembayaran harus berupa gambar yang valid (JPG atau PNG).');
                    }
                },
            ],
        ], [
            'payment_proof.required' => 'Bukti pembayaran wajib diunggah.',
            'payment_proof.file' => 'Bukti pembayaran harus berupa file.',
            'payment_proof.max' => 'Ukuran file bukti pembayaran maksimal 1MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Combine payment date and time
        $paymentDateTime = $request->payment_date . ' ' . $request->payment_hour . ':' . $request->payment_minute . ':' . $request->payment_second;

        // Detect Duplicate Payment: Check BOTH NIM AND payment timestamp
        $duplicatePayment = Participant::where('nim', $participant->nim)
            ->where('payment_date', $paymentDateTime)
            ->first();

        if ($duplicatePayment) {
            return redirect()->back()
                ->withInput()
                ->with('payment_error', 'Slip pembayaran sudah pernah dipakai. Silakan masukkan data pembayaran yang valid.');
        }

        DB::beginTransaction();
        try {
            $schedule = Schedule::where('id', $request->schedule_id)->lockForUpdate()->firstOrFail();

            // Check if schedule is full
            if ($schedule->isFull()) {
                DB::rollBack();
                return redirect()->back()
                    ->withErrors(['schedule_id' => 'Jadwal yang dipilih sudah penuh. Silakan pilih jadwal lain.'])
                    ->withInput()
                    ->with('error', 'Jadwal yang dipilih sudah penuh.');
            }

            // Handle file upload
            // SECURITY: Store in private storage
            $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'private');

            // Check if payment proof has been used before
            $existingParticipant = Participant::where('payment_proof_path', $paymentProofPath)->first();
            if ($existingParticipant) {
                if ($paymentProofPath && \Storage::disk('private')->exists($paymentProofPath)) {
                    \Storage::disk('private')->delete($paymentProofPath); // Delete the uploaded file
                }
                DB::rollBack();
                return redirect()->back()
                    ->withErrors(['payment_proof' => 'Bukti pembayaran sudah pernah digunakan. Silakan unggah bukti pembayaran yang baru.'])
                    ->withInput()
                    ->with('error', 'Bukti pembayaran sudah pernah digunakan.');
            }

            // Update participant with new payment details
            $participant->update([
                'schedule_id' => $request->schedule_id,
                'payment_date' => $paymentDateTime,
                'previous_payment_proof_path' => $participant->payment_proof_path, // Archive existing proof
                'payment_proof_path' => $paymentProofPath,
                'status' => 'pending', // Reset status to pending for admin verification
                'rejection_message' => null, // Clear rejection message
                'verification_token' => (string) Str::uuid(), // New attempt, new token
            ]);

            // Increment schedule used capacity if this was the first time updating to pending
            $schedule->increment('used_capacity');

            // Check if schedule is now full
            if ($schedule->used_capacity >= $schedule->capacity) {
                $schedule->update(['status' => 'full']);
            }

            DB::commit();

            // Log activity
            ActivityLogger::log('Kirim Ulang Bukti Pembayaran', 'Peserta ' . $participant->name . ' (NIM: ' . $participant->nim . ') mengirim ulang bukti pembayaran.');

            return redirect()->route('participant.dashboard', $participant->id)
                ->with([
                    'success' => 'Bukti pembayaran berhasil diunggah ulang. Data pendaftaran Anda sedang menunggu verifikasi dari admin.'
                ]);
        } catch (\Exception $e) {
            DB::rollBack();
            // Delete the uploaded file if there's an error
            if (isset($paymentProofPath) && $paymentProofPath && \Storage::disk('private')->exists($paymentProofPath)) {
                \Storage::disk('private')->delete($paymentProofPath);
            }

            return redirect()->back()
                ->withErrors(['general' => 'Terjadi kesalahan saat menyimpan data. Silakan coba kembali nanti.'])
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data.');
        }
    }


    private function authorizeParticipant($id)
    {
        $sessionParticipantId = session('participant_id');
        if (!$sessionParticipantId || (string) $sessionParticipantId !== (string) $id) {
            abort(403, 'Unauthorized access.');
        }
    }
    /**
     * SECURITY: Secure file download with authorization
     */
    public function downloadFile($id, $type)
    {
        // Allow access for Super Admin, Admin, and Operator roles
        if (Auth::check() && Auth::user()->isOperator()) {
            $participant = Participant::findOrFail($id);

            // SECURITY: If user is prodi, they can only access files for their own study program
            if (Auth::user()->isProdi() && $participant->study_program_id !== Auth::user()->study_program_id) {
                abort(403, 'Anda tidak memiliki akses ke berkas peserta dari Program Studi lain.');
            }
        } else {
            $this->authorizeParticipant($id);
            $participant = Participant::findOrFail($id);
        }

        $filePath = match ($type) {
            'payment_proof' => $participant->payment_proof_path,
            'previous_payment_proof' => $participant->previous_payment_proof_path,
            'photo' => $participant->photo_path,
            'photo_left' => $participant->photo_left_path,
            'photo_right' => $participant->photo_right_path,
            'ktp' => $participant->ktp_path,
            default => abort(404, 'Invalid file type')
        };

        if (!$filePath || !\Storage::disk('private')->exists($filePath)) {
            abort(404, 'File not found');
        } else {
            $fullPath = storage_path('app/private/' . $filePath);
        }

        \Log::info('Secure file access', [
            'participant_id' => $participant->id,
            'file_type' => $type,
            'accessed_by' => Auth::check() ? 'admin' : 'participant',
        ]);

        return response()->file($fullPath, [
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Update participant document (payment proof, photo, or KTP)
     */
    public function updateDocument(Request $request, $id)
    {
        $this->authorizeParticipant($id);
        $participant = Participant::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'document_type' => 'required|in:payment_proof,photo,ktp',
            'document_file' => [
                'required',
                'file',
                'max:1024', // 1MB max
                function ($attribute, $value, $fail) use ($request) {
                    // Check file size first (in KB)
                    $fileSizeKB = $value->getSize() / 1024;
                    if ($fileSizeKB > 1024) {
                        $fail('Ukuran file yang di-upload melebihi kapasitas maksimal (1MB).');
                        return;
                    }

                    $docType = $request->document_type;
                    $mimeType = $value->getMimeType();
                    $extension = strtolower($value->getClientOriginalExtension());

                    // All document types only accept JPG and PNG
                    $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png'];
                    $allowedExtensions = ['jpg', 'jpeg', 'png'];

                    if (!in_array($mimeType, $allowedMimes) && !in_array($extension, $allowedExtensions)) {
                        $fail('Kesalahan jenis file yang di-upload. File hanya boleh JPG atau PNG.');
                        return;
                    }

                    // Verify image files
                    $imageInfo = @getimagesize($value->getRealPath());
                    if (!$imageInfo) {
                        $fail('Kesalahan jenis file yang di-upload. File harus berupa gambar yang valid (JPG atau PNG).');
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal mengupdate dokumen. Silakan periksa file yang diupload.');
        }

        $documentType = $request->document_type;
        $file = $request->file('document_file');

        try {
            // Determine storage directory based on type
            $directory = match ($documentType) {
                'payment_proof' => 'payment_proofs',
                'photo' => 'photos',
                'ktp' => 'ktps',
            };

            // Store new file in private storage
            $newFilePath = $file->store($directory, 'private');

            // Get old file path and backup it before replacing
            $oldFilePath = match ($documentType) {
                'payment_proof' => $participant->payment_proof_path,
                'photo' => $participant->photo_path,
                'ktp' => $participant->ktp_path,
            };

            // Update participant with new file path
            $updateData = match ($documentType) {
                'payment_proof' => [
                    'payment_proof_path' => $newFilePath,
                    'previous_payment_proof_path' => $oldFilePath,
                ],
                'photo' => ['photo_path' => $newFilePath],
                'ktp' => ['ktp_path' => $newFilePath],
            };

            $participant->update($updateData);

            // Delete old file (except we keep previous_payment_proof for record)
            if ($oldFilePath && \Storage::disk('private')->exists($oldFilePath)) {
                if ($documentType !== 'payment_proof') {
                    \Storage::disk('private')->delete($oldFilePath);
                }
            }

            // Log activity
            $docLabel = match ($documentType) {
                'payment_proof' => 'Bukti Pembayaran',
                'photo' => 'Foto Peserta',
                'ktp' => 'Kartu Identitas (KTP)',
            };
            ActivityLogger::log('Update Dokumen', $participant->name . ' (NIM: ' . $participant->nim . ') mengupdate ' . $docLabel . '.');

            return redirect()->route('participant.dashboard', $participant->id)
                ->with('success', $docLabel . ' berhasil diperbarui.');
        } catch (\Exception $e) {
            // Delete uploaded file if error occurs
            if (isset($newFilePath) && \Storage::disk('private')->exists($newFilePath)) {
                \Storage::disk('private')->delete($newFilePath);
            }

            \Log::error('Document update error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengupdate dokumen. Silakan coba lagi nanti.');
        }
    }

    private function validateImageUpload($value, string $label, callable $fail): void
    {
        if (!$value) {
            return;
        }
        $fileSizeKB = $value->getSize() / 1024;
        if ($fileSizeKB > 1024) {
            $fail("Ukuran file {$label} melebihi kapasitas maksimal (1MB).");
            return;
        }

        $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png'];
        $mimeType = $value->getMimeType();
        $extension = strtolower($value->getClientOriginalExtension());

        if (!in_array($mimeType, $allowedMimes) && !in_array($extension, ['jpg', 'jpeg', 'png'])) {
            $fail("Format {$label} harus JPG atau PNG.");
            return;
        }

        if (!@getimagesize($value->getRealPath())) {
            $fail("{$label} harus berupa file gambar yang valid (JPG atau PNG).");
        }
    }

    private function validateBase64Selfie(?string $value, string $label, callable $fail): void
    {
        if (!$value) {
            return;
        }

        if (!preg_match('/^data:image\/(jpeg|jpg|png);base64,(.+)$/', $value, $matches)) {
            $fail("Format {$label} dari kamera tidak valid. Silakan ambil ulang foto.");
            return;
        }

        $binary = base64_decode($matches[2], true);
        if ($binary === false || strlen($binary) === 0) {
            $fail("Data {$label} dari kamera rusak. Silakan ambil ulang foto.");
            return;
        }

        if (strlen($binary) > 1024 * 1024) {
            $fail("Ukuran {$label} melebihi batas maksimal 1MB. Silakan ambil ulang foto.");
            return;
        }

        $imgInfo = @getimagesizefromstring($binary);
        if (!$imgInfo || !in_array($imgInfo['mime'] ?? '', ['image/jpeg', 'image/png'], true)) {
            $fail("{$label} harus berupa gambar JPG atau PNG yang valid.");
        }
    }

    private function storeSelfiePhoto(Request $request, string $fileField, string $base64Field, string $angle): ?string
    {
        if ($request->hasFile($fileField)) {
            return $request->file($fileField)->store('photos', 'private');
        }

        $dataUrl = $request->input($base64Field);
        if (!$dataUrl || !preg_match('/^data:image\/(jpeg|jpg|png);base64,(.+)$/', $dataUrl, $matches)) {
            return null;
        }

        $binary = base64_decode($matches[2], true);
        if ($binary === false || strlen($binary) === 0) {
            return null;
        }

        $ext = strtolower($matches[1]) === 'png' ? 'png' : 'jpg';
        $relativePath = 'photos/selfie_' . $angle . '_' . Str::random(24) . '.' . $ext;
        \Storage::disk('private')->put($relativePath, $binary);

        return $relativePath;
    }

    private function cleanupPrivateFiles(array $paths): void
    {
        foreach ($paths as $path) {
            if ($path && \Storage::disk('private')->exists($path)) {
                \Storage::disk('private')->delete($path);
            }
        }
    }
}
