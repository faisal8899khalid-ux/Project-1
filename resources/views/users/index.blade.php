<x-app-layout>
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h4 fw-bold text-dark mb-1">Users</h1>
                    <p class="text-muted mb-0">Manage application users</p>
                </div>
                <form method="get" class="d-flex" action="{{ route('users.index') }}">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search users..." class="form-control-modern me-2" />
                    <button class="btn btn-outline-modern">Search</button>
                </form>
            </div>
        </div>

        <div class="table-modern">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="fw-semibold">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '-' }}</td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 rounded-pill text-capitalize">{{ $user->role }}</span>
                        </td>
                        <td>{{ $user->created_at?->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No users found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
