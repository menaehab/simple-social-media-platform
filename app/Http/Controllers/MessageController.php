<?php

namespace App\Http\Controllers;

use App\Http\Requests\MessageRequest;
use App\Models\Group;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{

    /**
     * Store a newly created resource in storage.
     */
    public function store(MessageRequest $request,Group $group)
    {
        $data = $request->validated();

        $data['user_id'] = auth()->id();
        $data['group_id'] = $group->id;

        Message::create($data);

        return redirect()->route('groups.show', $group);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Message $message)
    {

        if ($message->user_id !== auth()->id()) {
            return redirect()->route('groups.show', $message->group);
        }

        $group = $message->group;
        $message->delete();

        return redirect()->route('groups.show', $group);
    }
}
