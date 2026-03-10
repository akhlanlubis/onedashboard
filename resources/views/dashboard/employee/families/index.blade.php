<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <ul>
        @foreach ($families as $family)
            <li>{{ $family->nama }}</li>
            <li>{{ $family->pendidikan }}</li>
            <li>{{ $family->pekerjaan }}</li>
            <li>Rp. {{ number_format($family->penghasilan, 0, '.', ',') }}</li>
            <li>{!! $family->alamat !!}</li>

            <br>
        @endforeach
    </ul>
</body>
</html>