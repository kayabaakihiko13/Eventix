<?php

namespace App\Http\Controllers;

use App\Models\Crews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CrewController extends Controller
{
    public function index()
    {
        $crews = Crews::orderByDesc('crew_id')->get();

        return view('admin.add-crew', compact('crews'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:crews,email'],
            'username' => ['required', 'string', 'max:255', 'unique:crews,username'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'number_phone' => ['required', 'string', 'max:30'],
            'identity_file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $path = $request->file('identity_file')->store('identities', 'public');

        Crews::create([
            'firstname' => $validated['firstname'],
            'lastname' => $validated['lastname'],
            'email' => $validated['email'],
            'username' => $validated['username'],
            'password' => $validated['password'],
            'number_phone' => $validated['number_phone'],
            'identity_file_path' => $path,
        ]);

        return redirect()->route('admin.crews.index')->with('success', 'Akun crew berhasil ditambahkan.');
    }

    public function update(Request $request, int $crew_id)
    {
        $crew = Crews::findOrFail($crew_id);

        $validated = $request->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('Crews', 'email')->ignore($crew->crew_id, 'crew_id')],
            'username' => ['required', 'string', 'max:255', Rule::unique('Crews', 'username')->ignore($crew->crew_id, 'crew_id')],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'number_phone' => ['required', 'string', 'max:30'],
            'identity_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $data = [
            'firstname' => $validated['firstname'],
            'lastname' => $validated['lastname'],
            'email' => $validated['email'],
            'username' => $validated['username'],
            'number_phone' => $validated['number_phone'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        if ($request->hasFile('identity_file')) {
            if ($crew->identity_file_path) {
                Storage::disk('public')->delete($crew->identity_file_path);
            }
            $data['identity_file_path'] = $request->file('identity_file')->store('identities', 'public');
        }

        $crew->update($data);

        return redirect()->route('admin.crews.index')->with('success', 'Data crew berhasil diperbarui.');
    }

    public function destroy(int $crew_id)
    {
        $crew = Crews::findOrFail($crew_id);

        if ($crew->identity_file_path) {
            Storage::disk('public')->delete($crew->identity_file_path);
        }

        $crew->delete();

        return redirect()->route('admin.crews.index')->with('success', 'Akun crew berhasil dihapus.');
    }
}
