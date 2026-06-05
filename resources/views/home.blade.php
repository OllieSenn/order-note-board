<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noteboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, sans-serif; background: #f5f5f5; color: #111; }
        h1 { font-size: 22px; font-weight: 500; margin-bottom: 1.5rem; }

        .form-card {
            background: #fff;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            padding: 1.25rem;
            margin-bottom: 2rem;
        }
     
        .fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 10px;
        }
        .fields input, textarea {
            width: 100%;
            padding: 8px 10px;
            font-size: 14px;
            font-family: inherit;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: #fff;
            color: #111;
        }
        textarea {
            width: 100%;
            resize: vertical;
            min-height: 72px;
            padding: 8px 10px;
            font-size: 14px;
            font-family: inherit;
            border: 1px solid #ddd;
            border-radius: 6px;
        }
        
        button[type=submit] {
            margin-top: 10px;
            padding: 8px 18px;
            font-size: 14px;
            font-family: inherit;
            background: #111;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button[type=submit]:hover { opacity: 0.8; }

        .notes-list { display: flex; flex-direction: column; gap: 10px; }
        .note {
            background: #fff;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            padding: 1rem 1.25rem;
        }
        .note-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }
        .order {
            font-size: 13px;
            font-weight: 500;
            background: #f5f5f5;
            padding: 2px 8px;
            border-radius: 4px;
            border: 1px solid #e5e5e5;
        }
        .meta { font-size: 12px; color: #aaa; }
        .message { font-size: 14px; line-height: 1.5; margin-bottom: 4px; }
        .author { font-size: 12px; color: #666; }
        .empty { text-align: center; padding: 2rem; color: #aaa; font-size: 14px; }
        .error { font-size: 13px; color: #cc0000; margin-top: 6px; }
    </style>
</head>
<body>
    <div class="page">
        <h1>Noteboard</h1>

        <div class="form-card">
            <h2>Add a note</h2>
            <div class="fields">
                <input id="order_number" placeholder="Order number (e.g. ORD-1042)" />
                <input id="author" placeholder="Your name" />
            </div>
            <textarea id="message" placeholder="Write your note..."></textarea>
            <button type="submit" onclick="submitNote()">Post note</button>
            <div class="error" id="error"></div>
        </div>

        <div class="notes-list" id="notes-list">
            <div class="empty">Loading notes...</div>
        </div>
    </div>

    <script>
        //storing end point so it doesn't need to be typed out again
        const API = '/api/notes';
        //timestamp for created_at
        function timeAgo(dateStr) {
        const date = new Date(dateStr);
        return date.toLocaleString('en-GB', {
        day: '2-digit', month: 'short', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
        });
        }
        //builds html for the list of notes
        function renderNotes(notes) {
            const list = document.getElementById('notes-list');
            if (!notes.length) {
                list.innerHTML = '<div class="empty">No notes yet.</div>';
                return;
            }
            list.innerHTML = notes.map(n => `
                <div class="note">
                    <div class="note-header">
                        <span class="order">${n.order_number}</span>
                        <span class="meta">${timeAgo(n.created_at)}</span>
                    </div>
                    <p class="message">${n.message}</p>
                    <p class="author">— ${n.author}</p>
                </div>
            `).join('');
        }
        //fetches notes from the API
        async function loadNotes() {
            try {
                const res = await fetch(API);
                const data = await res.json();
                renderNotes(data);
            } catch {
                document.getElementById('notes-list').innerHTML =
                    '<div class="empty">Could not load notes. Is the server running?</div>';
            }
        }
        //posts a new note
        async function submitNote() {
            const order_number = document.getElementById('order_number').value.trim();
            const author = document.getElementById('author').value.trim();
            const message = document.getElementById('message').value.trim();
            const err = document.getElementById('error');

            if (!order_number || !author || !message) {
                err.textContent = 'All fields are required.';
                return;
            }
            err.textContent = '';

            try {
                const res = await fetch(API, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ order_number, author, message })
                });
                if (!res.ok) {
                    err.textContent = 'Failed to post note.';
                    return;
                }
                document.getElementById('order_number').value = '';
                document.getElementById('author').value = '';
                document.getElementById('message').value = '';
                loadNotes();
            } catch {
                err.textContent = 'Could not connect to server.';
            }
        }

        loadNotes();
    </script>
</body>
</html>