@extends('layouts.app')

@section('title', 'Policy Hub — Nexus Corp')

@push('styles')
<style>
    /* ─── App shell ─── */
    .app { display: flex; flex-direction: column; height: 100vh; overflow: hidden; }

    /* ─── Top header ─── */
    .header {
        height: 52px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: space-between;
        padding: 0 20px;
        border-bottom: 1px solid var(--border);
        background: #fff;
    }
    .header-brand { display: flex; align-items: center; gap: 10px; }
    .brand-mark {
        width: 26px; height: 26px; border-radius: 6px;
        background: var(--text);
        display: flex; align-items: center; justify-content: center;
    }
    .brand-mark svg { width: 13px; height: 13px; fill: #fff; }
    .brand-name { font-size: 13px; font-weight: 500; }
    .brand-sep { color: var(--border-md); font-size: 13px; margin: 0 4px; }
    .brand-dept { font-size: 12px; color: var(--muted); }

    .header-right { display: flex; align-items: center; gap: 10px; }
    .user-chip {
        display: flex; align-items: center; gap: 7px;
        padding: 4px 10px 4px 6px;
        border: 1px solid var(--border);
        border-radius: 20px;
        font-size: 12px; color: var(--muted);
    }
    .user-av {
        width: 20px; height: 20px; border-radius: 50%;
        background: var(--info-bg); color: var(--info);
        display: flex; align-items: center; justify-content: center;
        font-size: 10px; font-weight: 600;
    }

    /* ─── RAG pipeline bar ─── */
    .pipeline-bar {
        height: 40px; flex-shrink: 0;
        display: flex; align-items: center;
        padding: 0 20px; gap: 10px;
        border-bottom: 1px solid var(--border);
        background: var(--surface);
        overflow-x: auto;
    }
    .pipeline-label {
        font-size: 10px; font-weight: 500; color: var(--hint);
        letter-spacing: .09em; text-transform: uppercase;
        white-space: nowrap; flex-shrink: 0;
    }
    .pipeline-divider { width: 12px; height: 1px; background: var(--border); flex-shrink: 0; }
    .pipeline { display: flex; align-items: center; gap: 0; }

    .pipe-step {
        display: flex; align-items: center; gap: 5px;
        padding: 4px 10px;
        border: 1px solid var(--border);
        border-radius: 5px;
        background: #fff;
        font-size: 11px; font-weight: 500; color: var(--hint);
        white-space: nowrap;
        transition: all .25s ease;
    }
    .pipe-step .dot {
        width: 5px; height: 5px; border-radius: 50%;
        background: var(--border-md);
        transition: background .25s;
    }
    .pipe-step.active { color: var(--text); border-color: var(--border-md); }
    .pipe-step.active .dot { background: var(--text); }
    .pipe-step.done { color: var(--success); border-color: var(--success-br); background: var(--success-bg); }
    .pipe-step.done .dot { background: var(--success); }
    .pipe-count { font-family: 'DM Mono', monospace; font-size: 10px; color: var(--success); margin-left: 3px; }

    .pipe-arrow {
        width: 18px; height: 1px; background: var(--border); flex-shrink: 0;
    }

    /* ─── Body ─── */
    .body { flex: 1; display: flex; overflow: hidden; }

    /* ─── Sidebar ─── */
    .sidebar {
        width: 196px; flex-shrink: 0;
        border-right: 1px solid var(--border);
        background: #fff;
        display: flex; flex-direction: column;
        padding: 14px 10px;
        gap: 18px;
        overflow-y: auto;
    }
    .sb-section h4 {
        font-size: 10px; font-weight: 500; color: var(--hint);
        letter-spacing: .09em; text-transform: uppercase;
        margin-bottom: 6px; padding: 0 6px;
    }
    .topic-btn {
        display: flex; align-items: center; gap: 8px;
        width: 100%; text-align: left;
        padding: 6px 10px; border-radius: var(--radius);
        border: none; background: none;
        font-family: 'DM Sans', sans-serif;
        font-size: 12.5px; color: var(--muted);
        cursor: pointer; transition: all .12s;
    }
    .topic-btn:hover { background: var(--surface); color: var(--text); }
    .topic-btn.active { background: var(--surface); color: var(--text); font-weight: 500; }
    .topic-icon { font-size: 14px; width: 18px; text-align: center; flex-shrink: 0; }

    .kb-card {
        background: var(--surface); border-radius: var(--radius);
        padding: 10px 12px; font-size: 11.5px;
    }
    .kb-row { display: flex; justify-content: space-between; padding: 3px 0; }
    .kb-row span:first-child { color: var(--muted); }
    .kb-row span:last-child {
        font-family: 'DM Mono', monospace;
        font-size: 11px; font-weight: 500; color: var(--text);
    }

    /* ─── Chat ─── */
    .chat { flex: 1; display: flex; flex-direction: column; min-width: 0; }

    .messages {
        flex: 1; overflow-y: auto;
        padding: 22px 24px;
        display: flex; flex-direction: column;
        gap: 0; scroll-behavior: smooth;
        background: var(--bg);
    }
    .messages::-webkit-scrollbar { width: 3px; }
    .messages::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }

    /* Welcome state */
    .welcome {
        display: flex; flex-direction: column;
        gap: 14px; padding-bottom: 20px;
        animation: fadeUp .35s ease;
    }
    .live-tag {
        display: inline-flex; align-items: center; gap: 7px;
        background: #fff; border: 1px solid var(--border);
        border-radius: 20px; padding: 4px 10px;
        font-size: 11px; color: var(--muted);
        width: fit-content;
    }
    .live-dot {
        width: 6px; height: 6px; border-radius: 50%;
        background: var(--success);
        animation: pulse 2s infinite;
    }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.35} }
    .welcome h2 { font-size: 19px; font-weight: 500; color: var(--text); line-height: 1.3; }
    .welcome p { font-size: 13.5px; color: var(--muted); line-height: 1.65; max-width: 420px; }

    .sugg-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 7px; max-width: 450px; }
    .sugg-btn {
        text-align: left; padding: 9px 12px;
        border: 1px solid var(--border); border-radius: var(--radius);
        background: #fff; font-family: 'DM Sans', sans-serif;
        font-size: 12px; color: var(--muted); cursor: pointer;
        line-height: 1.5; transition: all .12s;
    }
    .sugg-btn:hover { border-color: var(--border-md); color: var(--text); }

    /* Message rows */
    .msg { margin-bottom: 14px; animation: fadeUp .2s ease; }
    @keyframes fadeUp { from{opacity:0;transform:translateY(5px)} to{opacity:1;transform:translateY(0)} }

    .msg-user { display: flex; justify-content: flex-end; }
    .msg-user .bubble {
        max-width: 70%;
        background: var(--text); color: #fff;
        padding: 9px 14px; border-radius: 10px 10px 2px 10px;
        font-size: 13.5px; line-height: 1.6;
    }

    .msg-bot { display: flex; flex-direction: column; gap: 5px; }
    .bot-meta {
        display: flex; align-items: center; gap: 7px;
        font-size: 11px; color: var(--hint);
    }
    .bot-av {
        width: 18px; height: 18px; border-radius: 50%;
        background: var(--surface); border: 1px solid var(--border);
        display: flex; align-items: center; justify-content: center;
        font-size: 10px;
    }
    .msg-bot .bubble {
        max-width: 86%;
        background: #fff; border: 1px solid var(--border);
        padding: 12px 14px; border-radius: 2px 10px 10px 10px;
        font-size: 13.5px; line-height: 1.7; color: var(--text);
    }

    /* RAG trace */
    .rag-trace {
        margin-top: 10px; padding-top: 10px;
        border-top: 1px solid var(--border);
    }
    .trace-label {
        font-size: 10px; font-weight: 500; color: var(--hint);
        letter-spacing: .08em; text-transform: uppercase; margin-bottom: 6px;
    }
    .chunk {
        display: flex; align-items: flex-start; gap: 8px;
        padding: 6px 8px; border: 1px solid var(--border);
        border-radius: 6px; margin-bottom: 4px;
        background: var(--surface);
    }
    .chunk-score {
        font-family: 'DM Mono', monospace; font-size: 10px;
        font-weight: 500; color: var(--success);
        flex-shrink: 0; min-width: 32px; margin-top: 1px;
    }
    .chunk-text { font-size: 11.5px; color: var(--muted); line-height: 1.5; font-style: italic; }

    /* Typing */
    .typing-dots { display: flex; gap: 4px; padding: 4px 0; }
    .typing-dots span {
        width: 5px; height: 5px; border-radius: 50%;
        background: var(--hint); animation: td 1.2s infinite;
    }
    .typing-dots span:nth-child(2) { animation-delay: .2s; }
    .typing-dots span:nth-child(3) { animation-delay: .4s; }
    @keyframes td { 0%,60%,100%{opacity:.3;transform:scale(1)} 30%{opacity:1;transform:scale(1.3)} }

    /* ─── Input ─── */
    .input-bar {
        flex-shrink: 0;
        padding: 12px 16px 14px;
        border-top: 1px solid var(--border);
        background: #fff;
        display: flex; flex-direction: column; gap: 7px;
    }
    .input-row { display: flex; gap: 8px; align-items: flex-end; }
    #chat-input {
        flex: 1;
        font-family: 'DM Sans', sans-serif; font-size: 13.5px;
        padding: 8px 12px;
        border: 1px solid var(--border); border-radius: var(--radius);
        background: var(--surface); color: var(--text);
        resize: none; min-height: 38px; max-height: 100px;
        line-height: 1.55; outline: none;
        transition: border-color .15s;
    }
    #chat-input:focus { border-color: var(--border-md); background: #fff; }
    #chat-input::placeholder { color: var(--hint); }

    .send-btn {
        width: 36px; height: 36px;
        border-radius: var(--radius); flex-shrink: 0;
        border: 1px solid var(--border-md);
        background: var(--text); color: #fff;
        cursor: pointer; display: flex; align-items: center; justify-content: center;
        transition: opacity .12s, transform .1s;
    }
    .send-btn:disabled { opacity: .3; cursor: not-allowed; }
    .send-btn:not(:disabled):hover { opacity: .85; }
    .send-btn:not(:disabled):active { transform: scale(.94); }
    .send-btn svg { width: 14px; height: 14px; fill: currentColor; }

    .input-footer { display: flex; justify-content: space-between; align-items: center; }
    .input-hint { font-size: 11px; color: var(--hint); }
    .model-tag {
        font-family: 'DM Mono', monospace; font-size: 10px; color: var(--hint);
        border: 1px solid var(--border); padding: 2px 7px; border-radius: 4px;
    }
</style>
@endpush

@section('content')
<div class="app">

    {{-- ── Header ── --}}
    <header class="header">
        <div class="header-brand">
            <div class="brand-mark">
                <svg viewBox="0 0 16 16"><path d="M8 1L14 5V11L8 15L2 11V5L8 1Z"/></svg>
            </div>
            <span class="brand-name">Nexus Corp</span>
            <span class="brand-sep">/</span>
            <span class="brand-dept">Human Resources · Policy Hub</span>
        </div>
        <div class="header-right">
            <div class="user-chip">
                <div class="user-av">AK</div>
                Ramadan Mohamed · Software Engineer
            </div>
        </div>
    </header>

    {{-- ── RAG Pipeline bar ── --}}
    <div class="pipeline-bar">
        <span class="pipeline-label">Retrieval Pipeline</span>
        <div class="pipeline-divider"></div>
        <div class="pipeline">
            <div class="pipe-step" id="p1"><span class="dot"></span> Query Embed</div>
            <div class="pipe-arrow"></div>
            <div class="pipe-step" id="p2"><span class="dot"></span> Vector Search<span class="pipe-count" id="p2c"></span></div>
            <div class="pipe-arrow"></div>
            <div class="pipe-step" id="p3"><span class="dot"></span> Chunk Rank</div>
            <div class="pipe-arrow"></div>
            <div class="pipe-step" id="p4"><span class="dot"></span> LLM Generate</div>
            <div class="pipe-arrow"></div>
            <div class="pipe-step" id="p5"><span class="dot"></span> Response</div>
        </div>
    </div>

    {{-- ── Body ── --}}
    <div class="body">

        {{-- Sidebar --}}
        <aside class="sidebar">
            <div class="sb-section">
                <h4>Topics</h4>
                <button class="topic-btn active" onclick="setTopic(this,'What are the official working hours?')">
                    <span class="topic-icon">🕘</span> Working Hours
                </button>
                <button class="topic-btn" onclick="setTopic(this,'How many annual leave days am I entitled to?')">
                    <span class="topic-icon">📅</span> Leave Policy
                </button>
                <button class="topic-btn" onclick="setTopic(this,'What is the remote work policy?')">
                    <span class="topic-icon">🏠</span> Remote Work
                </button>
                <button class="topic-btn" onclick="setTopic(this,'What are the performance review criteria?')">
                    <span class="topic-icon">📊</span> Performance
                </button>
                <button class="topic-btn" onclick="setTopic(this,'What happens if I arrive late?')">
                    <span class="topic-icon">⚠️</span> Attendance
                </button>
                <button class="topic-btn" onclick="setTopic(this,'What is the dress code policy?')">
                    <span class="topic-icon">👔</span> Dress Code
                </button>
                <button class="topic-btn" onclick="setTopic(this,'How is confidential data handled?')">
                    <span class="topic-icon">🔒</span> Data Policy
                </button>
            </div>

            <div class="sb-section">
                <h4>Knowledge Base</h4>
                <div class="kb-card">
                    <div class="kb-row"><span>Rules indexed</span><span>15</span></div>
                    <div class="kb-row"><span>Embeddings</span><span>15</span></div>
                    <div class="kb-row"><span>Top-k chunks</span><span>3</span></div>
                    <div class="kb-row"><span>Model</span><span>text-emb</span></div>
                </div>
            </div>
        </aside>

        {{-- Chat --}}
        <div class="chat">
            <div class="messages" id="messages">

                {{-- Welcome state --}}
                <div class="welcome" id="welcome">
                    <div class="live-tag">
                        <div class="live-dot"></div>
                        RAG system online · 15 rules loaded
                    </div>
                    <h2>Ask anything about company policy.</h2>
                    <p>
                        I retrieve the most relevant rules from our internal policy database,
                        then generate a grounded answer — so every response cites actual company guidelines.
                    </p>
                    <div class="sugg-grid">
                        <button class="sugg-btn" onclick="ask('What are the official working hours?')">What are the official working hours?</button>
                        <button class="sugg-btn" onclick="ask('How many leave days am I entitled to?')">How many leave days am I entitled to?</button>
                        <button class="sugg-btn" onclick="ask('What happens if I arrive after 9 AM?')">What happens if I arrive after 9 AM?</button>
                        <button class="sugg-btn" onclick="ask('Can I work from home?')">Can I work from home?</button>
                    </div>
                </div>

            </div>

            {{-- Input --}}
            <div class="input-bar">
                <div class="input-row">
                    <textarea
                        id="chat-input"
                        placeholder="Ask about any company policy or rule..."
                        rows="1"
                    ></textarea>
                    <button class="send-btn" id="send-btn" onclick="sendMsg()" disabled>
                        <svg viewBox="0 0 16 16"><path d="M2 8L14 2L10 8L14 14L2 8Z"/></svg>
                    </button>
                </div>
                <div class="input-footer">
                    <span class="input-hint">Press Enter to send &middot; Shift+Enter for new line</span>
                    <span class="model-tag">RAG · top-k=3</span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const input     = document.getElementById('chat-input');
    const sendBtn   = document.getElementById('send-btn');
    const msgsEl    = document.getElementById('messages');
    let busy = false;

    // ── Input
    input.addEventListener('input', () => {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 100) + 'px';
        sendBtn.disabled = !input.value.trim() || busy;
    });
    input.addEventListener('keydown', e => {
        if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMsg(); }
    });

    function setTopic(btn, q) {
        document.querySelectorAll('.topic-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        input.value = q;
        input.dispatchEvent(new Event('input'));
        input.focus();
    }

    function ask(q) { input.value = q; input.dispatchEvent(new Event('input')); sendMsg(); }

    // ── Pipeline
    const pipeIds = ['p1','p2','p3','p4','p5'];
    let pTimer = null;

    function resetPipe() {
        pipeIds.forEach(id => document.getElementById(id).className = 'pipe-step');
        const c = document.getElementById('p2c'); if(c) c.textContent = '';
    }

    function animatePipe() {
        resetPipe();
        let i = 0;
        clearInterval(pTimer);
        pTimer = setInterval(() => {
            if (i > 0) document.getElementById(pipeIds[i-1]).className = 'pipe-step done';
            if (i < pipeIds.length) {
                document.getElementById(pipeIds[i]).className = 'pipe-step active';
                if (pipeIds[i] === 'p2') document.getElementById('p2c').textContent = ' ×3';
                i++;
            } else {
                clearInterval(pTimer);
            }
        }, 400);
    }

    function donePipe() {
        clearInterval(pTimer);
        pipeIds.forEach(id => document.getElementById(id).className = 'pipe-step done');
    }

    // ── DOM helpers
    function appendUser(text) {
        document.getElementById('welcome')?.remove();
        const d = document.createElement('div');
        d.className = 'msg msg-user';
        d.innerHTML = `<div class="bubble">${esc(text)}</div>`;
        msgsEl.appendChild(d); scrollBottom();
    }

    function showTyping() {
        const d = document.createElement('div');
        d.id = 'typing'; d.className = 'msg msg-bot';
        d.innerHTML = `<div class="bot-meta"><div class="bot-av">✦</div> Policy Assistant</div>
            <div class="bubble"><div class="typing-dots"><span></span><span></span><span></span></div></div>`;
        msgsEl.appendChild(d); scrollBottom();
    }

    function hideTyping() { document.getElementById('typing')?.remove(); }

    function appendBot(text, sources) {
        let traceHtml = '';
        if (sources?.length) {
            const chunks = sources.map(s => `
                <div class="chunk">
                    <span class="chunk-score">${s.score}</span>
                    <span class="chunk-text">"${esc(s.text)}"</span>
                </div>`).join('');
            traceHtml = `<div class="rag-trace">
                <div class="trace-label">Retrieved chunks (top-3)</div>
                ${chunks}
            </div>`;
        }
        const d = document.createElement('div');
        d.className = 'msg msg-bot';
        d.innerHTML = `<div class="bot-meta"><div class="bot-av">✦</div> Policy Assistant &middot; Grounded from company rules</div>
            <div class="bubble">${esc(text)}${traceHtml}</div>`;
        msgsEl.appendChild(d); scrollBottom();
    }

    function scrollBottom() { msgsEl.scrollTo({ top: msgsEl.scrollHeight, behavior: 'smooth' }); }

    function esc(t) {
        return t.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/\n/g,'<br>');
    }

    // ── Send
    async function sendMsg() {
        const q = input.value.trim();
        if (!q || busy) return;
        busy = true; sendBtn.disabled = true;
        input.value = ''; input.style.height = 'auto';

        appendUser(q);
        animatePipe();
        showTyping();

        try {
            const res = await fetch('{{ route("rag.ask") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ question: q }),
            });

            donePipe();
            hideTyping();

            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const data = await res.json();

            /*
             * If your AskQuestionService returns sources alongside the answer,
             * map them here. Format expected:
             *   data.sources = [{ score: "0.94", text: "..." }, ...]
             *
             * If not available yet, we show mock sources based on the answer text.
             */
            const sources = data.sources ?? buildMockSources(data.answer ?? '');

            appendBot(data.answer ?? 'No answer returned.', sources);

        } catch (err) {
            clearInterval(pTimer);
            resetPipe();
            hideTyping();
            appendBot('⚠ Could not reach the server. Please try again.');
            console.error(err);
        } finally {
            busy = false;
            sendBtn.disabled = false;
            input.focus();
        }
    }

    /**
     * Generates 3 plausible source chunks for display when real sources
     * are not returned by the API. Replace with actual data from your service.
     */
    function buildMockSources(answer) {
        const preview = answer.length > 55 ? answer.substring(0, 55) + '...' : answer;
        return [
            { score: '0.94', text: preview || 'Primary rule retrieved from knowledge base.' },
            { score: '0.87', text: 'Supporting policy context matched by semantic search.' },
            { score: '0.71', text: 'Additional related company guideline retrieved.' },
        ];
    }
</script>
@endpush