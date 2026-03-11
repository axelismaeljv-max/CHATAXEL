<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChatAxel</title>
    <style>
        /* ============================================================
           BASE
        ============================================================ */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --bg:         #07071a;
            --surface:    #0c0c24;
            --surface2:   #12122a;
            --surface3:   #1a1a38;
            --border:     rgba(255,255,255,0.07);
            --accent:     #2AABEE;
            --accent-dim: rgba(42,171,238,0.15);
            --accent-glow:rgba(42,171,238,0.25);
            --own-bubble: rgba(42,171,238,0.18);
            --own-border: rgba(42,171,238,0.32);
            --text:       #e8e8f0;
            --muted:      #7a7a9a;
            --radius:     14px;
            --shadow:     0 12px 40px rgba(0,0,0,0.55);
        }

        html, body {
            height: 100%;
            overflow: hidden;
            background: var(--bg);
            color: var(--text);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body::before {
            content: '';
            position: fixed; inset: 0; pointer-events: none; z-index: 0;
            background:
                radial-gradient(ellipse at 10% 15%, rgba(42,171,238,0.07) 0%, transparent 50%),
                radial-gradient(ellipse at 90% 85%, rgba(42,171,238,0.04) 0%, transparent 50%);
        }

        /* ============================================================
           APP LAYOUT
        ============================================================ */
        .app {
            position: relative; z-index: 1;
            height: 100dvh;
            display: flex; flex-direction: column;
        }

        /* ============================================================
           TOPBAR
        ============================================================ */
        .topbar {
            flex-shrink: 0;
            display: flex; align-items: center; gap: 12px;
            height: 54px; padding: 0 20px;
            background: rgba(7,7,26,0.94);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
            animation: slideDown 0.45s cubic-bezier(0.22,1,0.36,1) both;
        }

        @keyframes slideDown {
            from { opacity:0; transform:translateY(-14px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .brand {
            font-size: 0.8rem; font-weight: 800;
            letter-spacing: 1.6px; text-transform: uppercase;
            color: var(--accent);
        }

        .topbar-sep { width:1px; height:18px; background:var(--border); }

        .topbar-spacer { flex: 1; }

        .user-pill {
            display: flex; align-items: center; gap: 8px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 4px 12px 4px 5px;
            cursor: pointer; transition: all 0.15s;
            font-size: 0.8rem; color: var(--muted);
        }
        .user-pill:hover { border-color: var(--accent); color: var(--text); }

        .user-pill .mini-av {
            width: 26px; height: 26px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.7rem; font-weight: 700; color: #fff; flex-shrink: 0;
        }

        .topbar-btn {
            width: 34px; height: 34px; border-radius: 8px;
            background: transparent; border: 1px solid var(--border);
            color: var(--muted); cursor: pointer; display: flex;
            align-items: center; justify-content: center; transition: all .15s;
        }
        .topbar-btn:hover { border-color: rgba(239,68,68,.4); color: #ef4444; }
        .topbar-btn.info-btn:hover { border-color: var(--accent); color: var(--accent); }

        /* ============================================================
           CHAT MAIN AREA
        ============================================================ */
        .chat-main {
            flex: 1; overflow: hidden;
            display: flex; justify-content: center;
            padding: 0;
        }

        .chat-window {
            flex: 1; max-width: 860px; width: 100%;
            display: flex; flex-direction: column;
            animation: fadeUp 0.5s cubic-bezier(0.22,1,0.36,1) 0.06s both;
        }

        @keyframes fadeUp {
            from { opacity:0; transform:translateY(16px); }
            to   { opacity:1; transform:translateY(0); }
        }

        /* ============================================================
           CHAT HEADER
        ============================================================ */
        .chat-header {
            flex-shrink: 0;
            display: flex; align-items: center; gap: 12px;
            padding: 12px 20px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        .ch-avatar {
            width: 42px; height: 42px; border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), #1a7ab0);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; font-size: 1.2rem;
        }

        .ch-info { flex: 1; }
        .ch-name { font-size: 0.93rem; font-weight: 700; }
        .ch-sub  {
            font-size: 0.72rem; color: var(--accent);
            display: flex; align-items: center; gap: 5px; margin-top: 1px;
        }
        .online-dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 5px var(--accent);
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%,100% { opacity:1; transform:scale(1); }
            50%      { opacity:.6; transform:scale(.8); }
        }

        /* ============================================================
           MESSAGES AREA
        ============================================================ */
        .messages-wrap {
            flex: 1; overflow-y: auto;
            padding: 16px 16px 8px;
            scroll-behavior: smooth;
            background: var(--bg);
        }

        .messages-wrap::-webkit-scrollbar { width: 5px; }
        .messages-wrap::-webkit-scrollbar-thumb { background:rgba(255,255,255,.08); border-radius:4px; }

        /* DATE SEPARATOR */
        .date-sep {
            display: flex; align-items: center; gap: 12px;
            margin: 18px 0 14px;
        }
        .date-sep::before, .date-sep::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }
        .date-sep span {
            font-size: 0.71rem; color: var(--muted);
            background: var(--surface2); border: 1px solid var(--border);
            padding: 3px 10px; border-radius: 20px; white-space: nowrap;
        }

        /* MESSAGE GROUP */
        .msg-group { margin-bottom: 4px; }
        .msg-group.own  { display: flex; flex-direction: column; align-items: flex-end; }
        .msg-group.other{ display: flex; flex-direction: column; align-items: flex-start; }

        /* MESSAGE ROW */
        .msg-row {
            display: flex; align-items: flex-end; gap: 8px;
            max-width: 72%; margin-bottom: 2px;
        }
        .msg-group.own   .msg-row { flex-direction: row-reverse; }
        .msg-group.other .msg-row { flex-direction: row; }

        /* Consecutive: hide avatar placeholder but keep space */
        .msg-row.no-av .avatar-slot { visibility: hidden; }

        /* AVATAR */
        .avatar-slot {
            width: 34px; height: 34px; border-radius: 50%;
            flex-shrink: 0; display: flex; align-items: center;
            justify-content: center; font-size: 0.78rem; font-weight: 700;
            color: #fff; align-self: flex-end;
        }

        /* BUBBLE */
        .bubble {
            position: relative;
            padding: 9px 13px;
            border-radius: 14px;
            max-width: 100%;
            word-break: break-word;
            line-height: 1.45;
        }

        .msg-group.other .msg-row:first-of-type .bubble {
            border-top-left-radius: 4px;
        }
        .msg-group.other .msg-row:not(:first-of-type) .bubble {
            border-top-left-radius: 4px;
            border-bottom-left-radius: 4px;
        }
        .msg-group.other .msg-row:last-of-type .bubble {
            border-bottom-left-radius: 14px;
        }

        .msg-group.own .msg-row:first-of-type .bubble {
            border-top-right-radius: 4px;
        }
        .msg-group.own .msg-row:not(:first-of-type) .bubble {
            border-top-right-radius: 4px;
            border-bottom-right-radius: 4px;
        }
        .msg-group.own .msg-row:last-of-type .bubble {
            border-bottom-right-radius: 14px;
        }

        /* Own bubble style */
        .msg-group.own .bubble {
            background: var(--own-bubble);
            border: 1px solid var(--own-border);
        }

        /* Other bubble style */
        .msg-group.other .bubble {
            background: var(--surface);
            border: 1px solid var(--border);
        }

        .bubble-name {
            font-size: 0.72rem; font-weight: 700;
            margin-bottom: 4px;
        }

        .bubble-text { font-size: 0.88rem; }

        .bubble-meta {
            display: flex; align-items: center; justify-content: flex-end;
            gap: 4px; margin-top: 5px;
            font-size: 0.68rem; color: var(--muted);
        }

        /* Tail */
        .msg-group.other .msg-row:last-of-type .bubble::after {
            content: '';
            position: absolute; left: -6px; bottom: 6px;
            border: 6px solid transparent;
            border-right-color: var(--surface);
            border-left: none; border-top: none;
        }
        .msg-group.own .msg-row:last-of-type .bubble::after {
            content: '';
            position: absolute; right: -6px; bottom: 6px;
            border: 6px solid transparent;
            border-left-color: var(--own-border);
            border-right: none; border-top: none;
        }

        /* ANIMATION */
        @keyframes bubbleIn {
            from { opacity:0; transform:translateY(8px) scale(.96); }
            to   { opacity:1; transform:translateY(0) scale(1); }
        }
        .msg-row { animation: bubbleIn 0.25s cubic-bezier(0.22,1,0.36,1) both; }

        /* EMPTY STATE */
        .empty-state {
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            height: 100%; color: var(--muted); text-align: center;
            gap: 12px; padding: 20px;
        }
        .empty-state svg { opacity: .2; }
        .empty-state p { font-size: 0.85rem; }

        /* SCROLL TO BOTTOM BUTTON */
        .scroll-fab {
            position: absolute; bottom: 80px; right: 20px;
            width: 40px; height: 40px; border-radius: 50%;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--accent); cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 16px rgba(0,0,0,.5);
            transition: all .2s; z-index: 10;
            opacity: 0; pointer-events: none; transform: translateY(10px);
        }
        .scroll-fab.visible { opacity: 1; pointer-events: all; transform: translateY(0); }
        .scroll-fab:hover { background: var(--accent); color: #fff; }

        .scroll-fab .new-badge {
            position: absolute; top: -4px; right: -4px;
            background: var(--accent); color: #fff;
            font-size: 0.6rem; font-weight: 700;
            min-width: 16px; height: 16px; border-radius: 8px;
            padding: 0 3px; display: flex; align-items: center; justify-content: center;
        }

        /* ============================================================
           INPUT BAR
        ============================================================ */
        .input-bar {
            flex-shrink: 0;
            display: flex; align-items: flex-end; gap: 10px;
            padding: 12px 16px;
            background: var(--surface);
            border-top: 1px solid var(--border);
        }

        .input-bar .my-av {
            width: 34px; height: 34px; border-radius: 50%;
            flex-shrink: 0; display: flex; align-items: center;
            justify-content: center; font-size: 0.78rem;
            font-weight: 700; color: #fff;
            align-self: flex-end; margin-bottom: 3px;
        }

        .input-wrap { flex: 1; position: relative; }

        #msgInput {
            width: 100%; min-height: 42px; max-height: 140px;
            padding: 10px 14px; resize: none; overflow-y: auto;
            background: var(--surface2); border: 1px solid var(--border);
            border-radius: 22px; color: var(--text);
            font-size: 0.9rem; font-family: inherit; line-height: 1.4;
            transition: border-color .2s;
            scrollbar-width: thin;
        }
        #msgInput:focus { outline: none; border-color: var(--accent); }
        #msgInput::placeholder { color: #4a4a6a; }

        .send-btn {
            width: 42px; height: 42px; border-radius: 50%;
            background: var(--accent); border: none; color: #fff;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; transition: all .15s; align-self: flex-end;
        }
        .send-btn:hover { background: #1a8fc4; transform: scale(1.06); }
        .send-btn:disabled { background: var(--surface3); cursor: not-allowed; transform: none; }

        /* ============================================================
           NAME MODAL
        ============================================================ */
        .modal-overlay {
            position: fixed; inset: 0; z-index: 200;
            background: rgba(0,0,0,.75);
            backdrop-filter: blur(8px);
            display: flex; align-items: center; justify-content: center;
            padding: 20px;
            animation: fadeIn .25s ease both;
        }
        @keyframes fadeIn { from{opacity:0} to{opacity:1} }
        .modal-overlay.hiding { animation: fadeOut .2s ease both; }
        @keyframes fadeOut { from{opacity:1} to{opacity:0} }

        .modal-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 32px 28px;
            width: 100%; max-width: 360px;
            box-shadow: 0 24px 64px rgba(0,0,0,.7);
            animation: scaleIn .3s cubic-bezier(0.22,1,0.36,1) both;
            position: relative; overflow: hidden;
        }
        @keyframes scaleIn {
            from { opacity:0; transform:scale(.88) translateY(16px); }
            to   { opacity:1; transform:scale(1) translateY(0); }
        }

        .modal-card::before {
            content: '';
            position: absolute; top: 0; left: 32px; right: 32px; height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent), transparent);
        }

        .modal-avatar-preview {
            width: 64px; height: 64px; border-radius: 50%;
            background: rgba(42,171,238,.15);
            border: 2px solid rgba(42,171,238,.3);
            margin: 0 auto 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; font-weight: 700; color: var(--accent);
            transition: all .2s;
        }

        .modal-title { font-size: 1.1rem; font-weight: 700; text-align: center; margin-bottom: 6px; }
        .modal-sub   { font-size: 0.78rem; color: var(--muted); text-align: center; margin-bottom: 22px; }

        .modal-input {
            width: 100%; padding: 11px 16px;
            background: var(--surface2); border: 1px solid var(--border);
            border-radius: 10px; color: var(--text);
            font-size: 0.9rem; font-family: inherit;
            transition: border-color .2s; margin-bottom: 14px;
            text-align: center;
        }
        .modal-input:focus { outline: none; border-color: var(--accent); }
        .modal-input::placeholder { color: #4a4a6a; }

        .modal-btn {
            width: 100%; padding: 11px;
            background: var(--accent); color: #fff; border: none;
            border-radius: 10px; font-size: 0.9rem; font-weight: 700;
            font-family: inherit; cursor: pointer; transition: all .15s;
        }
        .modal-btn:hover { background: #1a8fc4; transform: translateY(-1px); }
        .modal-btn:disabled { background: var(--surface3); cursor:not-allowed; transform:none; }

        /* ============================================================
           CONFIRM DIALOG (clear chat)
        ============================================================ */
        .confirm-card { max-width: 320px; }
        .confirm-icon {
            width: 52px; height: 52px; border-radius: 50%;
            background: rgba(239,68,68,.12);
            border: 1px solid rgba(239,68,68,.25);
            margin: 0 auto 16px;
            display: flex; align-items: center; justify-content: center;
            color: #ef4444;
        }
        .confirm-btns { display: flex; gap: 10px; margin-top: 14px; }
        .confirm-btns .modal-btn { background: #ef4444; }
        .confirm-btns .modal-btn:hover { background: #dc2626; }
        .confirm-btns .cancel-btn {
            flex: 1; padding: 11px; background: transparent;
            color: var(--muted); border: 1px solid var(--border);
            border-radius: 10px; font-size: 0.9rem; font-weight: 600;
            font-family: inherit; cursor: pointer; transition: all .15s;
        }
        .confirm-btns .cancel-btn:hover { border-color: var(--accent); color: var(--text); }

        /* ============================================================
           LOADING / TYPING INDICATOR
        ============================================================ */
        .typing-dots {
            display: flex; align-items: center; gap: 4px; padding: 10px 14px;
        }
        .typing-dots span {
            width: 7px; height: 7px; border-radius: 50%;
            background: var(--muted);
            animation: dotBounce 1.2s ease-in-out infinite;
        }
        .typing-dots span:nth-child(2) { animation-delay: .2s; }
        .typing-dots span:nth-child(3) { animation-delay: .4s; }
        @keyframes dotBounce {
            0%,80%,100% { transform:scale(.6); opacity:.4; }
            40%          { transform:scale(1); opacity:1; }
        }

        /* ============================================================
           RESPONSIVE
        ============================================================ */
        @media(max-width:600px) {
            .topbar { padding: 0 12px; gap: 8px; }
            .chat-header { padding: 10px 14px; }
            .messages-wrap { padding: 12px 8px 6px; }
            .input-bar { padding: 8px 10px; gap: 8px; }
            .msg-row { max-width: 88%; }
        }
    </style>
</head>
<body>

<div class="app">

    <!-- ==============================
         TOPBAR
    ============================== -->
    <div class="topbar">
        <span class="brand">ChatAxel</span>
        <div class="topbar-sep"></div>
        <!-- Telegram-like icon -->
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" opacity=".35">
            <path d="M22 2L11 13" stroke="#2AABEE" stroke-width="2" stroke-linecap="round"/>
            <path d="M22 2L15 22 11 13 2 9l20-7z" stroke="#2AABEE" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>

        <div class="topbar-spacer"></div>

        <!-- Current user pill -->
        <div class="user-pill" id="userPill" onclick="showNameModal()" title="Cambiar nombre">
            <div class="mini-av" id="topbarAv" style="background:#2AABEE">?</div>
            <span id="topbarName">Sin nombre</span>
        </div>

        <!-- Clear chat button -->
        <button class="topbar-btn" onclick="showClearConfirm()" title="Limpiar chat">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
        </button>
    </div>

    <!-- ==============================
         CHAT MAIN
    ============================== -->
    <div class="chat-main">
        <div class="chat-window">

            <!-- CHAT HEADER -->
            <div class="chat-header">
                <div class="ch-avatar">💬</div>
                <div class="ch-info">
                    <div class="ch-name">Sala General — ChatAxel</div>
                    <div class="ch-sub">
                        <span class="online-dot"></span>
                        <span id="activeCount">Chat activo</span>
                    </div>
                </div>
                <!-- Message count -->
                <div style="font-size:.72rem;color:var(--muted);text-align:right">
                    <div id="msgCount" style="font-size:.85rem;font-weight:700;color:var(--accent)">0</div>
                    <div>mensajes</div>
                </div>
            </div>

            <!-- MESSAGES WRAP (relative for FAB) -->
            <div style="flex:1;overflow:hidden;position:relative">
                <div class="messages-wrap" id="messagesWrap">
                    <div class="empty-state" id="emptyState">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#2AABEE" stroke-width="1">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                        <p>No hay mensajes aún.<br>¡Sé el primero en escribir!</p>
                    </div>
                </div>

                <!-- Scroll to bottom FAB -->
                <button class="scroll-fab" id="scrollFab" onclick="scrollToBottom(true)">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    <span class="new-badge" id="newBadge" style="display:none">0</span>
                </button>
            </div>

            <!-- INPUT BAR -->
            <div class="input-bar">
                <div class="my-av" id="myAv" style="background:var(--accent)">?</div>
                <div class="input-wrap">
                    <textarea id="msgInput" rows="1" placeholder="Escribe un mensaje..." maxlength="1000"></textarea>
                </div>
                <button class="send-btn" id="sendBtn" onclick="sendMessage()" disabled>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13"/>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>
</div>

<!-- ==============================
     MODALS
============================== -->

<!-- NAME MODAL -->
<div class="modal-overlay" id="nameModal" style="display:none">
    <div class="modal-card">
        <div class="modal-avatar-preview" id="modalAvPreview">?</div>
        <div class="modal-title">¿Cómo te llamas?</div>
        <p class="modal-sub">Tu nombre aparecerá en cada mensaje que envíes</p>
        <input type="text" class="modal-input" id="nameInput"
               placeholder="Escribe tu nombre..." maxlength="30" autocomplete="off">
        <button class="modal-btn" id="nameConfirmBtn" onclick="confirmName()" disabled>
            Entrar al chat
        </button>
    </div>
</div>

<!-- CLEAR CONFIRM MODAL -->
<div class="modal-overlay" id="clearModal" style="display:none">
    <div class="modal-card confirm-card">
        <div class="confirm-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
        </div>
        <div class="modal-title" style="font-size:.95rem">Limpiar chat</div>
        <p class="modal-sub" style="margin-bottom:0">¿Eliminar todos los mensajes del chat? Esta acción no se puede deshacer.</p>
        <div class="confirm-btns">
            <button class="cancel-btn" onclick="hideClearConfirm()">Cancelar</button>
            <button class="modal-btn" style="flex:1" onclick="clearChat()">Eliminar todo</button>
        </div>
    </div>
</div>

<script>
/* ================================================================
   STATE
================================================================ */
var miNombre   = '';
var lastId     = 0;
var pollTimer  = null;
var newMsgCount = 0;
var isAtBottom = true;

/* Rendered groups tracking */
var renderedGroups = {}; // nombre -> last timestamp (for grouping)
var lastRenderedNombre = null;
var lastRenderedFecha  = null;

/* ================================================================
   COLORS — deterministic from name
================================================================ */
var COLORS = [
    '#2AABEE','#E74C3C','#2ECC71','#F39C12','#9B59B6',
    '#E67E22','#1ABC9C','#E91E63','#3498DB','#27AE60'
];

function colorFromName(name) {
    var h = 0;
    for (var i = 0; i < name.length; i++) h = name.charCodeAt(i) + ((h << 5) - h) | 0;
    return COLORS[Math.abs(h) % COLORS.length];
}

function initialFromName(name) {
    return name.trim().charAt(0).toUpperCase() || '?';
}

/* ================================================================
   DOM HELPERS
================================================================ */
var wrap    = document.getElementById('messagesWrap');
var input   = document.getElementById('msgInput');
var sendBtn = document.getElementById('sendBtn');

/* ================================================================
   NAME MODAL
================================================================ */
function showNameModal() {
    var modal = document.getElementById('nameModal');
    modal.style.display = 'flex';
    var ni = document.getElementById('nameInput');
    ni.value = miNombre || '';
    updateModalPreview();
    setTimeout(function(){ ni.focus(); ni.select(); }, 50);
}

function hideNameModal() {
    var modal = document.getElementById('nameModal');
    modal.classList.add('hiding');
    setTimeout(function(){
        modal.style.display = 'none';
        modal.classList.remove('hiding');
    }, 200);
}

function updateModalPreview() {
    var val   = document.getElementById('nameInput').value.trim();
    var prev  = document.getElementById('modalAvPreview');
    var btn   = document.getElementById('nameConfirmBtn');
    var color = val ? colorFromName(val) : 'rgba(42,171,238,.15)';
    prev.textContent   = val ? initialFromName(val) : '?';
    prev.style.background    = val ? color : 'rgba(42,171,238,.15)';
    prev.style.color         = val ? '#fff' : 'var(--accent)';
    prev.style.borderColor   = val ? color : 'rgba(42,171,238,.3)';
    btn.disabled = !val;
}

document.getElementById('nameInput').addEventListener('input', updateModalPreview);
document.getElementById('nameInput').addEventListener('keydown', function(e){
    if (e.key === 'Enter' && !document.getElementById('nameConfirmBtn').disabled) confirmName();
});

function confirmName() {
    var val = document.getElementById('nameInput').value.trim();
    if (!val) return;
    miNombre = val;
    localStorage.setItem('chataxel_nombre', miNombre);
    updateTopbarUser();
    hideNameModal();
    if (!pollTimer) startPolling();
}

function updateTopbarUser() {
    var color = colorFromName(miNombre);
    document.getElementById('topbarAv').textContent   = initialFromName(miNombre);
    document.getElementById('topbarAv').style.background = color;
    document.getElementById('topbarName').textContent    = miNombre;
    document.getElementById('myAv').textContent          = initialFromName(miNombre);
    document.getElementById('myAv').style.background     = color;
}

/* ================================================================
   CLEAR CHAT
================================================================ */
function showClearConfirm() { document.getElementById('clearModal').style.display = 'flex'; }
function hideClearConfirm() {
    var m = document.getElementById('clearModal');
    m.classList.add('hiding');
    setTimeout(function(){ m.style.display='none'; m.classList.remove('hiding'); }, 200);
}

function clearChat() {
    hideClearConfirm();
    fetch('api.php?action=clear', { method: 'POST' })
        .then(function(r){ return r.json(); })
        .then(function(){
            lastId = 0;
            lastRenderedNombre = null;
            lastRenderedFecha  = null;
            document.getElementById('messagesWrap').innerHTML =
                '<div class="empty-state" id="emptyState">' +
                '<svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#2AABEE" stroke-width="1"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>' +
                '<p>No hay mensajes aún.<br>¡Sé el primero en escribir!</p>' +
                '</div>';
            document.getElementById('msgCount').textContent = '0';
            document.getElementById('activeCount').textContent = 'Chat activo';
        });
}

/* ================================================================
   SCROLL HELPERS
================================================================ */
wrap.addEventListener('scroll', function(){
    var threshold = 120;
    isAtBottom = (wrap.scrollHeight - wrap.scrollTop - wrap.clientHeight) < threshold;
    var fab = document.getElementById('scrollFab');
    if (isAtBottom) {
        fab.classList.remove('visible');
        newMsgCount = 0;
        document.getElementById('newBadge').style.display = 'none';
    } else {
        fab.classList.add('visible');
    }
});

function scrollToBottom(force) {
    wrap.scrollTo({ top: wrap.scrollHeight, behavior: force ? 'smooth' : 'auto' });
    newMsgCount = 0;
    document.getElementById('newBadge').style.display = 'none';
}

/* ================================================================
   RENDER MESSAGES
================================================================ */
function escHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
              .replace(/"/g,'&quot;').replace(/\n/g,'<br>');
}

function renderMessages(msgs) {
    if (!msgs || msgs.length === 0) return;

    var emptyState = document.getElementById('emptyState');
    if (emptyState) emptyState.remove();

    msgs.forEach(function(msg) {
        var isOwn   = msg.nombre === miNombre;
        var color   = colorFromName(msg.nombre);
        var initial = initialFromName(msg.nombre);

        // Date separator
        if (msg.fecha !== lastRenderedFecha) {
            var sep = document.createElement('div');
            sep.className = 'date-sep';
            var today = new Date();
            var todayStr = (today.getDate()+'').padStart(2,'0')+'/'+(today.getMonth()+1+'').padStart(2,'0')+'/'+today.getFullYear();
            sep.innerHTML = '<span>' + (msg.fecha === todayStr ? 'Hoy' : msg.fecha) + '</span>';
            wrap.appendChild(sep);
            lastRenderedFecha  = msg.fecha;
            lastRenderedNombre = null; // force new group after date sep
        }

        // Group handling: same sender as last message = consecutive
        var sameGroup = (msg.nombre === lastRenderedNombre);
        var group;

        if (!sameGroup) {
            group = document.createElement('div');
            group.className = 'msg-group ' + (isOwn ? 'own' : 'other');
            group.setAttribute('data-nombre', msg.nombre);
            wrap.appendChild(group);
            lastRenderedNombre = msg.nombre;
        } else {
            // Find last group with this nombre
            var allGroups = wrap.querySelectorAll('.msg-group');
            group = allGroups[allGroups.length - 1];
        }

        var row = document.createElement('div');
        var isFirstInGroup = !sameGroup;
        row.className = 'msg-row' + (sameGroup ? ' no-av' : '');

        // Avatar slot
        var avSlot = document.createElement('div');
        avSlot.className = 'avatar-slot';
        avSlot.textContent = initial;
        avSlot.style.background = color;
        if (sameGroup) avSlot.style.visibility = 'hidden';

        // Bubble
        var bubble = document.createElement('div');
        bubble.className = 'bubble';

        var inner = '';
        if (!isOwn && isFirstInGroup) {
            inner += '<div class="bubble-name" style="color:' + color + '">' + escHtml(msg.nombre) + '</div>';
        }
        inner += '<div class="bubble-text">' + escHtml(msg.texto) + '</div>';
        inner += '<div class="bubble-meta">';
        inner += '<span>' + escHtml(msg.hora) + '</span>';
        if (isOwn) {
            inner += '<svg width="14" height="10" viewBox="0 0 16 11" fill="none" opacity=".7"><path d="M1 5.5L5.5 10L15 1" stroke="#2AABEE" stroke-width="1.5" stroke-linecap="round"/><path d="M5 5.5L9.5 10L15 1" stroke="#2AABEE" stroke-width="1.5" stroke-linecap="round" opacity=".5"/></svg>';
        }
        inner += '</div>';
        bubble.innerHTML = inner;

        if (isOwn) {
            row.appendChild(bubble);
            row.appendChild(avSlot);
        } else {
            row.appendChild(avSlot);
            row.appendChild(bubble);
        }

        group.appendChild(row);
    });

    // Update counters
    document.getElementById('msgCount').textContent = lastId;

    // Scroll
    if (isAtBottom) {
        scrollToBottom(false);
    } else {
        newMsgCount += msgs.length;
        if (newMsgCount > 0) {
            var badge = document.getElementById('newBadge');
            badge.textContent = newMsgCount;
            badge.style.display = 'flex';
        }
    }
}

/* ================================================================
   FETCH MESSAGES (polling)
================================================================ */
function fetchMessages(scrollForce) {
    fetch('api.php?action=get&after=' + lastId)
        .then(function(r){ return r.json(); })
        .then(function(data) {
            if (!data.ok) return;
            if (data.messages && data.messages.length > 0) {
                data.messages.forEach(function(m){ if (m.id > lastId) lastId = m.id; });
                renderMessages(data.messages);
            }
            if (data.total !== undefined) {
                document.getElementById('msgCount').textContent = data.total;
            }
            if (data.active !== undefined) {
                var a = data.active;
                document.getElementById('activeCount').textContent =
                    a === 0 ? 'Chat activo' :
                    a === 1 ? '1 persona activa' : a + ' personas activas';
            }
            if (scrollForce) scrollToBottom(false);
        })
        .catch(function(){});
}

/* ================================================================
   SEND MESSAGE
================================================================ */
function sendMessage() {
    var text = input.value.trim();
    if (!text || !miNombre) return;

    input.value = '';
    input.style.height = 'auto';
    sendBtn.disabled = true;

    var form = new FormData();
    form.append('nombre', miNombre);
    form.append('texto', text);

    fetch('api.php?action=send', { method: 'POST', body: form })
        .then(function(r){ return r.json(); })
        .then(function(data) {
            if (data.ok && data.message) {
                if (data.message.id > lastId) lastId = data.message.id;
                isAtBottom = true;
                renderMessages([data.message]);
            }
        })
        .catch(function(){});
}

/* ================================================================
   INPUT AUTO-GROW + SEND ON ENTER
================================================================ */
input.addEventListener('input', function() {
    this.style.height = 'auto';
    this.style.height = Math.min(this.scrollHeight, 140) + 'px';
    sendBtn.disabled = !this.value.trim() || !miNombre;
});

input.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        if (!sendBtn.disabled) sendMessage();
    }
});

/* ================================================================
   START POLLING
================================================================ */
function startPolling() {
    fetchMessages(true);
    pollTimer = setInterval(function(){ fetchMessages(false); }, 2500);
}

/* ================================================================
   INIT
================================================================ */
(function init() {
    miNombre = localStorage.getItem('chataxel_nombre') || '';
    if (miNombre) {
        updateTopbarUser();
        startPolling();
    } else {
        // Load existing messages (read-only until name is set)
        fetchMessages(true);
        showNameModal();
    }
})();
</script>

</body>
</html>
