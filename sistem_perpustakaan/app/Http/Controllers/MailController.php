<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use App\Models\User;

class MailController extends Controller
{
    public function index()
    {
        return view('mail-form');
    }

    public function sendWelcomeEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'name' => 'required|string|max:255',
        ]);

        // Create or find user
        $user = User::firstOrCreate(
            ['email' => $request->email],
            [
                'name' => $request->name,
                'password' => bcrypt('default_password')
            ]
        );

        // Send email
        Mail::to($request->email)->send(new WelcomeEmail($user));

        return response()->json(['message' => 'Email sent successfully!']);
    }

    public function sendBulkEmails()
    {
        $users = User::all();

        foreach ($users as $user) {
            Mail::to($user->email)->send(new WelcomeEmail($user));
        }

        return response()->json(['message' => 'Bulk emails sent successfully!']);
    }
    
    public function createDemoUsers()
    {
        // Membuat demo user untuk testing
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password')
        ]);
        
        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => bcrypt('password')
        ]);
        
        return response()->json(['message' => 'Demo users created!']);
    }
}