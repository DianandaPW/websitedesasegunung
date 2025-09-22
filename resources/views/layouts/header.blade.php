<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<header class="bg-success text-white shadow-sm py-3 px-4 d-flex align-items-center justify-content-between">
    <!-- Kiri: Profil Admin -->
    <div class="d-flex align-items-center">
        <img src="{{ asset('images/admin.png') }}" alt="Admin" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
        <span class="fw-semibold">{{ Auth::user()->name ?? 'Admin' }}</span>
    </div>

    <!-- Tengah: Judul -->
    <div class="flex-grow-1 text-center">
        <h4 class="mb-0 fw-bold fs-5">Admin Website Desa</h4>
    </div>

    <!-- Kanan: Tombol Logout -->
    <div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger d-flex align-items-center">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </button>
        </form>
    </div>
</header>
