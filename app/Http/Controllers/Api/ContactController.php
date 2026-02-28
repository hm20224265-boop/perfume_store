<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    // إرسال رسالة
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();

        $contact = Contact::create([
            'name' => $user->name,
            'email' => $user->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'user_id' => $user->id,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Message sent successfully!',
            'data' => $contact
        ]);
    }

    // جلب رسائل المستخدم فقط
    public function myMessages(Request $request)
    {
        $user = $request->user();

        $messages = Contact::where('user_id', $user->id)->get();

        return response()->json([
            'status' => true,
            'data' => $messages
        ]);
    }
}
