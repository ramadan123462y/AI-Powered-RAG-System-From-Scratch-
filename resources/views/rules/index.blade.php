@extends('layouts.app-admin')

@section('title', 'Company Rules — Policy Hub')
@section('page-title', 'Company Rules')

@section('topbar-actions')
    <button class="btn btn-primary" onclick="openCreate()">
        <svg width="13" height="13" viewBox="0 0 16 16" fill="currentColor"><path d="M8 2v12M2 8h12"/></svg>
        Add Rule
    </button>
@endsection

@push('styles')
<style>
    /* ── Stats row ── */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 18px 20px;
        display: flex; flex-direction: column; gap: 6px;
    }
    .stat-label {
        font-size: 11px; font-weight: 500; color: var(--hint);
        letter-spacing: .06em; text-transform: uppercase;
    }
    .stat-value { font-size: 28px; font-weight: 600; line-height: 1; color: var(--text); }
    .stat-sub   { font-size: 12px; color: var(--muted); margin-top: 2px; }

    /* ── Table card ── */
    .table-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
    }
    .table-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
    }
    .table-title { font-size: 14px; font-weight: 600; }
    .search-input {
        display: flex; align-items: center; gap: 8px;
        padding: 6px 12px;
        border: 1px solid var(--border); border-radius: var(--radius);
        background: var(--surface-2);
        font-size: 13px; color: var(--text);
    }
    .search-input input {
        border: none; background: none; outline: none;
        font-family: 'DM Sans', sans-serif;
        font-size: 13px; color: var(--text); width: 200px;
    }
    .search-input input::placeholder { color: var(--hint); }

    /* ── Table ── */
    .rules-table { width: 100%; border-collapse: collapse; }
    .rules-table thead th {
        padding: 10px 20px;
        text-align: left; font-size: 11px; font-weight: 500;
        color: var(--hint); letter-spacing: .06em; text-transform: uppercase;
        border-bottom: 1px solid var(--border);
        background: var(--surface-2);
    }
    .rules-table tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background .1s;
    }
    .rules-table tbody tr:last-child { border-bottom: none; }
    .rules-table tbody tr:hover { background: #FAFBFC; }

    .rules-table td { padding: 14px 20px; vertical-align: middle; }

    .rule-id {
        font-family: 'DM Mono', monospace;
        font-size: 11px; color: var(--hint);
        width: 40px;
    }
    .rule-content {
        font-size: 13.5px; color: var(--text);
        line-height: 1.55; max-width: 520px;
    }
    .rule-date {
        font-size: 12px; color: var(--hint);
        white-space: nowrap;
        font-family: 'DM Mono', monospace;
    }
    .rule-status { width: 100px; }
    .rule-actions { width: 130px; }

    .actions-row { display: flex; align-items: center; gap: 6px; }

    /* Embed status badge */
    .embed-badge {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 11px; font-weight: 500; padding: 3px 9px;
        border-radius: 20px; border: 1px solid;
    }
    .embed-yes { color: var(--green); border-color: var(--green-br); background: var(--green-bg); }
    .embed-no  { color: var(--amber); border-color: var(--amber-br); background: var(--amber-bg); }
    .embed-dot { width: 5px; height: 5px; border-radius: 50%; background: currentColor; }

    /* ── Empty state ── */
    .empty-state {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        padding: 60px 20px; gap: 10px; text-align: center;
    }
    .empty-icon { font-size: 32px; margin-bottom: 4px; }
    .empty-state h3 { font-size: 15px; font-weight: 500; }
    .empty-state p  { font-size: 13px; color: var(--muted); max-width: 300px; }

    /* ── Modals ── */
    .modal-backdrop {
        position: fixed; inset: 0; z-index: 200;
        background: rgba(15,21,35,.35);
        display: flex; align-items: center; justify-content: center;
        padding: 20px;
        animation: bdin .15s ease;
    }
    @keyframes bdin { from{opacity:0} to{opacity:1} }
    .modal-backdrop.hidden { display: none; }

    .modal {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        width: 100%; max-width: 520px;
        box-shadow: 0 20px 60px rgba(0,0,0,.15);
        animation: mdin .18s ease;
    }
    @keyframes mdin { from{opacity:0;transform:scale(.97) translateY(6px)} to{opacity:1;transform:none} }

    .modal-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 18px 20px 14px;
        border-bottom: 1px solid var(--border);
    }
    .modal-head h3 { font-size: 15px; font-weight: 600; }
    .modal-close {
        width: 28px; height: 28px; border-radius: 6px;
        border: 1px solid var(--border); background: none;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 14px; color: var(--muted);
        transition: all .1s;
    }
    .modal-close:hover { background: var(--surface-2); color: var(--text); }

    .modal-body { padding: 20px; }
    .modal-foot {
        display: flex; justify-content: flex-end; gap: 8px;
        padding: 14px 20px 18px;
        border-top: 1px solid var(--border);
    }

    /* ── Form ── */
    .form-group { display: flex; flex-direction: column; gap: 6px; }
    .form-label { font-size: 12px; font-weight: 500; color: var(--muted); }
    .form-textarea {
        width: 100%;
        font-family: 'DM Sans', sans-serif; font-size: 13.5px;
        padding: 10px 12px; border: 1px solid var(--border);
        border-radius: var(--radius); background: var(--surface-2);
        color: var(--text); resize: vertical; min-height: 90px;
        outline: none; transition: border-color .12s, background .12s;
        line-height: 1.6;
    }
    .form-textarea:focus { border-color: var(--border-md); background: var(--surface); }
    .form-hint { font-size: 11.5px; color: var(--hint); }

    .form-error {
        font-size: 12px; color: var(--red);
        background: var(--red-bg); border: 1px solid var(--red-br);
        border-radius: 6px; padding: 8px 12px; margin-top: 8px;
    }

    /* ── Delete confirm ── */
    .delete-warning {
        display: flex; gap: 12px; padding: 12px 14px;
        background: var(--red-bg); border: 1px solid var(--red-br);
        border-radius: var(--radius); margin-bottom: 14px;
        font-size: 13px; color: var(--red); line-height: 1.5;
    }
    .delete-rule-preview {
        font-size: 13px; color: var(--muted);
        line-height: 1.6; padding: 10px 14px;
        background: var(--surface-2); border-radius: var(--radius);
        border: 1px solid var(--border);
        font-style: italic;
    }

    /* ── Char counter ── */
    .char-counter { font-size: 11px; color: var(--hint); text-align: right; margin-top: 4px; }
    .char-counter.warn { color: var(--amber); }
    .char-counter.over { color: var(--red); }

    /* ── Pipeline notice ── */
    .pipeline-notice {
        display: flex; align-items: center; gap: 8px;
        padding: 9px 12px; background: var(--blue-bg);
        border: 1px solid var(--blue-br); border-radius: var(--radius);
        font-size: 12px; color: var(--blue); margin-top: 14px;
    }
</style>
@endpush

@section('content')

    {{-- Stats --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-label">Total Rules</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-sub">In knowledge base</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Embeddings</div>
            <div class="stat-value">{{ $stats['embeddings'] }}</div>
            <div class="stat-sub">Vectors indexed</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Sync Coverage</div>
            <div class="stat-value">
                {{ $stats['total'] > 0 ? round(($stats['synced'] / $stats['total']) * 100) : 0 }}%
            </div>
            <div class="stat-sub">{{ $stats['synced'] }} / {{ $stats['total'] }} rules embedded</div>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-card">
        <div class="table-header">
            <span class="table-title">All Rules</span>
            <div class="search-input">
                <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--hint)">
                    <circle cx="6.5" cy="6.5" r="4.5"/><path d="M10 10l3 3"/>
                </svg>
                <input type="text" id="search" placeholder="Filter rules..." oninput="filterRules(this.value)">
            </div>
        </div>

        @if($rules->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <h3>No rules yet</h3>
                <p>Add your first company rule and it will be automatically embedded into the RAG vector store.</p>
                <button class="btn btn-primary" style="margin-top:8px" onclick="openCreate()">Add First Rule</button>
            </div>
        @else
            <table class="rules-table" id="rules-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Rule Content</th>
                        <th>Added</th>
                        <th>Embedded</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rules as $rule)
                        @php
                            $isEmbedded = \App\Models\RagEmbedding::where('source_id', $rule->id)
                                            ->where('source_type', 'rule')->exists();
                        @endphp
                        <tr data-content="{{ strtolower($rule->content) }}">
                            <td class="rule-id">{{ $rule->id }}</td>
                            <td class="rule-content">{{ $rule->content }}</td>
                            <td class="rule-date">{{ $rule->created_at->format('M d, Y') }}</td>
                            <td class="rule-status">
                                <span class="embed-badge {{ $isEmbedded ? 'embed-yes' : 'embed-no' }}">
                                    <span class="embed-dot"></span>
                                    {{ $isEmbedded ? 'Synced' : 'Pending' }}
                                </span>
                            </td>
                            <td class="rule-actions">
                                <div class="actions-row">
                                    <button class="btn btn-ghost btn-sm"
                                        onclick="openEdit({{ $rule->id }}, {{ json_encode($rule->content) }})">
                                        Edit
                                    </button>
                                    <button class="btn btn-danger btn-sm"
                                        onclick="openDelete({{ $rule->id }}, {{ json_encode(Str::limit($rule->content, 80)) }})">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>


    {{-- ── CREATE Modal ── --}}
    <div class="modal-backdrop hidden" id="create-modal" onclick="closeOnBackdrop(event, 'create-modal')">
        <div class="modal">
            <div class="modal-head">
                <h3>Add New Rule</h3>
                <button class="modal-close" onclick="closeModal('create-modal')">✕</button>
            </div>
            <form action="{{ route('rules.store') }}" method="POST" id="create-form">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="create-content">Rule Content</label>
                        <textarea
                            class="form-textarea"
                            id="create-content"
                            name="content"
                            placeholder="e.g. Employees must arrive before 9:00 AM."
                            maxlength="1000"
                            oninput="updateCounter('create-content','create-counter',1000)"
                            required
                        ></textarea>
                        <div class="char-counter" id="create-counter">0 / 1000</div>
                    </div>
                    @if($errors->has('content'))
                        <div class="form-error">{{ $errors->first('content') }}</div>
                    @endif
                    <div class="pipeline-notice">
                        ⚡ This rule will be automatically embedded into the vector store via the RAG pipeline.
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn btn-ghost" onclick="closeModal('create-modal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Rule</button>
                </div>
            </form>
        </div>
    </div>


    {{-- ── EDIT Modal ── --}}
    <div class="modal-backdrop hidden" id="edit-modal" onclick="closeOnBackdrop(event, 'edit-modal')">
        <div class="modal">
            <div class="modal-head">
                <h3>Edit Rule</h3>
                <button class="modal-close" onclick="closeModal('edit-modal')">✕</button>
            </div>
            <form id="edit-form" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="edit-content">Rule Content</label>
                        <textarea
                            class="form-textarea"
                            id="edit-content"
                            name="content"
                            maxlength="1000"
                            oninput="updateCounter('edit-content','edit-counter',1000)"
                            required
                        ></textarea>
                        <div class="char-counter" id="edit-counter">0 / 1000</div>
                    </div>
                    <div class="pipeline-notice">
                        ⚡ Saving will trigger a re-embedding of this rule in the vector store.
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn btn-ghost" onclick="closeModal('edit-modal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Rule</button>
                </div>
            </form>
        </div>
    </div>


    {{-- ── DELETE Modal ── --}}
    <div class="modal-backdrop hidden" id="delete-modal" onclick="closeOnBackdrop(event, 'delete-modal')">
        <div class="modal">
            <div class="modal-head">
                <h3>Delete Rule</h3>
                <button class="modal-close" onclick="closeModal('delete-modal')">✕</button>
            </div>
            <form id="delete-form" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <div class="delete-warning">
                        ⚠ This action is permanent. The rule and its vector embedding will both be removed.
                    </div>
                    <div class="delete-rule-preview" id="delete-preview"></div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn btn-ghost" onclick="closeModal('delete-modal')">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete Rule</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    // ── Modal helpers
    function openModal(id)  { document.getElementById(id).classList.remove('hidden'); document.body.style.overflow = 'hidden'; }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.body.style.overflow = ''; }
    function closeOnBackdrop(e, id) { if (e.target === document.getElementById(id)) closeModal(id); }

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') ['create-modal','edit-modal','delete-modal'].forEach(closeModal);
    });

    // ── Create
    function openCreate() {
        document.getElementById('create-content').value = '';
        updateCounter('create-content','create-counter',1000);
        openModal('create-modal');
        setTimeout(() => document.getElementById('create-content').focus(), 80);
    }

    // ── Edit
    function openEdit(id, content) {
        document.getElementById('edit-form').action = `/dashboard/${id}`;
        const ta = document.getElementById('edit-content');
        ta.value = content;
        updateCounter('edit-content','edit-counter',1000);
        openModal('edit-modal');
        setTimeout(() => { ta.focus(); ta.setSelectionRange(ta.value.length, ta.value.length); }, 80);
    }

    // ── Delete
    function openDelete(id, preview) {
        document.getElementById('delete-form').action = `/dashboard/${id}`;
        document.getElementById('delete-preview').textContent = preview;
        openModal('delete-modal');
    }

    // ── Char counter
    function updateCounter(taId, counterId, max) {
        const len = document.getElementById(taId).value.length;
        const el  = document.getElementById(counterId);
        el.textContent = `${len} / ${max}`;
        el.className = 'char-counter' + (len > max * .9 ? (len >= max ? ' over' : ' warn') : '');
    }

    // ── Search / filter
    function filterRules(q) {
        const term = q.toLowerCase().trim();
        document.querySelectorAll('#rules-table tbody tr').forEach(row => {
            const content = row.dataset.content || '';
            row.style.display = (!term || content.includes(term)) ? '' : 'none';
        });
    }

    // ── Auto-open create modal on validation error
    @if($errors->has('content') && old('_token'))
        openCreate();
    @endif
</script>
@endpush