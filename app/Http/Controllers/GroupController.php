<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;
use App\Http\Requests\GroupRequest;

class GroupController extends Controller
{

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('theme.pages.groups.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupRequest $request)
    {
        $data = $request->validated();

        $data['user_id'] = auth()->id();

        Group::create($data);

        return redirect()->route('home')->with('success', 'Group created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Group $group)
    {
        $group = $group->load('messages.user');
        return view('theme.pages.groups.show', compact('group'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Group $group)
    {
        if ($group->user_id !== auth()->id()) {
            return redirect()->route('home');
        }
        return view('theme.pages.groups.update', compact('group'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GroupRequest $request, Group $group)
    {
        if ($group->user_id !== auth()->id()) {
            return redirect()->route('home');
        }
        $data = $request->validated();

        $group->update($data);

        return redirect()->route('groups.show', $group)->with('success', 'Group updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Group $group)
    {
        if ($group->user_id !== auth()->id()) {
            return redirect()->route('home');
        }

        $group->delete();

        return redirect()->route('home')->with('success', 'Group deleted successfully.');
    }
}
