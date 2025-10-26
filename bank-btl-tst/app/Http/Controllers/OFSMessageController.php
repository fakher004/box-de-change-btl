<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class OFSMessageController extends Controller
{
    public function save(Request $request)
    {
        $request->validate([
            'type' => 'required|in:achat,vente',
            'message' => 'required|string',
        ]);

        $folder = public_path('MSG_OFS/' . $request->type);
        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        $filename = 'ofs_' . now()->format('Ymd_His') . '.txt';
        File::put("$folder/$filename", $request->message);

        return redirect()->back()->with('success', "Message OFS sauvegardé : $filename");
    }

    public function index($type)
    {
        $folder = public_path('MSG_OFS/' . $type);
        $files = File::exists($folder) ? File::files($folder) : [];

        return view('ofs.list', compact('files', 'type'));
    }

    public function show($type, $filename)
    {
        $path = public_path("MSG_OFS/$type/$filename");
        if (!File::exists($path)) {
            abort(404);
        }

        $content = File::get($path);
        return response("<pre>$content</pre>");
    }

    public function resend($type, $filename)
    {
        $path = public_path("MSG_OFS/$type/$filename");
        if (!File::exists($path)) {
            return response()->json(['error' => 'Fichier non trouvé'], 404);
        }

        $message = File::get($path);
        $response = $this->sendOFSMessage($message, '127.0.0.1', 12345); // à adapter avec IP de T24

        return response()->json(['response' => $response]);
    }

    private function sendOFSMessage(string $message, string $host, int $port): string
    {
        $socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
        if (!$socket) {
            return "Erreur socket : " . socket_strerror(socket_last_error());
        }

        if (!socket_connect($socket, $host, $port)) {
            return "Erreur de connexion : " . socket_strerror(socket_last_error($socket));
        }

        socket_write($socket, $message, strlen($message));
        $response = '';
        while ($out = socket_read($socket, 2048)) {
            $response .= $out;
        }

        socket_close($socket);
        return $response;
    }
}
