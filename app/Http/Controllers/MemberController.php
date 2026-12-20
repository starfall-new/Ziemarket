<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        return view('members.index');
    }

    public function apiData(): JsonResponse
    {
        $members = Member::latest()->get();

        return response()->json($members);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:50', 'unique:members,code'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:members,email'],
            'phone' => ['nullable', 'string', 'max:25'],
            'address' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        if (empty($validated['code'])) {
            $validated['code'] = $this->generateUniqueCode();
        }

        Member::create($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member berhasil ditambahkan.');
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('members', 'code')->ignore($member->id)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('members', 'email')->ignore($member->id)],
            'phone' => ['nullable', 'string', 'max:25'],
            'address' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        $member->update($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member berhasil diperbarui.');
    }

    public function destroy(Request $request, Member $member): JsonResponse|RedirectResponse
    {
        $member->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Member berhasil dihapus.',
            ]);
        }

        return redirect()
            ->route('members.index')
            ->with('success', 'Member berhasil dihapus.');
    }

    private function generateUniqueCode(): string
    {
        $nextNumber = (Member::max('id') ?? 0) + 1;

        do {
            $code = 'MBR-'.str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Member::where('code', $code)->exists());

        return $code;
    }
}
