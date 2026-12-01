<?php

namespace App\Http\Controllers;

use App\Models\CareerSeeker;
use App\Models\CareerSeekerCv;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;

class SeekerCvController extends Controller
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
            return $this->disk()->download($cv->file_path, $cv->original_name);
        }

        return response()
            ->file($this->disk()->path($cv->file_path), ['Content-Type' => 'application/pdf'])
            ->setContentDisposition('inline', $cv->original_name, \Illuminate\Support\Str::ascii($cv->original_name));
    }

    public function download(CareerSeeker $seeker)
    {
        $cv = $this->cvFor($seeker);

        return $this->disk()->download($cv->file_path, $cv->original_name);
    }

    // Upload the first CV or replace the existing one
    public function store(Request $request)
    {
        $request->validate([
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'], // 5 MB
        ]);

        $seeker = Auth::user()->seeker;
        $file   = $request->file('cv');

        $path = $file->store("cvs/{$seeker->seeker_id}", 'local');

        $old = $seeker->cv;

        $seeker->cv()->updateOrCreate(
            ['seeker_id' => $seeker->seeker_id],
            [
                'original_name' => $file->getClientOriginalName(),
                'file_path'     => $path,
                'file_size'     => $file->getSize(),
            ]
        );

        // Delete the old file only after the new one is saved
        if ($old && $old->file_path !== $path) {
            Storage::disk('local')->delete($old->file_path);
        }
        return back()->with('status', 'CV updated.');
    }
}
