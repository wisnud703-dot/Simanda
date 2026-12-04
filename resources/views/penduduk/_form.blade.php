<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label for="penduduk-_form-nik" class="block text-xs font-semibold text-slate-700 mb-1">NIK (16 Digit) *</label>
        <input id="penduduk-_form-nik" type="text" name="nik" maxlength="16" value="{{ old('nik', $penduduk->nik ?? '') }}" required class="block w-full rounded-xl border-slate-200 text-sm tabular-nums">
    </div>
    <div>
        <label for="penduduk-_form-no_kk" class="block text-xs font-semibold text-slate-700 mb-1">No. Kartu Keluarga (16 Digit) *</label>
        <input id="penduduk-_form-no_kk" type="text" name="no_kk" maxlength="16" value="{{ old('no_kk', $penduduk->no_kk ?? '') }}" required class="block w-full rounded-xl border-slate-200 text-sm tabular-nums">
    </div>
    <div class="sm:col-span-2">
        <label for="penduduk-_form-nama_lengkap" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
        <input id="penduduk-_form-nama_lengkap" type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $penduduk->nama_lengkap ?? '') }}" required class="block w-full rounded-xl border-slate-200 text-sm">
    </div>
    <div>
        <label for="penduduk-_form-tempat_lahir" class="block text-xs font-semibold text-slate-700 mb-1">Tempat Lahir *</label>
        <input id="penduduk-_form-tempat_lahir" type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $penduduk->tempat_lahir ?? 'Jembrana') }}" required class="block w-full rounded-xl border-slate-200 text-sm">
    </div>
    <div>
        <label for="penduduk-_form-tanggal_lahir" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir *</label>
        <input id="penduduk-_form-tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($penduduk->tanggal_lahir ?? null)->format('Y-m-d')) }}" required class="block w-full rounded-xl border-slate-200 text-sm">
    </div>
    <div>
        <label for="penduduk-_form-jenis_kelamin" class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin *</label>
        <select id="penduduk-_form-jenis_kelamin" name="jenis_kelamin" required class="block w-full rounded-xl border-slate-200 text-sm">
            <option value="L" @selected(old('jenis_kelamin', $penduduk->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $penduduk->jenis_kelamin ?? '') === 'P')>Perempuan</option>
        </select>
    </div>
    <div>
        <label for="penduduk-_form-banjar" class="block text-xs font-semibold text-slate-700 mb-1">Banjar Dinas *</label>
        <select id="penduduk-_form-banjar" name="banjar" required class="block w-full rounded-xl border-slate-200 text-sm">
            <option value="">Pilih dusun</option>
            @foreach (config('simanda.banjar_list') as $b)
                <option value="{{ $b }}" @selected(old('banjar', $penduduk->banjar ?? '') === $b)>{{ $b }}</option>
            @endforeach
        </select>
    </div>
    <div class="sm:col-span-2">
        <label for="penduduk-_form-alamat" class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap *</label>
        <input id="penduduk-_form-alamat" type="text" name="alamat" value="{{ old('alamat', $penduduk->alamat ?? '') }}" required class="block w-full rounded-xl border-slate-200 text-sm">
    </div>
    <div>
        <label for="penduduk-_form-agama" class="block text-xs font-semibold text-slate-700 mb-1">Agama</label>
        <select id="penduduk-_form-agama" name="agama" class="block w-full rounded-xl border-slate-200 text-sm">
            @foreach (config('simanda.agama_list') as $ag)
                <option value="{{ $ag }}" @selected(old('agama', $penduduk->agama ?? 'Hindu') === $ag)>{{ $ag }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="penduduk-_form-pendidikan" class="block text-xs font-semibold text-slate-700 mb-1">Pendidikan Terakhir</label>
        <select id="penduduk-_form-pendidikan" name="pendidikan" class="block w-full rounded-xl border-slate-200 text-sm">
            @foreach (config('simanda.pendidikan_list') as $pd)
                <option value="{{ $pd }}" @selected(old('pendidikan', $penduduk->pendidikan ?? '') === $pd)>{{ $pd }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="penduduk-_form-pekerjaan" class="block text-xs font-semibold text-slate-700 mb-1">Pekerjaan</label>
        <input id="penduduk-_form-pekerjaan" type="text" name="pekerjaan" value="{{ old('pekerjaan', $penduduk->pekerjaan ?? '') }}" class="block w-full rounded-xl border-slate-200 text-sm">
    </div>
    <div>
        <label for="penduduk-_form-status_perkawinan" class="block text-xs font-semibold text-slate-700 mb-1">Status Perkawinan</label>
        <select id="penduduk-_form-status_perkawinan" name="status_perkawinan" class="block w-full rounded-xl border-slate-200 text-sm">
            @foreach (config('simanda.status_perkawinan_list') as $sp)
                <option value="{{ $sp }}" @selected(old('status_perkawinan', $penduduk->status_perkawinan ?? 'Belum Kawin') === $sp)>{{ $sp }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="penduduk-_form-status_penduduk" class="block text-xs font-semibold text-slate-700 mb-1">Status Penduduk</label>
        <select id="penduduk-_form-status_penduduk" name="status_penduduk" class="block w-full rounded-xl border-slate-200 text-sm">
            @foreach (['tetap', 'pendatang', 'pindah', 'meninggal'] as $st)
                <option value="{{ $st }}" @selected(old('status_penduduk', $penduduk->status_penduduk ?? 'tetap') === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="penduduk-_form-no_hp" class="block text-xs font-semibold text-slate-700 mb-1">No. HP / WhatsApp</label>
        <input id="penduduk-_form-no_hp" type="text" name="no_hp" value="{{ old('no_hp', $penduduk->no_hp ?? '') }}" placeholder="08..." class="block w-full rounded-xl border-slate-200 text-sm">
    </div>
</div>
