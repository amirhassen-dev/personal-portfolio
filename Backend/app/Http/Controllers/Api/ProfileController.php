<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExperienceRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Experience;
use App\Models\ProfileSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProfileController extends Controller
{
    /**
     * Get Complete Portfolio Profile & Settings (Zero Hardcoding)
     */
    public function index(): JsonResponse
    {
        $profile = ProfileSetting::first();
        $experiences = Experience::orderBy('sort_order', 'asc')->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'profile' => $profile,
                'experiences' => $experiences,
            ],
        ]);
    }

    /**
     * Admin: Update Profile Settings & Stats
     */
    public function update(ProfileUpdateRequest $request): JsonResponse
    {
        $profile = ProfileSetting::first() ?? new ProfileSetting();
        $validated = $request->validated();

        $profile->fill($validated);
        $profile->save();

        return response()->json([
            'status' => 'success',
            'message' => 'የግል መረጃ እና ማስተካከያዎች ተሻሽለዋል (Profile settings updated successfully)',
            'data' => $profile->fresh(),
        ]);
    }

    /**
     * Admin: Store experience
     */
    public function storeExperience(ExperienceRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $exp = Experience::create($validated);

        return response()->json([
            'message' => 'ልምድ በተሳካ ሁኔታ ተመዝግቧል (Experience added)',
            'data' => $exp,
        ], 201);
    }

    /**
     * Admin: Update experience
     */
    public function updateExperience(ExperienceRequest $request, int $id): JsonResponse
    {
        $exp = Experience::findOrFail($id);
        $validated = $request->validated();
        $exp->update($validated);

        return response()->json([
            'message' => 'ልምድ ተሻሽሏል (Experience updated)',
            'data' => $exp,
        ]);
    }

    /**
     * Admin: Delete experience
     */
    public function destroyExperience(int $id): JsonResponse
    {
        $exp = Experience::findOrFail($id);
        $exp->delete();

        return response()->json([
            'message' => 'ልምድ ተሰርዟል (Experience deleted)',
        ]);
    }

    /**
     * FR-06: Download / Preview CV (PDF)
     */
    public function downloadCv(Request $request): BinaryFileResponse|JsonResponse|\Illuminate\Http\RedirectResponse
    {
        $profile = ProfileSetting::first();
        $downloadFilename = ($profile && $profile->developer_name ? \Illuminate\Support\Str::slug($profile->developer_name) : 'Full-Stack-Developer') . '-CV.pdf';
        $forceDownload = $request->boolean('download');

        if ($profile && ! empty($profile->cv_url)) {
            $cvUrl = $profile->cv_url;
            if (str_contains($cvUrl, '/storage/')) {
                $relativePath = \Illuminate\Support\Str::after($cvUrl, '/storage/');
                $customPath = storage_path('app/public/' . $relativePath);
                if (file_exists($customPath)) {
                    if ($forceDownload) {
                        return response()->download($customPath, $downloadFilename, [
                            'Content-Type' => 'application/pdf',
                        ]);
                    }
                    return response()->file($customPath, [
                        'Content-Type' => 'application/pdf',
                        'Content-Disposition' => 'inline; filename="' . $downloadFilename . '"',
                    ]);
                }
            } elseif (filter_var($cvUrl, FILTER_VALIDATE_URL)) {
                return redirect()->away($cvUrl);
            }
        }

        // Dynamically generate a rich, professional Resume from MySQL database data (No blank white page)
        $skills = \App\Models\Skill::orderBy('sort_order', 'asc')->pluck('name')->toArray();
        $experiences = \App\Models\Experience::where('type', 'career')->orderBy('sort_order', 'asc')->get()->toArray();
        $education = \App\Models\Experience::where('type', 'education')->orderBy('sort_order', 'asc')->get()->toArray();

        $cvData = [
            'name' => $profile->developer_name ?? 'Senior Full-Stack Developer',
            'tagline' => $profile->tagline ?? 'FULL-STACK DEVELOPER // SPECIALIST',
            'email' => $profile->email ?? 'hello@developer.com',
            'github' => $profile->github_url ?? 'https://github.com/developer',
            'linkedin' => $profile->linkedin_url ?? 'https://linkedin.com/in/developer',
            'bio' => $profile->about_bio ?? ($profile->hero_subtitle ?? 'Experienced Full-Stack Developer specializing in high-concurrency Laravel APIs, resilient MySQL database schemas, and reactive Vue 3 user interfaces.'),
            'skills' => !empty($skills) ? $skills : ['Laravel', 'Vue.js', 'MySQL', 'Tailwind CSS', 'Docker', 'Redis', 'PHP', 'JavaScript'],
            'experiences' => $experiences,
            'education' => $education,
        ];

        $pdfBinary = \App\Services\CvGeneratorService::generatePdf($cvData);
        $path = storage_path('app/public/cv/developer-cv.pdf');
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0777, true);
        }
        file_put_contents($path, $pdfBinary);

        if ($forceDownload) {
            return response()->download($path, $downloadFilename, [
                'Content-Type' => 'application/pdf',
            ]);
        }

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $downloadFilename . '"',
        ]);
    }
}
