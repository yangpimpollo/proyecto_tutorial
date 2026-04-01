      
<a href="{{ url('/') }}">Home</a><br><br>
<a href="{{ url('create') }}">create new account</a><br><br>      
      
      
<form action="/login" method="post">
    @csrf
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>

@if (session('status')=='Credenciales incorrectas')
    <div style="color: red; font-weight: bold; margin-bottom: 15px;">
        {{ session('status') }}
    </div>
@else
    <div style="color: green; font-weight: bold; margin-bottom: 15px;">
        {{ session('status') }}
    </div>
@endif