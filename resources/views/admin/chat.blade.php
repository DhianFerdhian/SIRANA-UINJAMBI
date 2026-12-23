@extends('layouts.app')

@section('title', 'Chat Admin - SIRANA')

@section('content')
<div class="container">
    <h2>💬 Chat Center (Admin)</h2>

    <div style="display:grid; grid-template-columns: 1fr 2fr; gap: 20px;">
        <div class="card" style="padding:0; height: 560px; display:flex; flex-direction:column; position:relative;">
            <div style="padding:15px; border-bottom:1px solid #eee;">
                <h3 style="margin:0 0 10px 0; font-size:16px; border:none; padding:0;">Daftar Chat</h3>
                <input type="text" id="cariUser" placeholder="🔍 Cari atau mulai obrolan baru" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:20px;">
            </div>
            <div id="daftarUser" style="flex:1; overflow-y:auto;"></div>
        </div>

        <div class="card" style="display:flex; flex-direction:column; height: 560px;">
            @if ($selectedUser)
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                    <h3 style="margin:0; padding-bottom:10px; border-bottom:1px solid #eee; flex:1;">Chat dengan: {{ $selectedUser->nama }}</h3>
                    <button id="hapusSemuaChat" class="btn btn-danger" style="margin-left:10px;">🗑️ Hapus Semua Chat</button>
                </div>

                <div id="chat-box-admin" style="flex:1; overflow-y:auto; padding:15px; background:#e5ddd5; border-radius:10px;"></div>

                <div style="position:relative;">
                    <form id="form-chat-admin" enctype="multipart/form-data" style="display:flex; gap:8px; margin-top:15px; flex-wrap:wrap; align-items:center;">
                        <textarea id="input-pesan-admin" rows="1" placeholder="Balas pesan... (Enter kirim)" style="flex:1; padding:12px; border:1px solid #ccc; border-radius:25px; min-width:150px; resize:none; font-family:inherit; font-size:14px;"></textarea>
                        <button type="button" id="btn-emoji-stiker-admin" class="btn btn-primary" style="padding:10px 14px; border-radius:50%;" title="Emoticon & Stiker">😀</button>
                        <label for="file-chat-admin" class="btn btn-primary" style="cursor:pointer; padding:10px 14px; border-radius:50%;" title="Upload File">📎</label>
                        <input type="file" id="file-chat-admin" accept="image/*,video/*,.pdf,.doc,.docx,.xls,.xlsx" style="display:none;">
                        <button type="button" id="btn-rekam-admin" class="btn btn-primary" style="padding:10px 14px; border-radius:50%;" title="Rekam Suara">🎤</button>
                        <button type="submit" class="btn-submit" style="padding:10px 22px; border-radius:25px;">Kirim</button>
                    </form>

                    <div id="panel-emoji-stiker-admin" style="display:none; position:absolute; bottom:70px; right:0; background:#fff; border:1px solid #ccc; border-radius:12px; padding:10px; width:320px; box-shadow:0 4px 12px rgba(0,0,0,0.2); z-index:50;">
                        <div style="display:flex; border-bottom:1px solid #eee; margin-bottom:8px;">
                            <button type="button" id="tab-emoji-admin" style="flex:1; padding:8px; border:none; background:#e9ecef; cursor:pointer; font-weight:bold; border-radius:6px 0 0 0;">😀 Emoticon</button>
                            <button type="button" id="tab-stiker-admin" style="flex:1; padding:8px; border:none; background:#fff; cursor:pointer; font-weight:bold; border-radius:0 6px 0 0;">🖼️ Stiker</button>
                        </div>
                        <div id="konten-emoji-admin" style="display:flex; flex-wrap:wrap; gap:6px; font-size:22px; max-height:180px; overflow-y:auto;">
                            <span onclick="sisipEmojiAdmin('😀')" style="cursor:pointer;">😀</span>
                            <span onclick="sisipEmojiAdmin('😁')" style="cursor:pointer;">😁</span>
                            <span onclick="sisipEmojiAdmin('😂')" style="cursor:pointer;">😂</span>
                            <span onclick="sisipEmojiAdmin('🤣')" style="cursor:pointer;">🤣</span>
                            <span onclick="sisipEmojiAdmin('😊')" style="cursor:pointer;">😊</span>
                            <span onclick="sisipEmojiAdmin('😍')" style="cursor:pointer;">😍</span>
                            <span onclick="sisipEmojiAdmin('👍')" style="cursor:pointer;">👍</span>
                            <span onclick="sisipEmojiAdmin('🙏')" style="cursor:pointer;">🙏</span>
                            <span onclick="sisipEmojiAdmin('❤️')" style="cursor:pointer;">❤️</span>
                            <span onclick="sisipEmojiAdmin('🔥')" style="cursor:pointer;">🔥</span>
                        </div>
                        <div id="konten-stiker-admin" style="display:none;">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                                <strong style="font-size:13px;">Stiker Saya</strong>
                                <button type="button" id="btn-buat-stiker-panel-admin" style="background:#1a3d7c; color:#fff; border:none; padding:6px 10px; border-radius:6px; cursor:pointer; font-size:12px;">+ Buat Stiker</button>
                            </div>
                            <div id="daftar-stiker-admin" style="display:grid; grid-template-columns:repeat(4,1fr); gap:6px; max-height:180px; overflow-y:auto;">
                                <p style="grid-column:1/-1; text-align:center; color:#888; font-size:12px;">Memuat...</p>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div style="display:flex; align-items:center; justify-content:center; height:100%; color:#888;">
                    Pilih pengguna di sebelah kiri untuk mulai chat.
                </div>
            @endif
        </div>
    </div>
</div>

<div id="modal-stiker-admin" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:1100; justify-content:center; align-items:center;">
    <div style="background:#fff; padding:20px; border-radius:12px; max-width:400px; width:90%; text-align:center;">
        <h4>Buat Stiker dari Foto</h4>
        <input type="file" id="input-stiker-admin" accept="image/*" style="margin:10px 0;">
        <div><img id="preview-stiker-admin" style="max-width:100%; max-height:250px; display:none; border-radius:10px;"></div>
        <div style="margin-top:10px; display:flex; gap:10px; justify-content:center;">
            <button type="button" id="simpan-stiker-admin" class="btn-submit" style="padding:10px 20px;">Simpan Stiker</button>
            <button type="button" id="tutup-stiker-admin" class="btn btn-danger" style="padding:10px 20px;">Batal</button>
        </div>
    </div>
</div>

{{-- Lightbox gambar --}}
<div id="img-lightbox" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.9); z-index:1200; align-items:center; justify-content:center; padding:20px;">
    <button type="button" onclick="closeImgLightbox()" style="position:absolute; top:20px; right:25px; background:#dc3545; color:#fff; border:none; border-radius:50%; width:42px; height:42px; font-size:20px; cursor:pointer; font-weight:bold;">✖</button>
    <img id="img-lightbox-src" src="" style="max-width:90vw; max-height:80vh; border-radius:10px; box-shadow:0 10px 40px rgba(0,0,0,0.6); object-fit:contain; background:#fff;">
    <a id="img-lightbox-download" href="#" download style="position:absolute; bottom:25px; left:50%; transform:translateX(-50%); background:#28a745; color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none; font-weight:600;">⬇️ Unduh Foto</a>
</div>

{{-- Modal preview dokumen --}}
<div id="doc-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.8); z-index:1200; align-items:center; justify-content:center; padding:20px;">
    <div style="background:#fff; border-radius:12px; width:90vw; max-width:900px; height:85vh; display:flex; flex-direction:column; overflow:hidden;">
        <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 16px; border-bottom:1px solid #eee;">
            <strong id="doc-modal-title" style="color:#1a3d7c;">Preview Dokumen</strong>
            <button type="button" onclick="closeDocModal()" style="background:#dc3545; color:#fff; border:none; border-radius:6px; padding:6px 12px; cursor:pointer; font-weight:600;">✖ Tutup</button>
        </div>
        <div id="doc-modal-content" style="flex:1; overflow:auto; background:#f5f5f5;"></div>
        <div style="padding:12px 16px; border-top:1px solid #eee; display:flex; gap:8px; justify-content:flex-end;">
            <a id="doc-modal-download" href="#" download class="btn-submit" style="text-decoration:none;">⬇️ Unduh</a>
        </div>
    </div>
</div>

<div id="chat-admin-data" hidden
     data-semua="{{ json_encode($semuaPeminjam) }}"
     data-pernah="{{ json_encode($pernahChat) }}"
     data-selected-user-id="{{ $userId }}"
     data-api-chat="{{ url('/api/chat') }}"
     data-api-kirim="{{ url('/api/chat/kirim') }}"
     data-api-unduh="{{ url('/api/chat/unduh') }}"
     data-api-stiker="{{ url('/api/chat/stiker') }}"
     data-api-hapus-pesan="{{ url('/api/chat/hapus-pesan') }}"
     data-api-hapus-user="{{ url('/api/chat/hapus-user') }}"
     data-storage-stiker="{{ url('/storage/chat/stiker') }}"
     data-csrf="{{ csrf_token() }}"></div>
@endsection

@push('scripts')
<script>
const dataEl = document.getElementById('chat-admin-data');
const semuaPeminjam = JSON.parse(dataEl.dataset.semua);
const pernahChat = JSON.parse(dataEl.dataset.pernah);
const selectedUserId = Number(dataEl.dataset.selectedUserId);
const apiChat = dataEl.dataset.apiChat;
const apiKirim = dataEl.dataset.apiKirim;
const apiUnduh = dataEl.dataset.apiUnduh;
const apiStiker = dataEl.dataset.apiStiker;
const apiHapusPesan = dataEl.dataset.apiHapusPesan;
const apiHapusUser = dataEl.dataset.apiHapusUser;
const storageStiker = dataEl.dataset.storageStiker;
const csrfToken = dataEl.dataset.csrf;

function renderDaftarChat() {
    const container = document.getElementById('daftarUser');
    const q = document.getElementById('cariUser').value.toLowerCase();
    let data = q ? semuaPeminjam : pernahChat;
    if (q) data = data.filter(u => (u.nama || '').toLowerCase().includes(q) || (u.username || '').toLowerCase().includes(q));
    if (data.length === 0) {
        container.innerHTML = q
            ? '<p style="padding:20px;color:#888;text-align:center;">Tidak ada akun ditemukan.</p>'
            : '<p style="padding:20px;color:#888;text-align:center;">Belum ada riwayat chat.</p>';
        return;
    }
    container.innerHTML = data.map(u => `
        <div style="display:flex; align-items:center; border-bottom:1px solid #eee; background:${selectedUserId == u.id ? '#eef2f8' : '#fff'};">
            <a href="?user_id=${u.id}" style="flex:1; padding:15px; text-decoration:none; color:#333;">
                <strong>${u.nama}</strong><br><small style="color:#888;">@${u.username || '-'}</small>
            </a>
        </div>`).join('');
}
document.getElementById('cariUser').addEventListener('input', renderDaftarChat);
renderDaftarChat();

// Lightbox & modal
function openImgLightbox(url, filename) {
    document.getElementById('img-lightbox-src').src = url;
    document.getElementById('img-lightbox-download').href = url + (url.includes('?') ? '&' : '?') + 'inline=0';
    document.getElementById('img-lightbox-download').setAttribute('download', filename || 'foto.jpg');
    document.getElementById('img-lightbox').style.display = 'flex';
}
function closeImgLightbox() { document.getElementById('img-lightbox').style.display = 'none'; document.getElementById('img-lightbox-src').src = ''; }
function openDocModal(url, filename) {
    const modal = document.getElementById('doc-modal');
    const content = document.getElementById('doc-modal-content');
    const title = document.getElementById('doc-modal-title');
    const dl = document.getElementById('doc-modal-download');
    title.textContent = filename || 'Preview Dokumen';
    content.innerHTML = '';
    const lower = (filename || '').toLowerCase();
    const isPdf = lower.endsWith('.pdf');
    const inlineUrl = url + (url.includes('?') ? '&' : '?') + 'inline=1';
    if (isPdf) {
        const iframe = document.createElement('iframe');
        iframe.src = inlineUrl;
        iframe.style.width = '100%'; iframe.style.height = '100%'; iframe.style.border = 'none';
        content.appendChild(iframe);
    } else {
        content.innerHTML = `<div style="padding:40px; text-align:center; color:#666;"><div style="font-size:60px;">📄</div><p style="margin-top:12px;">Preview hanya tersedia untuk PDF. Silakan unduh untuk melihat <strong>${filename}</strong>.</p></div>`;
    }
    dl.href = url; dl.setAttribute('download', filename || 'dokumen');
    modal.style.display = 'flex';
}
function closeDocModal() { document.getElementById('doc-modal').style.display = 'none'; document.getElementById('doc-modal-content').innerHTML = ''; }

if (selectedUserId > 0) {
    const chatBoxAdmin = document.getElementById('chat-box-admin');
    const formChatAdmin = document.getElementById('form-chat-admin');
    const inputPesanAdmin = document.getElementById('input-pesan-admin');
    const fileChatAdmin = document.getElementById('file-chat-admin');
    const btnEmojiStikerAdmin = document.getElementById('btn-emoji-stiker-admin');
    const panelEmojiStikerAdmin = document.getElementById('panel-emoji-stiker-admin');
    const tabEmojiAdmin = document.getElementById('tab-emoji-admin');
    const tabStikerAdmin = document.getElementById('tab-stiker-admin');
    const kontenEmojiAdmin = document.getElementById('konten-emoji-admin');
    const kontenStikerAdmin = document.getElementById('konten-stiker-admin');

    btnEmojiStikerAdmin.addEventListener('click', (e) => {
        e.stopPropagation();
        panelEmojiStikerAdmin.style.display = panelEmojiStikerAdmin.style.display === 'block' ? 'none' : 'block';
        if (panelEmojiStikerAdmin.style.display === 'block') tabEmojiAdmin.click();
    });
    tabEmojiAdmin.addEventListener('click', () => {
        kontenEmojiAdmin.style.display = 'flex'; kontenStikerAdmin.style.display = 'none';
        tabEmojiAdmin.style.background = '#e9ecef'; tabStikerAdmin.style.background = '#fff';
    });
    tabStikerAdmin.addEventListener('click', () => {
        kontenEmojiAdmin.style.display = 'none'; kontenStikerAdmin.style.display = 'block';
        tabStikerAdmin.style.background = '#e9ecef'; tabEmojiAdmin.style.background = '#fff';
        loadDaftarStikerAdmin();
    });
    document.addEventListener('click', function(e) {
        if (panelEmojiStikerAdmin.style.display === 'block') {
            if (!panelEmojiStikerAdmin.contains(e.target) && e.target !== btnEmojiStikerAdmin) panelEmojiStikerAdmin.style.display = 'none';
        }
    });
    window.sisipEmojiAdmin = function(emoji) { inputPesanAdmin.value += emoji; inputPesanAdmin.focus(); panelEmojiStikerAdmin.style.display = 'none'; };

    async function loadDaftarStikerAdmin() {
        const container = document.getElementById('daftar-stiker-admin');
        const res = await fetch(`${apiStiker}?t=${Date.now()}`);
        const data = await res.json();
        if (data.length === 0) { container.innerHTML = '<p style="grid-column:1/-1; text-align:center; color:#888; font-size:12px;">Belum ada stiker.</p>'; return; }
        container.innerHTML = data.map(s => `
            <div style="position:relative;">
                <img src="${storageStiker}/${s.file}" style="width:100%; aspect-ratio:1; object-fit:contain; cursor:pointer; border-radius:6px; background:#f0f0f0;" onclick="kirimStikerAdmin('${s.file}')">
                <button onclick="hapusStikerAdmin(${s.id}, '${s.file}', event)" style="position:absolute; top:2px; right:2px; background:#dc3545; color:#fff; border:none; border-radius:50%; width:20px; height:20px; font-size:12px; cursor:pointer; line-height:1; display:flex; align-items:center; justify-content:center; font-weight:bold;">✖</button>
            </div>`).join('');
    }
    window.kirimStikerAdmin = async function(namaFile) {
        const fd = new FormData(); fd.append('pesan', ''); fd.append('stiker', namaFile); fd.append('target_id', selectedUserId); fd.append('_token', csrfToken);
        await fetch(apiKirim, { method: 'POST', body: fd }); panelEmojiStikerAdmin.style.display = 'none'; loadChatAdmin();
    };
    window.hapusStikerAdmin = async function(id, namaFile, event) {
        event.stopPropagation();
        if (!confirm(`Hapus stiker "${namaFile}"?`)) return;
        const fd = new FormData(); fd.append('id', id); fd.append('_token', csrfToken);
        const res = await fetch(`${apiStiker}/hapus`, { method: 'POST', body: fd });
        const data = await res.json();
        if (data.status === 'success') loadDaftarStikerAdmin(); else alert('Gagal: ' + data.message);
    };

    const modalStikerAdmin = document.getElementById('modal-stiker-admin');
    document.getElementById('btn-buat-stiker-panel-admin').addEventListener('click', () => {
        document.getElementById('input-stiker-admin').value = ''; document.getElementById('preview-stiker-admin').style.display = 'none'; modalStikerAdmin.style.display = 'flex';
    });
    document.getElementById('tutup-stiker-admin').addEventListener('click', () => { modalStikerAdmin.style.display = 'none'; });
    document.getElementById('input-stiker-admin').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) { const reader = new FileReader(); reader.onload = ev => { const img = document.getElementById('preview-stiker-admin'); img.src = ev.target.result; img.style.display = 'block'; }; reader.readAsDataURL(file); }
    });
    document.getElementById('simpan-stiker-admin').addEventListener('click', async function() {
        const f = document.getElementById('input-stiker-admin').files[0];
        if (!f) { alert('Pilih foto dulu!'); return; }
        this.disabled = true; this.textContent = 'Menyimpan...';
        const fd = new FormData(); fd.append('image', f); fd.append('_token', csrfToken);
        try {
            const res = await fetch(apiStiker, { method: 'POST', body: fd });
            const data = await res.json();
            if (data.status === 'success') { await kirimStikerAdmin(data.stiker); modalStikerAdmin.style.display = 'none'; } else alert('Gagal: ' + data.message);
        } catch (err) { alert(err.message); }
        finally { this.disabled = false; this.textContent = 'Simpan Stiker'; }
    });

    window.hapusPesanAdmin = async function(id) {
        if (!confirm('Hapus pesan ini?')) return;
        const fd = new FormData(); fd.append('message_id', id); fd.append('_token', csrfToken);
        const res = await fetch(apiHapusPesan, { method: 'POST', body: fd });
        const data = await res.json();
        if (data.status === 'success') loadChatAdmin(); else alert('Gagal: ' + data.message);
    };

    document.getElementById('hapusSemuaChat').addEventListener('click', async () => {
        if (!confirm('Hapus SEMUA riwayat chat dengan user ini?')) return;
        const fd = new FormData(); fd.append('user_id', selectedUserId); fd.append('_token', csrfToken);
        const res = await fetch(apiHapusUser, { method: 'POST', body: fd });
        const data = await res.json();
        if (data.status === 'success') chatBoxAdmin.innerHTML = '<p style="text-align:center;color:#888;">Belum ada pesan.</p>'; else alert('Gagal: ' + data.message);
    });

    let mediaRecorderAdmin, audioChunksAdmin = [], isRecordingAdmin = false;
    document.getElementById('btn-rekam-admin').addEventListener('click', async function() {
        if (!isRecordingAdmin) {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                mediaRecorderAdmin = new MediaRecorder(stream); audioChunksAdmin = [];
                mediaRecorderAdmin.ondataavailable = e => { if (e.data.size > 0) audioChunksAdmin.push(e.data); };
                mediaRecorderAdmin.onstop = async () => {
                    const blob = new Blob(audioChunksAdmin, { type: 'audio/webm' });
                    const fd = new FormData(); fd.append('audio', blob, 'voice.webm'); fd.append('pesan', '🎤 Pesan Suara'); fd.append('target_id', selectedUserId); fd.append('_token', csrfToken);
                    await fetch(apiKirim, { method: 'POST', body: fd }); loadChatAdmin(); stream.getTracks().forEach(t => t.stop());
                };
                mediaRecorderAdmin.start(); isRecordingAdmin = true; this.textContent = '⏹️';
            } catch (err) { alert('Mikrofon tidak tersedia: ' + err.message); }
        } else { mediaRecorderAdmin.stop(); isRecordingAdmin = false; this.textContent = '🎤'; }
    });

    async function loadChatAdmin() {
        const res = await fetch(`${apiChat}?target_id=${selectedUserId}&t=${Date.now()}`);
        const data = await res.json();
        chatBoxAdmin.innerHTML = '';
        if (data.length === 0) { chatBoxAdmin.innerHTML = '<p style="text-align:center;color:#888;">Belum ada pesan.</p>'; return; }

        data.forEach(c => {
            const align = c.is_me ? 'right' : 'left';
            const bg = c.is_me ? '#dcf8c6' : '#fff';
            let konten = '';
            if (c.dihapus) {
                konten = `<em style="color:#888;">Pesan dihapus</em>`;
            } else {
                if (c.file) {
                    const url = `${apiUnduh}/${c.id}`;
                    const nama = c.file.name || 'file';
                    const lowerNama = nama.toLowerCase();
                    if (c.file.type === 'gambar') {
                        konten += `<img src="${url}?inline=1" alt="${nama}" style="max-width:220px; max-height:220px; border-radius:8px; display:block; cursor:zoom-in;" onclick="openImgLightbox('${url}?inline=1', '${nama}')">`;
                    } else if (c.file.type === 'video') {
                        konten += `<video src="${url}?inline=1" controls style="max-width:240px;border-radius:8px;display:block;"></video>`;
                    } else if (c.file.type === 'audio') {
                        konten += `<audio src="${url}?inline=1" controls style="display:block;"></audio>`;
                    } else if (c.file.type === 'stiker') {
                        konten += `<img src="${url}?inline=1" style="max-width:100px;display:block;">`;
                    } else {
                        const isPdf = lowerNama.endsWith('.pdf');
                        if (isPdf) {
                            konten += `
                                <div style="cursor:pointer; border:1px solid #ddd; border-radius:8px; overflow:hidden; background:#fff;" onclick="openDocModal('${url}', '${nama}')">
                                    <div style="width:220px; height:140px; background:#f5f5f5; position:relative; overflow:hidden;">
                                        <iframe src="${url}?inline=1#toolbar=0&navpanes=0&scrollbar=0&view=FitH" style="width:100%; height:280px; border:none; pointer-events:none;"></iframe>
                                    </div>
                                    <div style="padding:6px 8px; border-top:1px solid #eee; font-size:12px; font-weight:600; color:#1a3d7c; word-break:break-all;">${nama}</div>
                                    <div style="padding:0 8px 8px; font-size:11px; color:#666;">Dokumen • PDF — klik untuk lihat</div>
                                </div>`;
                        } else {
                            konten += `
                                <div style="cursor:pointer; border:1px solid #ddd; border-radius:8px; overflow:hidden; background:#fff; width:220px;" onclick="openDocModal('${url}', '${nama}')">
                                    <div style="height:100px; display:flex; align-items:center; justify-content:center; font-size:48px; background:#f5f5f5;">📄</div>
                                    <div style="padding:6px 8px; border-top:1px solid #eee; font-size:12px; font-weight:600; color:#1a3d7c; word-break:break-all;">${nama}</div>
                                    <div style="padding:0 8px 8px; font-size:11px; color:#666;">Dokumen — klik untuk lihat</div>
                                </div>`;
                        }
                    }
                }
                if (c.pesan) konten += `<div style="margin-top:${c.file ? '6px' : '0'};">${c.pesan}</div>`;
            }
            chatBoxAdmin.innerHTML += `
                <div style="margin-bottom:12px; text-align:${align};">
                    <div style="position:relative; display:inline-block; padding:10px 14px 22px 14px; border-radius:12px; max-width:75%; text-align:left; background:${bg}; color:#333; box-shadow:0 1px 2px rgba(0,0,0,0.1);">
                        ${konten}
                        <small style="position:absolute; left:8px; bottom:4px; font-size:10px; opacity:0.6;">${c.waktu}</small>
                        ${!c.dihapus && c.is_me ? `<button onclick="hapusPesanAdmin(${c.id})" style="position:absolute; right:6px; bottom:2px; background:none; border:none; color:#dc3545; font-size:13px; cursor:pointer; line-height:1;" title="Hapus pesan">🗑️</button>` : ''}
                    </div>
                </div>`;
        });
        chatBoxAdmin.scrollTop = chatBoxAdmin.scrollHeight;
    }

    formChatAdmin.addEventListener('submit', async function(e) {
        e.preventDefault();
        const pesan = inputPesanAdmin.value.trim();
        const file = fileChatAdmin.files[0];
        if (!pesan && !file) return;
        const fd = new FormData(); fd.append('pesan', pesan); fd.append('target_id', selectedUserId);
        if (file) fd.append('file', file);
        fd.append('_token', csrfToken);
        await fetch(apiKirim, { method: 'POST', body: fd });
        inputPesanAdmin.value = ''; fileChatAdmin.value = '';
        loadChatAdmin();
    });

    inputPesanAdmin.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); formChatAdmin.dispatchEvent(new Event('submit')); }
    });

    loadChatAdmin();
    setInterval(loadChatAdmin, 3000);
}
</script>
@endpush