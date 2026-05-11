<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>MyWeb</title>
</head>
<body>

<!DOCTYPE html>
<html>
<head>
    <style>

        h1{
           color: #000000;
        }

        .main{
            width: 1800px;
            background-color: rgba(112, 111, 108, 0.32);
            height: 700px;
            display: flex;
            justify-content: space-between;
        }

        .content_block{
            float: left;
            width: 20%;
            height: 70%;
            background-color: rgba(138, 43, 226, 0.47);
            margin-top: 100px;
            margin-left: 30px;
            margin-right: 30px;
        }

        img{
            width: 100%;
            height: 40%;
        }

        p{
            color: white;
            font-size: 20px;
            text-align: center;
        }

        h2{
            color: aqua;
            text-align: center;
        }

        .content_block h1{
            color: orange;
            text-align: center;
        }

    </style>
</head>
<body>

<h1>ЭТо мой сайт</h1>

<div class="main">
    @foreach($items as $value)
        <div class="content_block">
            <img src="{{ $value->image }}" alt="">
            <h1>{{$value -> name}}</h1>
            <p>{{$value->description}}</p>
            <h2>{{$value->price}}</h2>
        </div>
    @endforeach
{{--    <div class="content_block">--}}
{{--        <img src="{{ $value->image }}" alt="">--}}
{{--    </div>--}}
{{--    <div class="content_block"></div>--}}
{{--    <div class="content_block"></div>--}}
</div>

</body>
</html>


</body>
</html>
<?php
?>
