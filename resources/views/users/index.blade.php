@extends('layouts.default')

@section('page-title', 'Usuários')

@section('content')

@section('page-actions')
    <a href="{{ route('users.create') }}" class="btn btn-primary">Create User</a>
@endsection

<div x-data="deleteUserModal()">

    <h3>Lista de Usuários</h3>

    @can('destroy', App\Models\User::class)
        <p class="text-muted">
            Você tem permissão para apagar usuários.
        </p>
    @endcan

    <form action="{{ route('users.index') }}" method="GET" style="width: 300px">
        <div class="input-group input-group-sm">
            <input type="text" name="keyword" placeholder="Search..." value="{{ request('keyword') }}" class="form-control" />
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($users as $user)
                <tr>
                    <th>{{ $user->id }}</th>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-primary">
                            Edit
                        </a>

                        <button
                            type="button"
                            class="btn btn-sm btn-danger"
                            @click="openModal({{ $user->id }}, @js($user->name))"
                        >
                            Delete
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $users->links() }}

    <!-- FORM GLOBAL -->
    <form x-ref="deleteForm" method="POST">
        @csrf
        @method('DELETE')
    </form>

    <!-- MODAL BOOTSTRAP -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Confirmar exclusão</h5>
                    <button type="button" class="btn-close" @click="closeModal()"></button>
                </div>

                <div class="modal-body">
                    Tem certeza que deseja apagar o usuário
                    <strong x-text="userName"></strong>?
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" @click="closeModal()">
                        Cancelar
                    </button>

                    <button type="button" class="btn btn-danger" @click="confirmDelete()">
                        Sim, apagar
                    </button>
                </div>

            </div>
        </div>
    </div>

</div>

<script>
function deleteUserModal() {
    return {
        userId: null,
        userName: '',
        modal: null,

        openModal(id, name) {
            this.userId = id
            this.userName = name

            if (!this.modal) {
                this.modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'))
            }

            this.modal.show()
        },

        closeModal() {
            if (this.modal) {
                this.modal.hide()
            }
        },

        confirmDelete() {
            let form = this.$refs.deleteForm
            form.action = `/users/${this.userId}`
            form.submit()
        }
    }
}
</script>

@endsection
