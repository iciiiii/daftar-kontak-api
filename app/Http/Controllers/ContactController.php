<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ContactController extends Controller
{
    // ================= WEB METHODS (BLADE) - JANGAN DIUBAH =================
    
    public function index(Request $request)
    {
        $query = Contact::where('user_id', auth()->id());

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', $search . '%')
                  ->orWhere('nama', 'like', '%' . $search . '%')
                  ->orWhere('no_hp', 'like', $search . '%');
            });
        }

        $contacts = $query->get();
        return view('welcome', compact('contacts')); // ✅ Tetap return view untuk web
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required',
            'telepon' => 'required'
        ]);

        Contact::create([
            'user_id' => auth()->id(),
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->telepon,
            'alamat' => $request->alamat
        ]);

        return back(); // ✅ Tetap return redirect untuk web
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();
        return redirect('/welcome')->with('success', 'Contact berhasil dihapus!');
    }

    public function edit($id)
    {
        $contact = Contact::findOrFail($id);
        return view('edit', compact('contact'));
    }

    public function update(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);
        $contact->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->telepon,
            'alamat' => $request->alamat
        ]);
        return redirect('/welcome');
    }

    // ================= API METHODS (JSON) - TAMBAHKAN INI =================

    // 🔹 GET ALL CONTACTS (API)
    public function apiIndex(Request $request)
    {
        $query = Contact::where('user_id', auth()->id());

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $contacts = $query->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Data contacts retrieved',
            'data' => $contacts
        ], 200);
    }

    // 🔹 STORE CONTACT (API)
    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'no_hp' => 'required',
            'alamat' => 'required|string'
        ]);

        $contact = Contact::create([
            'user_id' => auth()->id(),
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat']
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Contact berhasil ditambahkan',
            'data' => $contact
        ], 201);
    }

    // 🔹 SHOW CONTACT BY ID (API)
    public function apiShow($id)
    {
        $contact = Contact::where('user_id', auth()->id())->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $contact
        ], 200);
    }

    // 🔹 UPDATE CONTACT (API)
    public function apiUpdate(Request $request, $id)
    {
        $contact = Contact::where('user_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email',
            'no_hp' => 'sometimes|required',
            'alamat' => 'sometimes|required|string'
        ]);

        $contact->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Contact berhasil diupdate',
            'data' => $contact
        ], 200);
    }

    // 🔹 DELETE CONTACT (API)
    public function apiDestroy($id)
    {
        $contact = Contact::where('user_id', auth()->id())->findOrFail($id);
        $contact->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Contact berhasil dihapus'
        ], 200);
    }
}