<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>menejement data buku</title>
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
</head>
<body>
<div class="container">
    <h1>menejemen data buku</h1>
    @if (Auth::check())
    <div style="text-align: center;margin-bottom: 10px">
    <p style="margin-bottom: 10px">Anda login sebagai: <strong>{{  Auth::user()->name }}</strong></p>
        <form action="{{ route('logout') }}" method="post">
            @csrf
            <button type="submit" class="tombol">Logout</button>
        </form>
        </div>
    @endif
    <div class="nav">
        <ul>
              <li><a href="/buku">Buku</a></li>
              <li><a href="/kategori">Kategori</a></li>
               <li><a href="/penerbit">Penerbit</a></li>
         </ul>

    </div>
