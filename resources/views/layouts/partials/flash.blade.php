@if(session('success'))
    <div class="alert alert-good">
        <span>{{ session('success') }}</span>
        <button type="button" class="icon-btn" onclick="this.parentElement.remove()">✕</button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-bad">
        <span>{{ session('error') }}</span>
        <button type="button" class="icon-btn" onclick="this.parentElement.remove()">✕</button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-bad">
        <div>
            <strong>Validasi gagal:</strong> {{ $errors->first() }}
        </div>
        <button type="button" class="icon-btn" onclick="this.parentElement.remove()">✕</button>
    </div>
@endif
