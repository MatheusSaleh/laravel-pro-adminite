<div class="card">
    <form action="{{ route('users.updateRoles', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-header">
            Cargos
        </div>
        <div class="card-body">
            @foreach ($roles as $role)
                <div class="form-check">
                    <input class="form-check-input @error('roles') is-invalid @enderror" type="checkbox" @checked(in_array($role->name, $user->roles->pluck('name')->toArray()))
                        value="{{ $role->id }}" name="roles[]">
                    <label class="form-check-label">
                        {{ $role->name }}
                    </label>

                    @if ($loop->last)
                        @error('roles')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
            @endforeach




        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Salvar</button>

        </div>
    </form>

</div>
