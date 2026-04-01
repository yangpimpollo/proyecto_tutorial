<a href="{{ url('/') }}">Home</a><br><br>
<a href="{{ url('login') }}">login</a><br><br>      

<form action="{{ url('create') }}" method="POST">
    @csrf

    <div>
        <input type="text" name="name" placeholder="name" value="{{ old('name') }}" required>
        @error('name') <p style="color: red;">{{ $message }}</p> @enderror
    </div>

    <div>
        <input type="text" name="surname" placeholder="surname" value="{{ old('surname') }}">
        @error('surname') <p style="color: red;">{{ $message }}</p> @enderror
    </div>

    <div>
        <input type="text" name="nick" placeholder="nick" value="{{ old('nick') }}" required>
        @error('nick') <p style="color: red;">{{ $message }}</p> @enderror
    </div>

    <div>
        <input type="email" name="email" placeholder="email" value="{{ old('email') }}" required>
        @error('email') <p style="color: red;">{{ $message }}</p> @enderror
    </div>

    <div>
        <input type="password" name="password" placeholder="pass" required>
        @error('password') <p style="color: red;">{{ $message }}</p> @enderror
    </div>

    <div>
        <input type="password" name="password_confirmation" placeholder="confirm pass" required>
    </div>
    <br/>
    <button type="submit">Registrarse</button>
</form>
