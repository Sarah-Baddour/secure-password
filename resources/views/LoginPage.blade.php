<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>dynamic password</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: sans-serif;
        }

        body {
            height: 100vh;
            margin: 10px;               
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 50vh;
    background:url('{{ asset('images/intro.jpg') }}') no-repeat;
    background-size: cover;
    background-position: center;
        }
      

        .card {
             padding: 40px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.651);
            width: 340px;
            box-shadow: 0 40px 70px rgba(0,0,0,0.4);
            text-align: center;
        }

        .card h2 {
            margin-bottom: 15px;
            color: #181616;
        }

        .card p {
            font-size: 14px;
            color: #2b2727;
            margin-bottom: 25px;
        }

        .card input {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border-radius: 8px;
            border: 1px dashed #352f2f;
            margin-bottom: 20px;
        }

       

        .card button {
            width: 100%;
            padding: 12px;
            background: #920f0f;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            transition:  0.7s;
        }

        .card button:hover {
            background: #a50404;
        }

        .success {
            color: #16a34a;
            margin-bottom: 20px;
           
        }

        .error {
            color: #f70f0f;
            margin-bottom: 20px;
            
        }

        .hint {
            margin-top: 30px;
            font-size: 15px;
            color: #222020;
        }
      .card h2{
        color: #920f0f;
      }
h3{
    font-size: 15px;
    color: #4b0c0c;
}
    </style>
</head>

<body>

<div class="card">
     <h3>welcome to dynamic password</h3>
    <h2 >LOGIN</h2>

  

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <input
           
            name="password"
            placeholder="password"
            required
        >

        <button type="submit">Login </button>

    </form>

    <div class="hint">
     ResvBAR
</div>


</div>

</body>
</html>
