<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscribersController extends Controller
{
    public function index()
    {
        $subscribers = Subscriber::latest()->paginate(5);
        return view('subscribers.index', compact('subscribers'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        return view('subscribers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'SubscriberEmail' => 'required|email|unique:tblsubscribers',
        ]);

        Subscriber::create($request->all());
        return redirect()->route('subscribers.index')
            ->with('success', 'Subscriber added successfully!');
    }

    public function show(Subscriber $subscriber)
    {
        return view('subscribers.show', compact('subscriber'));
    }

    public function edit(Subscriber $subscriber)
    {
        return view('subscribers.edit', compact('subscriber'));
    }

    public function update(Request $request, Subscriber $subscriber)
    {
        $request->validate([
            'SubscriberEmail' => 'required|email|unique:tblsubscribers,SubscriberEmail,' . $subscriber->id,
        ]);

        $subscriber->update($request->all());
        return redirect()->route('subscribers.index')
            ->with('success', 'Subscriber updated successfully!');
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();
        return redirect()->route('subscribers.index')
            ->with('success', 'Subscriber deleted successfully!');
    }
}
