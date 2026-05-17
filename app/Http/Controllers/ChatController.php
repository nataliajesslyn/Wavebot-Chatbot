<?php

namespace App\Http\Controllers;

// ini untuk nerima message dari user
use Illuminate\Http\Request;  

// ini untuk ngirim request ke API Groq
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{

// ini untuk nampilin halaman chat, jadi nanti kita buat view wavebot.blade.php untuk tampilan chatnya
    public function index()
    {
        return view('wavebot');
    }

// ini untuk nerima message dari user, terus ngirim ke API Groq, terus ngambil balasannya dan kirim balik ke frontend
    public function chat(Request $request)
    {

// validasi input dari user, pastiin ada message yang dikirim dan gak terlalu panjang, max cuman 1000 karakter aja
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

// Ini mengirim pesan ke Groq kayak mengetuk pintu Groq dan menunjukkan kunci API Anda sebagai kartu identitas untuk masuk 
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.groq.com/openai/v1/chat/completions', [

// ini model yang kita pakai (bagus buat chat)
            'model' => 'llama-3.3-70b-versatile',
            'messages' => [
                [
                'role'    => 'system',
                // ini seperti memberikan instruksi ke Groq tentang bagaimana seharusnya dia merespons
                'content' => 'You are Wavebot, a friendly and helpful AI assistant. Keep your answers concise and clear.',
                ],
                [
                    'role'    => 'user',
                    'content' => $request->input('message'),
                ],
            ],
            // max_tokens itu batasan seberapa panjang balasan yang bisa dikasih sama Groq 
            'max_tokens'  => 512,
            'temperature' => 0.7,
            // temperature itu buat ngatur seberapa kreatif balasan yang dikasih sama Groq
        ]);

        if ($response->failed()) {
            return response()->json(['reply' => 'Sorry, something went wrong :('], 500);
        }

        $reply = $response->json('choices.0.message.content');
        return response()->json(['reply' => $reply]);
    }
}

