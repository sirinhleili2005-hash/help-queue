<article class="ticket">
    <strong>{{ $ticket->name }}</strong>
    <span class="topic">{{ $ticket->topic->name }}</span>
    <p>{{ $ticket->description }}</p>
    <p>Status: {{ $ticket->status }}</p>
    <a href="{{ route('tickets.show', $ticket) }}">Details</a>
</article>