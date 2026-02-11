<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationDocumentController extends Controller
{
    public function upload(Request $request, string $reference, string $docKey)
    {
        $request->validate([
            'file' => ['required','file','max:10240'], // 10MB
        ]);

        $application = Application::where('reference', $reference)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $doc = ApplicationDocument::where('application_id', $application->id)
            ->where('doc_key', $docKey)
            ->firstOrFail();

        $file = $request->file('file');
        $path = $file->store("vizaflow/applications/{$application->reference}/documents", 'public');

        $doc->update([
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'status' => 'uploaded',
            'uploaded_at' => now(),
            'rejection_reason' => null,
            'validated_at' => null,
            'validated_by_user_id' => null,
        ]);

        // (Optionnel) avancer l’étape documents si tout est uploadé
        // tu pourras faire ça proprement via un service

        return back()->with('success', 'Document envoyé avec succès.');
    }
}
