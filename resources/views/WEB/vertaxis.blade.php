<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Vertaxis</title>
    {{-- <link rel="stylesheet" href="../assets/css/style.css"> --}}
    <link href="../assets/bootstrap5/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style media="screen">
         #main div {
            flex-grow: 1;
            flex-shrink: 1;
            flex-basis: 100px;
        }

        @keyframes blinker {
            70% {
                opacity: 0;
            }
        }


        .blr {
            position: relative;
            margin: 5px 5px 5px 2.5px;
            /* background-color: black */
            background: hsla(0, 0%, 100%, 0.247);
            font-size: 20px;
            font-family: 'Lora', serif;
            line-height: 1.5;
            border-radius: 5px;
            width: 97%;
            box-shadow: 5px 3px 30px black;
            overflow: hidden;

        }

        .blr::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            filter: blur(20px);
            z-index: -1;
        }
    </style>
</head>

<body>

    <div id='idiv' class="bg">
        {{-- ../assets/img/logo.png --}}
        <script type="text/javascript"
            src="../api/JS/Table_info/{{ $publish->Company_ID }}/{{ $publish->Publish_ID }}/{{ $template->Data_Service_ID }}">
        </script>

        {{-- <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script> --}}

        <nav id="nav1">

            <div class="row m-0 p-0" id="row1">
                <div class="col d-flex justify-content-start p-0">
                    @if ($page->Page_Logo == 'OFF')
                        <img src="../assets/img/transparent.png" id="img">
                    @else
                        <img src="{{ $page->Page_Logo }}" id="img">
                    @endif
                </div>
                <div class="col d-flex justify-content-center p-0">
                    <strong id="heading"></strong>
                </div>
                <div class="col d-flex justify-content-end p-0">
                    <div id="div1" class="mb-0">
                        <p id="date" class="mb-0"></p>
                    </div>
                </div>
            </div>
        </nav>

        <div id="Container" class="blr">
        </div>

        <div id="Footer"></div>
    </div>

</body>

</html>
