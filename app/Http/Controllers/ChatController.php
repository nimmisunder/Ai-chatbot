<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $message = $request->message;

        $endpoint = env('AZURE_OPENAI_ENDPOINT') .
            "/openai/deployments/" . env('AZURE_OPENAI_DEPLOYMENT') .
            "/chat/completions?api-version=" . env('AZURE_OPENAI_VERSION');

        $data = [
            "messages" => [
                ["role" => "system", "content" => "You are a helpful assistant."],
                ["role" => "user", "content" => $message]
            ],
            "max_tokens" => 200,
            "temperature" => 0.7
        ];

        $ch = curl_init($endpoint);

        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "api-key: " . env('AZURE_OPENAI_KEY')
        ]);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        curl_close($ch);

        $response = json_decode($response, true);

        return response()->json($response['choices'][0]['message']['content']);
    }
}