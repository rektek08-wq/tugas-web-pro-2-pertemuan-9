<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

```
<title>{{ config('app.name', 'Laravel') }}</title>

<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Bootstrap 3 -->
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>
```

</head>
<body>

<nav class="navbar navbar-default">
    <div class="container">

```
    <div class="navbar-header">
        <a class="navbar-brand" href="{{ url('/') }}">
            Laravel
        </a>
    </div>

    <ul class="nav navbar-nav">
        <li>
            <a href="{{ route('produk.index') }}">
                Produk
            </a>
        </li>
    </ul>

    <ul class="nav navbar-nav navbar-right">

        @auth
            <li class="dropdown">
                <a href="#"
                   class="dropdown-toggle"
                   data-toggle="dropdown"
                   role="button">

                    {{ Auth::user()->name }}
                    <span class="caret"></span>

                </a>

                <ul class="dropdown-menu">

                    <li>
                        <form method="POST"
                              action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                    class="btn btn-link">
                                Logout
                            </button>
                        </form>
                    </li>

                </ul>
            </li>
        @endauth

    </ul>

</div>
```

</nav>

<div class="container">

```
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@yield('content')
```

</div>

</body>
</html>
