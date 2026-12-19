<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\CulturalEntry;
use App\Models\Motif;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Proverb;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DesktopController extends Controller
{
    public function landing(): View
    {
        $materi = json_decode(file_get_contents(resource_path('data/minangkabau.json')), true);
        return view('landing', [
            'materi' => $materi,
            'profile' => Profile::query()->first(),
        ]);
    }

    public function index(): View
    {
        $proverbCount = Proverb::count();
        $proverb = null;
        if ($proverbCount > 0) {
            $index = ((int) now()->format('z')) % $proverbCount;
            $proverb = Proverb::query()->orderBy('id')->skip($index)->first();
        }

        $materi = json_decode(file_get_contents(resource_path('data/minangkabau.json')), true);

        return view('desktop', [
            'profile' => Profile::query()->first(),
            'projects' => Project::query()->orderBy('sort_order')->get(),
            'socialLinks' => SocialLink::query()->orderBy('sort_order')->get(),
            'motifs' => Motif::query()->orderBy('nama')->get(),
            'culturalEntries' => CulturalEntry::query()->orderBy('kategori')->orderBy('judul')->get(),
            'categories' => CulturalEntry::kategoriOptions(),
            'proverb' => $proverb,
            'materi' => $materi,
        ]);
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::create($validated);

        return back()->with('contact_success', 'Pesan terkirim! Terima kasih sudah menyapa.');
    }
}
