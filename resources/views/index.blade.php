<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ReadLog</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">
<div class="main-card shadow-lg">
<div class="hero-box">
<div class="left-box">
<div class="logo">
Reader's Companion
</div>
<p class="subtitle">
Every story needs a reader. Every reader deserves a place to remember the stories they love
</p>
<a href="/create" class="btn btn-add">
+ Add Reading
</a>
</div>

<div class="right-box">

<div>

<img src="{{ asset('images/hero.jpg') }}" class="hero-img">

<p class="text-center text-muted mt-3">
Your Reading Companion
</p>

</div>

</div>

</div>

<hr class="my-4">

<table class="table table-hover align-middle">

<thead class="table-dark">

<tr>

<th>Title</th>
<th>Type</th>
<th>Status</th>
<th width="120">Action</th>

</tr>

</thead>

<tbody>

@forelse($readings as $reading)
<tr>

<td>

<strong>

{{ $reading->title }}

</strong>

</td>

<td>

<span class="type-text">
    {{ $reading->type }}
</span>

</td>

<td>

<span class="status-text">
    {{ $reading->status }}
</span>

</td>

<td>

<form action="/delete/{{ $reading->id }}" method="POST" style="display:inline;">

@csrf

@method('DELETE')

<button
class="btn btn-delete btn-sm"
onclick="return confirm('Delete this reading?')">

Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="4" class="text-center py-5">

<h4>

No Reading Yet 📚

</h4>

<p class="text-muted">

Click <b>Add Reading</b> to start your reading collection.

</p>

</td>

</tr>
@endforelse
</tbody>
</table>
</div>
</div>
</body>
</html>