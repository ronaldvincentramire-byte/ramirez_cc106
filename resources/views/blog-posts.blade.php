<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Starter Page</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css">
    <style>
        .app-sidebar { background: #f8f9fa !important; }
        .app-sidebar .nav-link { color: #6c757d !important; }
        .app-sidebar .nav-link.active { background: #e9ecef !important; color: #000 !important; }
    </style>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" data-lte-toggle="sidebar" href="#"><i class="bi bi-list"></i></a></li>
                <li class="nav-item d-none d-md-inline-block"><a href="/users" class="nav-link"><i class="bi bi-box-seam me-1"></i> AdminLTE 4</a></li>
                <li class="nav-item d-none d-md-inline-block"><a href="/blog" class="nav-link"><i class="bi bi-eye me-1"></i> Live preview</a></li>
                <li class="nav-item d-none d-md-inline-block"><a href="/users" class="nav-link"><i class="bi bi-book me-1"></i> Documentation</a></li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-search"></i> Search</a></li>
                @if(auth()->check())
                    <li class="nav-item"><span class="nav-link fw-bold">{{ auth()->user()->name }}</span></li>
                    <li class="nav-item"><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-danger mt-1">Logout</button></form></li>
                @else
                    <li class="nav-item"><a href="/login" class="btn btn-sm btn-primary mt-1">Login</a></li>
                    <li class="nav-item"><a href="/register" class="btn btn-sm btn-success mt-1 ms-1">Register</a></li>
                @endif
            </ul>
        </div>
    </nav>
    <aside class="app-sidebar shadow" data-bs-theme="light">
        <div class="sidebar-wrapper">
            <div class="p-2"><input type="text" class="form-control form-control-sm" placeholder="Filter menu..."></div>
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
                    <li class="nav-item"><a href="/blog" class="nav-link active"><i class="nav-icon bi bi-speedometer2"></i><p>Dashboard <i class="nav-arrow bi bi-chevron-right"></i></p></a></li>
                    <li class="nav-item"><a href="/users" class="nav-link"><i class="nav-icon bi bi-file-earmark"></i><p>Starter Page</p></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-palette"></i><p>Theme Generate</p></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-grid"></i><p>Widgets <i class="nav-arrow bi bi-chevron-right"></i></p></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-layout-sidebar"></i><p>Layout Options <span class="badge bg-danger ms-1">6</span> <i class="nav-arrow bi bi-chevron-right"></i></p></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-ui-checks"></i><p>UI Elements <i class="nav-arrow bi bi-chevron-right"></i></p></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-envelope"></i><p>Mailbox <i class="nav-arrow bi bi-chevron-right"></i></p></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-pencil-square"></i><p>Forms <i class="nav-arrow bi bi-chevron-right"></i></p></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-table"></i><p>Tables <i class="nav-arrow bi bi-chevron-right"></i></p></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-bar-chart"></i><p>Charts <i class="nav-arrow bi bi-chevron-right"></i></p></a></li>
                    <li class="nav-header">PAGES</li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-file"></i><p>Pages <i class="nav-arrow bi bi-chevron-right"></i></p></a></li>
                    <li class="nav-item"><a href="/users" class="nav-link"><i class="nav-icon bi bi-people"></i><p>Users</p></a></li>
                    <li class="nav-header">EXAMPLES</li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-person-lock"></i><p>Auth <i class="nav-arrow bi bi-chevron-right"></i></p></a></li>
                    <li class="nav-header">MULTI LEVEL EXAMPLE</li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Level 1</p></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Level 1</p></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Level 1</p></a></li>
                    <li class="nav-item"><a href="/blog" class="nav-link"><i class="nav-icon bi bi-pencil-square"></i><p>Blog Posts</p></a></li>
                </ul>
            </nav>
        </div>
    </aside>
    <main class="app-main">
        <div class="app-content-header"><div class="container-fluid"><div class="row"><div class="col-sm-6"><h3 class="mb-0 fw-bold">Starter Page</h3></div></div></div></div>
        <div class="app-content"><div class="container-fluid">
            <h4 class="fw-bold mb-3">Blog Management</h4>
            <div class="card shadow-sm mb-3">
                <div class="card-header border-bottom border-primary border-2"><h3 class="card-title">Create Post</h3></div>
                <div class="card-body">
                    <form method="POST" action="/blog">@csrf
                        <input type="text" name="title" class="form-control mb-2" placeholder="Title" required>
                        <textarea name="content" class="form-control mb-2" rows="3" placeholder="Content..." required></textarea>
                        <button class="btn btn-primary">Post</button>
                    </form>
                </div>
            </div>
            <div class="card shadow-sm">
                <div class="card-header border-bottom border-primary border-2"><h3 class="card-title">Posts List</h3></div>
                <div class="card-body p-0">
                    <table class="table table-bordered mb-0 align-middle">
                        <thead><tr><th>Title</th><th>Author</th><th>Content</th><th style="width:260px;">Action</th></tr></thead>
                        <tbody>
                            @forelse($posts as $post)
                            <tr>
                                <td><strong>{{ $post->title }}</strong></td>
                                <td>{{ $post->user->name ?? '' }}</td>
                                <td>{{ $post->content }}</td>
                                <td>
                                    @if($post->user_id == auth()->id())
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-sm btn-warning" onclick="document.getElementById('edit-post-{{ $post->id }}').classList.toggle('d-none')">Edit</button>
                                        <form method="POST" action="/blog/{{ $post->id }}" onsubmit="return confirm('Delete this post?')">@csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </div>
                                    <form id="edit-post-{{ $post->id }}" class="d-none mt-2" method="POST" action="/blog/{{ $post->id }}">@csrf @method('PUT')
                                        <input type="text" name="title" value="{{ $post->title }}" class="form-control form-control-sm mb-1" required>
                                        <textarea name="content" class="form-control form-control-sm mb-1" rows="2" required>{{ $post->content }}</textarea>
                                        <button class="btn btn-sm btn-primary">Save</button>
                                    </form>
                                    @else
                                    <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-4">No posts yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div></div>
    </main>
    <footer class="app-footer"><div class="float-end d-none d-sm-inline">CC106</div><strong>Copyright © 2014-2026 <a href="#">AdminLTE.io</a>.</strong> All rights reserved.</footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"></script>
</body>
</html>