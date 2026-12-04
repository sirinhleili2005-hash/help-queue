<article class="ticket">
    <strong>{{ $ticket->name }}</strong>

    <a class="topic" href="{{ route('topics.show', $ticket->topic) }}">
        {{ $ticket->topic->name }}
    </a>

    <p>{{ $ticket->description }}</p>
    <p>Status: {{ $ticket->status }}</p>
    <a href="{{ route('tickets.show', $ticket) }}">Details</a>
</article>