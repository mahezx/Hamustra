<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Profile Page</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <!-- CSS -->
    <link rel="stylesheet" href="" />
</head>

<body>
    <div class="header__wrapper">
        <header></header>
        <div class="cols__container">
            <div class="left__col">
                <div class="img__container">
                    <img src="{{ Avatar::create(Auth::user()->name)->toBase64() }}" alt="" />
                    {{-- <span></span> --}}
                </div>
                <h2>{{ Auth::user()->name }}</h2>
                <p>{{ Auth::user()->email }}</p>
                {{-- <p>anna@example.com</p> --}}

                {{-- <ul class="about">
            <li><span>4,073</span>Followers</li>
            <li><span>322</span>Following</li>
            <li><span>200,543</span>Attraction</li>
          </ul> --}}

                <div class="content">
                    {{-- <p>
              Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aliquam
              erat volutpat. Morbi imperdiet, mauris ac auctor dictum, nisl
              ligula egestas nulla.
            </p>

            <ul>
              <li><i class="fab fa-twitter"></i></li>
              <i class="fab fa-pinterest"></i>
              <i class="fab fa-facebook"></i>
              <i class="fab fa-dribbble"></i>
            </ul> --}}
                </div>
            </div>
            <div class="right__col">
                <nav>
                    <ul>
                        <li><a href="">Album</a></li>
                        {{-- <li><a href="">galleries</a></li>
              <li><a href="">groups</a></li>
              <li><a href="">about</a></li> --}}
                    </ul>
                    <a href="{{ route('index') }}"><button type="submit" class="btn btn-outline-primary btn-sm">Back To
                            Home</button></a>
                </nav>
                @foreach ($fotos as $foto)
                    <div class="photos">
                        <div class="card-list">
                            <a href="{{ route('show') }}">
                                <article class="card">
                                    <figure class="card-image">
                                        <img src="{{ asset('storage/' . $foto->lokasi_file) }}" alt="album" />
                                    </figure>
                                    <div class="card-header">
                                        <a href="{{ route('show') }}" style="font-size: 20px;">nama album</a>
                                    </div>
                            </a>


                            </article>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap");
        @import url('https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800;900&display=swap');

        body {
            width: 100%;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            min-height: 100vh;
            font-family: "Poppins", sans-serif;
        }

        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
        }

        a {
            text-decoration: none;
        }

        .header__wrapper header {
            width: 100%;
            background: url("assets/images/background.jpeg") no-repeat 50% 20% / cover;
            min-height: calc(100px + 15vw);
        }

        .header_wrapper .colscontainer .left_col {
            padding: 25px 20px;
            text-align: center;
            max-width: 350px;
            position: relative;
            margin: 0 auto;
        }

        .header_wrapper .colscontainer .leftcol .img_container {
            position: absolute;
            top: -60px;
            left: 50%;
            transform: translatex(-50%);
        }

        .header_wrapper .colscontainer .leftcol .img_container img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            display: block;
            box-shadow: 1px 3px 12px rgba(0, 0, 0, 0.18);
        }

        .header_wrapper .colscontainer .leftcol .img_container span {
            position: absolute;
            background: #2afa6a;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            bottom: 3px;
            right: 11px;
            border: 2px solid #fff;
        }

        .header_wrapper .colscontainer .left_col h2 {
            margin-top: 60px;
            font-weight: 600;
            font-size: 22px;
            margin-bottom: 5px;
        }

        .header_wrapper .colscontainer .left_col p {
            font-size: 0.9rem;
            color: #818181;
            margin: 0;
        }

        .header_wrapper .colscontainer .left_col .about {
            justify-content: space-between;
            position: relative;
            margin: 35px 0;
        }

        .header_wrapper .colscontainer .left_col .about li {
            display: flex;
            flex-direction: column;
            color: #818181;
            font-size: 0.9rem;
        }

        .header_wrapper .colscontainer .left_col .about li span {
            color: #1d1d1d;
            font-weight: 600;
        }

        .header_wrapper .colscontainer .left_col .about:after {
            position: absolute;
            content: "";
            bottom: -16px;
            display: block;
            background: #cccccc;
            height: 1px;
            width: 100%;
        }

        .header_wrapper .cols_container .content p {
            font-size: 1rem;
            color: #1d1d1d;
            line-height: 1.8em;
        }

        .header_wrapper .cols_container .content ul {
            gap: 30px;
            justify-content: center;
            align-items: center;
            margin-top: 25px;
        }

        .header_wrapper .cols_container .content ul li {
            display: flex;
        }

        .header_wrapper .cols_container .content ul i {
            font-size: 1.3rem;
        }

        .header_wrapper .colscontainer .right_col nav {
            display: flex;
            align-items: center;
            padding: 30px 0;
            justify-content: space-between;
            flex-direction: column;
        }

        .header_wrapper .colscontainer .right_col nav ul {
            display: flex;
            gap: 20px;
            flex-direction: column;
        }

        .header_wrapper .colscontainer .right_col nav ul li a {
            text-transform: uppercase;
            color: #818181;
        }

        .header_wrapper .colscontainer .right_col nav ul li:nth-child(1) a {
            color: #1d1d1d;
            font-weight: 600;
        }

        /* .header_wrapper .colscontainer .right_col nav button {
  background: #0091ff;
  color: #fff;
  border: none;
  padding: 10px 25px;
  border-radius: 4px;
  cursor: pointer;
  margin-top: 20px;
}
.header_wrapper .colscontainer .right_col nav button:hover {
  opacity: 0.8;
} */
        .header_wrapper .colscontainer .right_col .photos {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
            gap: 20px;
        }

        body {
            padding: 0px;
            margin: 0px;
        }

        .center {
            display: flex;
            height: 100vh;
            align-items: center;
            justify-content: center;
        }

        .article-card {
            width: 350px;
            height: 220px;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            font-family: Arial, Helvetica, sans-serif;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
            transition: all 300ms;
        }

        .article-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.25), 0 10px 10px rgba(0, 0, 0, 0.22);
        }

        .article-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .article-card .content {
            box-sizing: border-box;
            width: 100%;
            position: absolute;
            padding: 30px 20px 20px 20px;
            height: auto;
            bottom: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.6));
        }

        .article-card .date,
        .article-card .title {
            margin: 0;
        }

        .article-card .date {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 4px;
        }

        .article-card .title {
            font-size: 17px;
            color: #fff;
        }

        .header_wrapper .colscontainer .right_col .photos img {
            max-width: 100%;
            display: block;
            height: 100%;
            object-fit: cover;
        }

        .card-list {
            width: 90%;
            max-width: 400px;
        }

        .card {
            background-color: #FFF;
            box-shadow: 0 0 0 1px rgba(#000, .05), 0 20px 50px 0 rgba(#000, .1);
            border-radius: 15px;
            overflow: hidden;
            padding: 1.25rem;
            position: relative;
            transition: .15s ease-in;

            &:hover,
            &:focus-within {
                box-shadow: 0 0 0 2px #16C79A, 0 10px 60px 0 rgba(#000, .1);
                transform: translatey(-5px);
            }
        }

        .card-image {
            border-radius: 10px;
            overflow: hidden;
        }

        .card-header {
            a {
                font-weight: 600;
                font-size: 1.375rem;
                line-height: 1.25;
                padding-right: 1rem;
                text-decoration: none;
                color: inherit;
                will-change: transform;

                &:after {
                    content: "";
                    position: absolute;
                    left: 0;
                    top: 0;
                    right: 0;
                    bottom: 0;
                }
            }


        }

        .icon-button {
            border: 0;
            background-color: #fff;
            border-radius: 50%;
            width: 2.5rem;
            height: 2.5rem;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            font-size: 1.25rem;
            transition: .25s ease;
            box-shadow: 0 0 0 1px rgba(#000, .05), 0 3px 8px 0 rgba(#000, .15);
            z-index: 1;
            cursor: pointer;
            color: #565656;

            svg {
                width: 1em;
                height: 1em;
            }

            &:hover,
            &:focus {
                background-color: #EC4646;
                color: #FFF;
            }
        }

        .card-footer {
            margin-top: 1.25rem;
            border-top: 1px solid #ddd;
            padding-top: 1.25rem;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }

        .card-meta {
            display: flex;
            align-items: center;
            color: #787878;

            &:first-child:after {
                display: block;
                content: "";
                width: 4px;
                height: 4px;
                border-radius: 50%;
                background-color: currentcolor;
                margin-left: .75rem;
                margin-right: .75rem;
            }

            svg {
                flex-shrink: 0;
                width: 1em;
                height: 1em;
                margin-right: .25em;
            }
        }

        /* Responsiveness */

        @media (min-width: 868px) {
            .header_wrapper .cols_container {
                max-width: 1200px;
                margin: 0 auto;
                width: 90%;
                justify-content: space-between;
                display: grid;
                grid-template-columns: 1fr 2fr;
                gap: 50px;
            }

            .header_wrapper .colscontainer .left_col {
                padding: 25px 0px;
            }

            .header_wrapper .colscontainer .right_col nav ul {
                flex-direction: row;
                gap: 30px;
            }

            .header_wrapper .colscontainer .right_col .photos {
                height: 365px;
                overflow: auto;
                padding: 0 0 30px;
            }
        }

        @media (min-width: 1017px) {
            .header_wrapper .colscontainer .left_col {
                margin: 0;
                margin-right: auto;
            }

            .header_wrapper .colscontainer .right_col nav {
                flex-direction: row;
            }

            .header_wrapper .colscontainer .right_col nav button {
                margin-top: 0;
            }
        }
    </style>
</body>

</html>
