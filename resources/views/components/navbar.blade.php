<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<nav class="navbar navbar-expand-lg custom-navbar border-bottom">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="/">Tugas PWL</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="nav" class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/user">List User</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('user.create') }}">Tambah User</a></li>
            </ul>
        </div>
    </div>
</nav>
<style>
.custom-navbar {
    background-color: #E9D5FF;               
    font-family: 'Poppins', sans-serif;       
}
.custom-navbar .navbar-brand,
.custom-navbar .nav-link {
    color: #5B21B6 !important;             
    font-weight: 500;
    transition: color 0.3s ease;
}
.custom-navbar .navbar-brand:hover,
.custom-navbar .nav-link:hover {
    color: #7C3AED !important;             
}
.navbar-toggler {
    border-color: #5B21B6;                  
}
.navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%235B21B6' viewBox='0 0 30 30'%3E%3Cpath stroke='rgba%285,5,5,0.5%29' stroke-linecap='round' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
}
</style>
