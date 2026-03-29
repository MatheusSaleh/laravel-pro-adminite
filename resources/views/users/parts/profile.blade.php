<div class="card">
    <form action="{{ route('users.updateProfile', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
    <div class="card-header">
        Perfil
    </div>
    <div class="card-body">
        <div class="mb-3">
            <label for="name" class="form-label">Tipo de Pessoa</label>
            <select
                name="type"
                class="form-control @error('type') is-invalid @enderror"
                >
                @foreach (['PJ', 'PF'] as $type)
                    <option value="{{ $type }}" {{ old('type', $user->profile->type ?? '') == $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
            @error('type')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Endereço</label>
            <input type="text" class="form-control @error('address') is-invalid @enderror" id="address"
                name="address" value="{{ old('endereco', $user->profile->endereco ?? '') }}">
            @error('address')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">Salvar</button>

    </div>
    </form>

</div>
