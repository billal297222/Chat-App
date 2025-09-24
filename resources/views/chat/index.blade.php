<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Chat with User {{ $userId }}
        </h2>
    </x-slot>

    <div class="container mx-auto py-6">
        <div id="messages" class="mb-4 border p-4 h-96 overflow-y-scroll bg-gray-50">
            @foreach($messages as $msg)
                <p class="{{ $msg->sender_id == auth()->id() ? 'text-right text-blue-600' : 'text-left text-gray-800' }}">
                    <strong>{{ $msg->sender_id == auth()->id() ? 'You' : 'User '.$msg->sender_id }}:</strong>
                    {{ $msg->message }}
                </p>
            @endforeach
        </div>

        <form id="chat-form" class="flex gap-2">
            @csrf
            <input type="text" id="message" class="border p-2 w-full rounded" placeholder="Type a message">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Send</button>
        </form>
    </div>

    <script>
        const userId = "{{ $userId }}";

        // Listen for new messages
        window.Echo.private(`chat.${userId}`)
            .listen('MessageSent', (e) => {
                let msgDiv = document.getElementById('messages');
                msgDiv.innerHTML += `<p class="${e.message.sender_id == {{ auth()->id() }} ? 'text-right text-blue-600' : 'text-left text-gray-800'}">
                    <strong>${e.message.sender_id == {{ auth()->id() }} ? 'You' : 'User '+e.message.sender_id}:</strong>
                    ${e.message.message}</p>`;
                msgDiv.scrollTop = msgDiv.scrollHeight;
            });

        // Send message
        document.getElementById('chat-form').addEventListener('submit', function(e){
            e.preventDefault();
            let msg = document.getElementById('message').value;

            fetch(`/chat/${userId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message: msg })
            });

            document.getElementById('message').value = '';
        });
    </script>
</x-app-layout>
