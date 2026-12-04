<?php

namespace App\Http\Controllers;

use App\Models\Topic;

class TopicController extends Controller
{
    public function show(Topic $topic)
    {
        $tickets = $topic->tickets()
            ->latest()
            ->get();

        return view('topics.show', [
            'topic' => $topic,
            'tickets' => $tickets,
        ]);
    }
}
