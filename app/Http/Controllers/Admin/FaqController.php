<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->check() && auth()->user()->isProdi()) {
                return redirect()->route('prodi.dashboard');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $faqs = Faq::orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $nextOrder = ((int) Faq::max('sort_order')) + 1;

        return view('admin.faqs.index', compact('faqs', 'nextOrder'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:5000',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ], [
            'question.required' => 'Pertanyaan FAQ wajib diisi.',
            'question.max' => 'Pertanyaan maksimal 255 karakter.',
            'answer.required' => 'Jawaban FAQ wajib diisi.',
            'answer.max' => 'Jawaban maksimal 5000 karakter.',
        ]);

        $faq = Faq::create([
            'question' => trim($validated['question']),
            'answer' => trim($validated['answer']),
            'sort_order' => $validated['sort_order'] ?? (((int) Faq::max('sort_order')) + 1),
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLogger::log('Tambah FAQ', 'Menambahkan FAQ baru: ' . $faq->question);

        return redirect()->route('admin.faqs.index')
            ->with('success', 'Item FAQ berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $faq = Faq::findOrFail($id);

        // Quick toggle status only
        if ($request->input('action') === 'toggle_status') {
            $faq->update(['is_active' => !$faq->is_active]);

            ActivityLogger::log(
                'Update Status FAQ',
                ($faq->is_active ? 'Mengaktifkan' : 'Menonaktifkan') . ' FAQ: ' . $faq->question
            );

            return redirect()->route('admin.faqs.index')
                ->with('success', 'Status FAQ berhasil diperbarui.');
        }

        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:5000',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ], [
            'question.required' => 'Pertanyaan FAQ wajib diisi.',
            'question.max' => 'Pertanyaan maksimal 255 karakter.',
            'answer.required' => 'Jawaban FAQ wajib diisi.',
            'answer.max' => 'Jawaban maksimal 5000 karakter.',
        ]);

        $faq->update([
            'question' => trim($validated['question']),
            'answer' => trim($validated['answer']),
            'sort_order' => $validated['sort_order'] ?? $faq->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLogger::log('Update FAQ', 'Memperbarui FAQ: ' . $faq->question);

        return redirect()->route('admin.faqs.index')
            ->with('success', 'Item FAQ berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $faq = Faq::findOrFail($id);
        $question = $faq->question;
        $faq->delete();

        ActivityLogger::log('Hapus FAQ', 'Menghapus FAQ: ' . $question);

        return redirect()->route('admin.faqs.index')
            ->with('success', 'Item FAQ berhasil dihapus.');
    }
}
