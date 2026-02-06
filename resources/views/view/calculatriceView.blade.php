<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body>
    <div class="container flex flex-col justify-center items-center p-10">
        <h2 class="text-blue-600 font-bold text-4xl my-4">Calculatrice</h2>
        
            <form action="/calculer" method="post" class="flex flex-col">
            @csrf
            <input type="number" name="a" placeholder="Number 1:" class="border p-2 rounded my-4">
            <select name="op" id="" class="border p-2 rounded">
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="*">*</option>
                <option value="/">/</option>
            </select>
            <input type="number" name="b" placeholder="Number 2:" class="border p-2 rounded my-4">
            <button type="submit" class="bg-blue-700 rounded p-2 font-bold text-white">ok</button>
        </form>
        
        @isset($result)
            <p>Result is : {{$result}}</p>
        @endisset

    </div>

    
</body>
</html>