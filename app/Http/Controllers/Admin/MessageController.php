<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(): View
    {
        $messages = Message::orderBy('id', 'desc')->get();
        return view('admin.message.index', compact('messages'));
    }

    public function edit(Message $message)
    {
        return view('admin.message.edit', compact('message'));
    }

    public function update_status(Request $request, Message $message)
    {
        $request->validate([
            'status' => 'boolean'
        ]);

        $message->status = $request->status;
        $message->save();
        return to_route('admin.messages.index')->with('flash_message', 'Message updated successfully!');
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return to_route('admin.messages.index')->with('flash_message', 'Message deleted successfully!');
    }
}
