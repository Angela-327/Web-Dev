<nav class="navbar navbar-expand bg-body-tertiary py-3 px-4 border-bottom">
  <div class="container-fluid">
    <a class="navbar-brand fs-3" href="#">MyBlog</a>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-0 gap-3 fs-5">
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="{{ route('myblog.users.list') }}">Users</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="{{ route('myblog.blogs.list') }}">Blogs</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="{{ route('myblog_index') }}">New Blog</a>
        </li>
        
      </ul>
    </div>
  </div>
</nav>
