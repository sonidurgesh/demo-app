
<div class="row">

    <div class="col-md-6 mb-3">
        <label class="form-label">Miner Name <span class="text-danger">*</span></label>

        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $miner->name ?? '') }}"
               required>

        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">IP Address <span class="text-danger">*</span></label>

        <input type="text"
               name="ip_address"
               class="form-control @error('ip_address') is-invalid @enderror"
               value="{{ old('ip_address', $miner->ip_address ?? '') }}"
               placeholder="192.168.1.100"
               required>

        @error('ip_address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Pool URL <span class="text-danger">*</span></label>

        <input type="text"
               name="pool_url"
               class="form-control @error('pool_url') is-invalid @enderror"
               value="{{ old('pool_url', $miner->pool_url ?? '') }}"
               placeholder="stratum+tcp://pool.example.com:3333"
               required>

        @error('pool_url')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Worker Name <span class="text-danger">*</span></label>

        <input type="text"
               name="worker_name"
               class="form-control @error('worker_name') is-invalid @enderror"
               value="{{ old('worker_name', $miner->worker_name ?? '') }}"
               required>

        @error('worker_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Status</label>

        <select name="status" class="form-select">
            <option value="1"
                {{ (string) old('status', isset($miner) ? (int) $miner->status : 1) === '1' ? 'selected' : '' }}>
                Active
            </option>

            <option value="0"
                {{ (string) old('status', isset($miner) ? (int) $miner->status : 1) === '0' ? 'selected' : '' }}>
                Inactive
            </option>
        </select>

        @error('status')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

</div>
