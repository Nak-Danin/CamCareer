<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Models\CareerSeeker;
use App\Models\CareerSeekerCv;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CvController extends Controller
{
    private function disk(): FilesystemAdapter
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        return $disk;
    }

    private function cvFor(CareerSeeker $seeker): CareerSeekerCv
    {
        $cv = $seeker->cv;
        abort_unless($cv && $this->disk()->exists($cv->file_path), 404);

        return $cv;
    }

    public function view(CareerSeeker $seeker)
    {
        $cv = $this->cvFor($seeker);

        if ($cv->extension !== 'pdf') {
            return $this->disk()->download(
                $cv->file_path,
                $cv->original_name
            );
        }

        return response()->file(
            $this->disk()->path($cv->file_path),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.
                    Str::ascii($cv->original_name).'"',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    public function download(CareerSeeker $seeker)
    {
        $cv = $this->cvFor($seeker);

        return $this->disk()->download($cv->file_path, $cv->original_name);
    }

    // Upload the first CV or replace the existing one
    public function store(Request $request)
    {
        // Non-seeker accounts (e.g. company users) have no seeker profile
        $seeker = $request->user()->seeker;
        abort_unless($seeker, 403);
        Gate::authorize('manageCv', $seeker);

        $request->validate([
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'], // 5 MB
        ]);

        $file = $request->file('cv');
        $path = $file->store("cvs/{$seeker->seeker_id}", 'local');
        $old = $seeker->cv;

        try {
            $seeker->cv()->updateOrCreate(
                ['seeker_id' => $seeker->seeker_id],
                [
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_size' => $file->getSize(),
                ]
            );
        } catch (\Throwable $e) {
            // Don't leave an orphaned upload behind if the DB write fails
            $this->disk()->delete($path);
            throw $e;
        }

        // Delete the old file only after the new one is saved
        if ($old && $old->file_path !== $path) {
            $this->disk()->delete($old->file_path);
        }

        return back()->with('success', 'CV updated successfully.');
    }
}
