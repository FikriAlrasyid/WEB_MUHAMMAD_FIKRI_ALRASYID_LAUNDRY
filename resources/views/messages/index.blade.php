@extends('layouts.app')

@section('title', 'Pesan Obrolan')

@section('styles')
<style>
    .chat-container {
        display: flex;
        height: 600px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    
    /* Left Panel: Contacts list */
    .chat-sidebar {
        width: 320px;
        border-right: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        background: #f8fafc;
    }
    
    .chat-sidebar-header {
        padding: 1.25rem;
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 700;
        color: #0f172a;
    }
    
    .chat-user-list {
        flex: 1;
        overflow-y: auto;
    }
    
    .chat-user-item {
        display: flex;
        align-items: center;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
        transition: all 0.2s ease;
        position: relative;
    }
    
    .chat-user-item:hover {
        background-color: #f1f5f9;
    }
    
    .chat-user-item.active {
        background-color: #e0e7ff;
        border-left: 4px solid var(--primary-color);
    }
    
    .chat-user-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background-color: #6366f1;
        color: #ffffff;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        margin-right: 12px;
        box-shadow: 0 2px 4px rgba(99, 102, 241, 0.1);
    }
    
    .chat-user-details {
        flex: 1;
        min-width: 0;
    }
    
    .chat-user-name {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 2px;
        font-size: 0.95rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .chat-user-role {
        font-size: 0.75rem;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.5px;
        font-weight: 700;
    }
    
    /* Right Panel: Chat room */
    .chat-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: #ffffff;
    }
    
    .chat-main-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
        display: flex;
        align-items: center;
    }
    
    .chat-history-container {
        flex: 1;
        padding: 1.5rem;
        overflow-y: auto;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    
    /* Chat Bubbles */
    .chat-bubble {
        max-width: 70%;
        padding: 0.75rem 1.1rem;
        border-radius: 16px;
        font-size: 0.92rem;
        line-height: 1.45;
        position: relative;
        word-wrap: break-word;
        box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    }
    
    .chat-bubble-sent {
        align-self: flex-end;
        background-color: var(--primary-color);
        color: #ffffff;
        border-bottom-right-radius: 4px;
    }
    
    .chat-bubble-received {
        align-self: flex-start;
        background-color: #ffffff;
        color: #1e293b;
        border-bottom-left-radius: 4px;
        border: 1px solid #e2e8f0;
    }
    
    .chat-time {
        font-size: 0.7rem;
        margin-top: 4px;
        display: block;
        text-align: right;
    }
    
    .chat-bubble-sent .chat-time {
        color: rgba(255,255,255,0.7);
    }
    
    .chat-bubble-received .chat-time {
        color: #94a3b8;
    }
    
    .chat-input-area {
        padding: 1.25rem 1.5rem;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
    }
    
    /* Placeholder state */
    .chat-placeholder {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
        color: #94a3b8;
        text-align: center;
        padding: 2rem;
    }
    
    .chat-placeholder i {
        font-size: 4rem;
        color: #cbd5e1;
        margin-bottom: 1.25rem;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <h3 class="fw-bold text-dark mb-0">Pesan Obrolan (Internal Chat)</h3>
        <p class="text-muted">Komunikasi internal antar operator, admin, dan pimpinan</p>
    </div>
</div>

<div class="chat-container">
    <!-- Sidebar Left -->
    <div class="chat-sidebar">
        <div class="chat-sidebar-header">
            <i class="fa-solid fa-users-viewfinder me-2 text-indigo"></i> Kontak Tersedia
        </div>
        
        <div class="chat-user-list">
            @forelse ($users as $user)
                <a href="{{ route('messages.index', ['user_id' => $user->id]) }}" class="chat-user-item {{ ($activeUser && $activeUser->id === $user->id) ? 'active' : '' }}">
                    <div class="chat-user-avatar" style="background-color: {{ $user->role === 'admin' ? '#0f172a' : ($user->role === 'pimpinan' ? '#0ea5e9' : '#6366f1') }};">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    
                    <div class="chat-user-details">
                        <div class="chat-user-name">{{ $user->name }}</div>
                        <span class="chat-user-role badge {{ $user->role === 'admin' ? 'bg-dark' : ($user->role === 'pimpinan' ? 'bg-info' : 'bg-primary') }}">
                            {{ $user->role }}
                        </span>
                    </div>
                    
                    @if ($user->unread_count > 0)
                        <span class="badge bg-danger rounded-pill position-absolute" style="right: 1.5rem; top: 1.8rem; font-size: 0.75rem; padding: 0.25em 0.6em;">
                            {{ $user->unread_count }}
                        </span>
                    @endif
                </a>
            @empty
                <div class="p-4 text-center text-muted">
                    <i class="fa-solid fa-circle-question fs-2 mb-2 d-block text-slate-300"></i> Tidak ada kontak tersedia.
                </div>
            @endforelse
        </div>
    </div>
    
    <!-- Main Right Panel -->
    <div class="chat-main">
        @if ($activeUser)
            <!-- Header chat with user details -->
            <div class="chat-main-header">
                <div class="chat-user-avatar" style="background-color: {{ $activeUser->role === 'admin' ? '#0f172a' : ($activeUser->role === 'pimpinan' ? '#0ea5e9' : '#6366f1') }}; width: 38px; height: 38px; font-size: 0.95rem; margin-right: 10px;">
                    {{ strtoupper(substr($activeUser->name, 0, 1)) }}
                </div>
                <div>
                    <h6 class="fw-bold mb-0 text-dark">{{ $activeUser->name }}</h6>
                    <small class="text-muted" style="font-size: 0.75rem; text-transform: uppercase;">{{ $activeUser->role }} &bull; {{ $activeUser->email }}</small>
                </div>
            </div>
            
            <!-- Chat history messages bubble list -->
            <div class="chat-history-container" id="chatHistory">
                @forelse ($messages as $msg)
                    <div class="chat-bubble {{ $msg->sender_id === auth()->id() ? 'chat-bubble-sent' : 'chat-bubble-received' }}">
                        <div>{{ $msg->message }}</div>
                        <span class="chat-time">{{ $msg->created_at->format('H:i') }} WIB</span>
                    </div>
                @empty
                    <div class="my-auto text-center text-muted py-5">
                        <i class="fa-regular fa-comments fs-1 mb-2 d-block text-slate-300"></i> Belum ada percakapan. Kirim pesan pertama Anda!
                    </div>
                @endforelse
            </div>
            
            <!-- Input area form -->
            <div class="chat-input-area">
                <form action="{{ route('messages.store') }}" method="POST" id="chatForm" class="d-flex gap-2">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $activeUser->id }}">
                    <input type="text" name="message" id="messageInput" class="form-control py-2 px-3" placeholder="Tulis pesan internal Anda di sini..." autocomplete="off" required>
                    <button type="submit" class="btn btn-premium px-4">
                        Kirim <i class="fa-solid fa-paper-plane ms-1"></i>
                    </button>
                </form>
            </div>
        @else
            <!-- Placeholder state -->
            <div class="chat-placeholder">
                <i class="fa-regular fa-comments"></i>
                <h5 class="fw-bold text-dark mb-1">Ruang Obrolan Laundry</h5>
                <p class="text-muted mb-0" style="max-width: 320px;">Silakan pilih salah satu rekan kerja di sebelah kiri untuk melihat percakapan atau mengirim pesan baru.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Auto scroll to bottom of chat history
        var chatHistory = document.getElementById('chatHistory');
        if (chatHistory) {
            chatHistory.scrollTop = chatHistory.scrollHeight;
        }

        // Keep input focused
        var $msgInput = $('#messageInput');
        if ($msgInput.length > 0) {
            $msgInput.focus();
        }
    });
</script>
@endsection
